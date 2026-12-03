<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Establecimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 'nombre', 'distrito_id', 'nivel_atencion', 'lat', 'lng', 'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'lat' => 'float', 'lng' => 'float'];
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Ubigeo::class, 'distrito_id');
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class);
    }
}