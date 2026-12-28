<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // 1 - Liste
    public function index()
    {
        $documents = Document::orderBy('date_expiration')->paginate(5);
        return view('documents.index', compact('documents'));
    }

    // 2 - Formulaire d'ajout
    public function create()
    {
        $vehicules = Vehicule::all();
        return view('documents.create', compact('vehicules'));
    }

    // 3 - Enregistrement + upload
    public function store(Request $request)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'type' => 'required|string|in:Assurance,Visite technique,Vignette,Carte grise',
            'date_emission' => 'nullable|date',
            'date_expiration' => 'required|date',
            'fichier' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $fichier = $request->file('fichier');

        $document = new Document;
        $document->vehicule_id = $request->input('vehicule_id');
        $document->type = $request->input('type');
        $document->date_emission = $request->input('date_emission');
        $document->date_expiration = $request->input('date_expiration');
        $document->type_mime = $fichier->getMimeType();
        $document->taille_octets = $fichier->getSize();
        // store() range le fichier dans storage/app/private/documents (pas public)
        $document->chemin_fichier = $fichier->store('documents');
        $document->save();

        return redirect('/documents')->with('successMsg', 'Document ajouté');
    }

    // 4 - Formulaire de modification
    public function show($id)
    {
        $document = Document::findOrFail($id);
        $vehicules = Vehicule::all();
        return view('documents.show', compact('document', 'vehicules'));
    }

    // 5 - Modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'type' => 'required|string|in:Assurance,Visite technique,Vignette,Carte grise',
            'date_emission' => 'nullable|date',
            'date_expiration' => 'required|date',
        ]);

        $document = Document::findOrFail($id);
        $document->vehicule_id = $request->input('vehicule_id');
        $document->type = $request->input('type');
        $document->date_emission = $request->input('date_emission');
        $document->date_expiration = $request->input('date_expiration');
        $document->save();

        return redirect('/documents')->with('successMsg', 'Document modifié');
    }

    // 6 - Suppression (ligne + fichier)
    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        Storage::delete($document->chemin_fichier);
        $document->delete();

        return redirect('/documents')->with('successMsg', 'Document supprimé');
    }

    // 7 - Téléchargement
    public function download($id)
    {
        $document = Document::findOrFail($id);
        return Storage::download($document->chemin_fichier);
    }
}
