<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Garage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GarageController extends Controller
{
    public function index(): View
    {
        return view('admin.garages', [
            'garages' => Garage::with('user')->latest()->paginate(15),
            'users' => User::with('garage')->orderBy('name')->paginate(15, ['*'], 'users_page'),
        ]);
    }

    public function update(Request $request, Garage $garage): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:valide,refuse'],
            'motif_refus' => ['nullable', 'required_if:status,refuse', 'string', 'max:1000'],
        ]);

        $garage->update([
            'status' => $data['status'],
            'date_validation' => $data['status'] === 'valide' ? now() : null,
            'motif_refus' => $data['status'] === 'refuse' ? ($data['motif_refus'] ?? null) : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['status' => $garage->status, 'message' => 'Statut du garage mis à jour.']);
        }

        return back()->with('success', 'Statut du garage mis à jour.');
    }

    public function updateUserStatus(Request $request, User $user): JsonResponse|RedirectResponse
    {
        abort_if($user->isAdmin(), 422, 'Le statut d’un administrateur ne peut pas être modifié ici.');
        $data = $request->validate(['status' => ['required', 'in:actif,suspendu']]);
        $user->update(['status' => $data['status']]);

        return $request->expectsJson()
            ? response()->json(['status' => $user->status])
            : back()->with('success', 'Compte mis à jour.');
    }
}
