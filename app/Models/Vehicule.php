<?php
// FICHIER TEMPORAIRE (partie de Mounib) : ne pas commit
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $fillable = ['matricule', 'marque', 'modele'];

    public function documents()
    {
        return $this->hasMany(Document::class, 'vehicule_id');
    }
}
