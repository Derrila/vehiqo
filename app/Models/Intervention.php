<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Intervention extends Model
{
    protected $fillable = [
        'vehicle_id', 'garage_id', 'type_id', 'date_intervention', 'km', 'cout',
        'description', 'statut', 'km_anomaly', 'facture_path', 'corrected_intervention_id',
    ];

    protected function casts(): array
    {
        return ['date_intervention' => 'date', 'date_saisie' => 'datetime', 'km_anomaly' => 'boolean'];
    }

    public function garage(): BelongsTo
    {
        return $this->belongsTo(Garage::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(InterventionType::class, 'type_id');
    }

    public function correctedIntervention(): BelongsTo
    {
        return $this->belongsTo(self::class, 'corrected_intervention_id');
    }

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class, 'intervention_part')
            ->withPivot(['quantite', 'prix'])->withTimestamps();
    }
}
