<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Dispensacion extends Model
{
    protected $table = 'dispensaciones';

    protected $fillable = [
        'codigo',
        'establecimiento_id',
        'user_id',
        'paciente_dni',
        'paciente_nombre',
        'observaciones',
        'total',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function establecimiento(): BelongsTo
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DispensacionDetalle::class);
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    public function scopeVisiblesPara(Builder $query, User $user): Builder
    {
        if ($user->tieneRol('ADMIN_CENTRAL')) {
            return $query;
        }

        return $query->where('establecimiento_id', $user->establecimiento_id);
    }

    public static function generarCodigo(): string
    {
        return 'DISP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}