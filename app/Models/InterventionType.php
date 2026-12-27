<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterventionType extends Model
{
    protected $fillable = ['libelle', 'description'];

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'type_id');
    }
}
