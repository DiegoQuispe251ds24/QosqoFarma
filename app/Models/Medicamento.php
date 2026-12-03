<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_digemid', 'nombre_generico', 'nombre_comercial',
        'forma_farmaceutica', 'concentracion', 'requiere_receta',
    ];

    protected function casts(): array
    {
        return ['requiere_receta' => 'boolean'];
    }

    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class);
    }
}