<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Part extends Model
{
    protected $fillable = ['nom', 'reference', 'prix_reference'];

    public function interventions(): BelongsToMany
    {
        return $this->belongsToMany(Intervention::class, 'intervention_part')
            ->withPivot(['quantite', 'prix'])->withTimestamps();
    }
}
