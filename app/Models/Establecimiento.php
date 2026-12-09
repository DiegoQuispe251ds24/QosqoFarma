<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;

class Establecimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 'nombre', 'distrito_id', 'nivel_atencion', 'lat', 'lng', 'activo',
    ];
    public const NIVELES_ATENCION = [
        'I-1', 'I-2', 'I-3', 'I-4',
        'II-1', 'II-2',
        'III-1', 'III-2',
        
        
    ];
    public function scopeActivos(Builder $consulta): void
    {
        $consulta->where('activo', true);
    }

    public function scopeDeNivel(Builder $consulta, ?string $nivel): void
    {
        if ($nivel) {
            $consulta->where('nivel_atencion', $nivel);
        }
    }

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'lat' => 'float', 'lng' => 'float'];
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Ubigeo::class, 'distrito_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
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