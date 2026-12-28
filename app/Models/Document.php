<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'type', 'date_emission', 'date_expiration',
        'chemin_fichier', 'type_mime', 'taille_octets', 'vehicule_id',
    ];

    // Les dates deviennent des objets : on peut écrire ->format('d/m/Y')
    protected $casts = [
        'date_emission' => 'date',
        'date_expiration' => 'date',
    ];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    // danger = expiré, warning = expire dans 30 jours ou moins, ok = sinon
    public function niveau()
    {
        if ($this->date_expiration->lt(today())) {
            return 'danger';
        }
        if ($this->date_expiration->lte(today()->addDays(30))) {
            return 'warning';
        }
        return 'ok';
    }
}
