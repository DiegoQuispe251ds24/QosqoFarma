<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';

    public const TIPOS = [
        'entrada',
        'salida_dispensacion',
        'ajuste_positivo',
        'ajuste_negativo',
        'baja',
    ];

    public const ETIQUETAS = [
        'entrada'             => 'Entrada de lote',
        'salida_dispensacion' => 'Salida por dispensación',
        'ajuste_positivo'     => 'Ajuste positivo (+)',
        'ajuste_negativo'     => 'Ajuste negativo (-)',
        'baja'                => 'Baja / Retiro',
    ];

    protected $fillable = [
        'inventario_id',
        'establecimiento_id',
        'medicamento_id',
        'user_id',
        'dispensacion_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'motivo',
    ];

    protected $casts = [
        'cantidad'       => 'integer',
        'stock_anterior' => 'integer',
        'stock_nuevo'    => 'integer',
    ];

    public function inventario(): BelongsTo
    {
        return $this->belongsTo(Inventario::class);
    }

    public function establecimiento(): BelongsTo
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dispensacion(): BelongsTo
    {
        return $this->belongsTo(Dispensacion::class);
    }

    public function scopeVisiblesPara(Builder $query, User $user): Builder
    {
        if ($user->tieneRol('ADMIN_CENTRAL')) {
            return $query;
        }

        return $query->where('establecimiento_id', $user->establecimiento_id);
    }

    public function etiquetaTipo(): string
    {
        return self::ETIQUETAS[$this->tipo] ?? ucfirst($this->tipo);
    }

    public static function registrar(
        Inventario $inventario,
        string $tipo,
        int $cantidad,
        int $stockAnterior,
        int $stockNuevo,
        ?int $userId = null,
        ?int $dispensacionId = null,
        ?string $motivo = null
    ): self {
        return self::create([
            'inventario_id'      => $inventario->id,
            'establecimiento_id' => $inventario->establecimiento_id,
            'medicamento_id'     => $inventario->medicamento_id,
            'user_id'            => $userId ?? Auth::id(),
            'dispensacion_id'    => $dispensacionId,
            'tipo'               => $tipo,
            'cantidad'           => $cantidad,
            'stock_anterior'     => $stockAnterior,
            'stock_nuevo'        => $stockNuevo,
            'motivo'             => $motivo,
        ]);
    }
}