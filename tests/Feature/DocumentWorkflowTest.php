<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Vehicule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_can_be_created_listed_updated_downloaded_and_deleted(): void
    {
        Storage::fake('local');
        $vehicule = Vehicule::create([
            'matricule' => 'TEST-001',
            'marque' => 'Dacia',
            'modele' => 'Logan',
        ]);

        $this->post('/documentStore', [
            'vehicule_id' => $vehicule->id,
            'type' => 'Assurance',
            'date_emission' => '2026-01-01',
            'date_expiration' => '2027-01-01',
            'fichier' => UploadedFile::fake()->create('assurance.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/documents');

        $document = Document::firstOrFail();
        Storage::disk('local')->assertExists($document->chemin_fichier);

        $this->get('/documents')->assertOk()->assertSee('TEST-001');
        $this->get('/document/'.$document->id)->assertOk()->assertSee('Modifier le document');
        $this->get('/documentDownload/'.$document->id)->assertOk();
        $this->get('/dashboard')->assertOk();

        $this->put('/documentUpdate/'.$document->id, [
            'vehicule_id' => $vehicule->id,
            'type' => 'Visite technique',
            'date_emission' => '2026-02-01',
            'date_expiration' => '2027-02-01',
        ])->assertRedirect('/documents');

        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'type' => 'Visite technique',
        ]);
        $this->assertSame('2027-02-01', Document::findOrFail($document->id)->date_expiration->format('Y-m-d'));

        $this->delete('/documentDelete/'.$document->id)->assertRedirect('/documents');

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($document->chemin_fichier);
    }

    public function test_document_creation_rejects_an_invalid_type_and_file(): void
    {
        $vehicule = Vehicule::create([
            'matricule' => 'TEST-002',
            'marque' => 'Renault',
            'modele' => 'Clio',
        ]);

        $this->from('/documentCreate')->post('/documentStore', [
            'vehicule_id' => $vehicule->id,
            'type' => 'Autre',
            'date_expiration' => '2027-01-01',
            'fichier' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors(['type', 'fichier']);

        $this->assertDatabaseCount('documents', 0);
    }
}
