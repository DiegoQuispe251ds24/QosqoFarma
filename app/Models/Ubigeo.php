<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ubigeo extends Model
{
    use HasFactory;

    protected $fillable = ['codigo', 'departamento', 'provincia', 'distrito'];

    public function establecimientos(): HasMany
    {
        return $this->hasMany(Establecimiento::class);
    }
}