<?php

namespace App\Http\Controllers;

use App\Models\Garage;
use App\Models\Intervention;
use App\Models\InterventionType;
use App\Models\Part;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InterventionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Intervention::with(['garage', 'type', 'parts'])->latest('date_intervention');
        if (! $request->user()->isAdmin()) {
            $query->where('garage_id', $request->user()->garage->id);
        }

        $vehiclePlates = Schema::hasTable('vehicles')
            ? DB::table('vehicles')->pluck('matricule', 'id')
            : collect();

        return view('interventions.index', [
            'interventions' => $query->paginate(20),
            'vehiclePlates' => $vehiclePlates,
        ]);
    }

    public function create(): View
    {
        $vehicles = Schema::hasTable('vehicles')
            ? DB::table('vehicles')->select('id', 'matricule', 'marque', 'modele')->orderBy('matricule')->get()
            : collect();

        return view('interventions.create', [
            'types' => InterventionType::orderBy('libelle')->get(),
            'vehicles' => $vehicles,
            'garages' => request()->user()->isAdmin() ? Garage::where('status', 'valide')->orderBy('nom')->get() : collect(),
        ]);
    }

    public function lastKm(Request $request): JsonResponse
    {
        $data = $request->validate(['matricule' => ['required', 'string', 'max:40']]);
        $vehicle = $this->vehicleByPlate($data['matricule']);
        abort_unless($vehicle, 404, 'Véhicule introuvable. Vérifiez que la partie véhicules est installée.');

        return response()->json(['km' => $this->latestKm((int) $vehicle->id)]);
    }

    public function downloadInvoice(Request $request, Intervention $intervention): StreamedResponse
    {
        abort_unless(
            $request->user()->isAdmin() || (int) $intervention->garage_id === (int) $request->user()->garage?->id,
            403,
        );
        abort_unless($intervention->facture_path && Storage::disk('local')->exists($intervention->facture_path), 404);

        return Storage::disk('local')->download($intervention->facture_path);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'matricule' => ['required', 'string', 'max:40'],
            'type_id' => ['required', 'exists:intervention_types,id'],
            'date_intervention' => ['required', 'date', 'before_or_equal:today'],
            'km' => ['required', 'integer', 'min:0'],
            'labor' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'description' => ['nullable', 'string', 'max:5000'],
            'corrected_intervention_id' => ['nullable', 'exists:interventions,id'],
            'garage_id' => ['nullable', 'exists:garages,id'],
            'facture' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'parts' => ['nullable', 'array', 'max:30'],
            'parts.*.nom' => ['required_with:parts', 'string', 'max:160'],
            'parts.*.prix' => ['required_with:parts', 'numeric', 'min:0', 'max:99999999'],
        ]);

        $vehicle = $this->vehicleByPlate($data['matricule']);
        if (! $vehicle) {
            return back()->withErrors(['matricule' => 'Véhicule introuvable. Vérifiez que la partie véhicules est installée et que le matricule existe.'])->withInput();
        }

        $garageId = $request->user()->isAdmin()
            ? ($data['garage_id'] ?? null)
            : $request->user()->garage->id;
        if (! $garageId) {
            return back()->withErrors(['garage_id' => 'Choisissez le garage qui a réalisé l’intervention.'])->withInput();
        }

        if (! empty($data['corrected_intervention_id'])) {
            $original = Intervention::find($data['corrected_intervention_id']);
            if (! $original || (int) $original->vehicle_id !== (int) $vehicle->id) {
                return back()->withErrors(['corrected_intervention_id' => 'La correction doit concerner une intervention du même véhicule.'])->withInput();
            }
            if (! $request->user()->isAdmin() && (int) $original->garage_id !== (int) $garageId) {
                return back()->withErrors(['corrected_intervention_id' => 'Un garage ne peut corriger que ses propres interventions.'])->withInput();
            }
        }

        $lastKm = $this->latestKm((int) $vehicle->id);
        $isAnomaly = $lastKm > 0 && (int) $data['km'] < $lastKm;

        DB::transaction(function () use ($request, $data, $vehicle, $garageId, $isAnomaly): void {
            $intervention = Intervention::create([
                'vehicle_id' => $vehicle->id,
                'garage_id' => $garageId,
                'type_id' => $data['type_id'],
                'date_intervention' => $data['date_intervention'],
                'km' => $data['km'],
                'cout' => (float) ($data['labor'] ?? 0),
                'description' => $data['description'] ?? null,
                'km_anomaly' => $isAnomaly,
                'corrected_intervention_id' => $data['corrected_intervention_id'] ?? null,
                'facture_path' => $request->file('facture')?->store('factures', 'local'),
            ]);

            $lines = [];
            foreach ($data['parts'] ?? [] as $item) {
                $key = mb_strtolower(trim($item['nom']));
                $lines[$key] ??= ['nom' => trim($item['nom']), 'quantite' => 0, 'total' => 0.0];
                $lines[$key]['quantite']++;
                $lines[$key]['total'] += (float) $item['prix'];
            }

            foreach ($lines as $line) {
                $unitPrice = $line['total'] / $line['quantite'];
                $part = Part::firstOrCreate(['nom' => $line['nom']], ['prix_reference' => $unitPrice]);
                $intervention->parts()->attach($part->id, [
                    'quantite' => $line['quantite'],
                    'prix' => $unitPrice,
                ]);
                $intervention->increment('cout', $line['total']);
            }
        });

        $message = $isAnomaly
            ? 'Intervention enregistrée. Attention : le kilométrage est inférieur au dernier relevé (' . $lastKm . ' km). L’anomalie est conservée dans l’historique.'
            : 'Intervention enregistrée.';

        return redirect()->route('interventions.index')->with($isAnomaly ? 'warning' : 'success', $message);
    }

    private function vehicleByPlate(string $plate): ?object
    {
        if (! Schema::hasTable('vehicles')) {
            return null;
        }

        return DB::table('vehicles')->where('matricule', trim($plate))->first();
    }

    private function latestKm(int $vehicleId): int
    {
        $values = [];
        if (Schema::hasTable('interventions')) {
            $value = DB::table('interventions')->where('vehicle_id', $vehicleId)->max('km');
            if ($value !== null) $values[] = (int) $value;
        }
        if (Schema::hasTable('mileage_logs')) {
            $value = DB::table('mileage_logs')->where('vehicle_id', $vehicleId)->max('km');
            if ($value !== null) $values[] = (int) $value;
        }

        return $values ? max($values) : 0;
    }
}
