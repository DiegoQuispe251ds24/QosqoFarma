<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'establecimiento_id',
    'medicamento_id',
    'lote',
    'fecha_vencimiento',
    'stock',
    'precio_unitario',
    'estado',
])]
class Inventario extends Model
{
    use HasFactory;

    public const DIAS_ALERTA_VENCIMIENTO = 30; // RN02: alerta temprana de vencimiento
    public const STOCK_MINIMO_ALERTA     = 20;

    public const ESTADOS = [
        'disponible',
        'por_vencer',
        'cuarentena',
        'agotado',
        'vencido',
        'retirado',
    ];

    public const ACTIVOS = ['disponible', 'por_vencer', 'cuarentena'];

    // De qué estado a cuáles se puede pasar (RF12, RN05, RN06)
    public const TRANSICIONES = [
        'disponible' => ['cuarentena', 'agotado', 'retirado'],
        'por_vencer' => ['cuarentena', 'agotado', 'retirado'],
        'cuarentena' => ['disponible', 'retirado'],
        'agotado'    => [],
        'vencido'    => ['retirado'],
        'retirado'   => [],
    ];

    public const ACCIONES = [
        'disponible' => 'Marcar disponible',
        'cuarentena' => 'Enviar a cuarentena',
        'agotado'    => 'Marcar agotado',
        'retirado'   => 'Retirar lote',
    ];

    protected function casts(): array
    {
        return [
            'fecha_vencimiento' => 'date',
            'stock'             => 'integer',
            'precio_unitario'   => 'decimal:2',
        ];
    }

    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }

    public function esEditable(): bool // RN06
    {
        return in_array($this->estado, self::ACTIVOS, true);
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function diasParaVencer(): int
    {
        return (int) today()->diffInDays($this->fecha_vencimiento, false);
    }

    public function scopeActivos(Builder $consulta): void
    {
        $consulta->whereIn('estado', self::ACTIVOS);
    }

    public function scopePorVencer(Builder $consulta, int $dias = self::DIAS_ALERTA_VENCIMIENTO): void
    {
        $consulta->whereIn('estado', self::ACTIVOS)
            ->whereBetween('fecha_vencimiento', [
                today(),
                today()->copy()->addDays($dias),
            ]);
    }

    public function scopeVencidos(Builder $consulta): void
    {
        $consulta->where('estado', '!=', 'retirado')
            ->whereDate('fecha_vencimiento', '<', today());
    }

    // Lotes que repiten (establecimiento_id, medicamento_id, lote) (RN02)
    public function scopeQueSeCruzan(Builder $consulta, int $establecimientoId, int $medicamentoId, string $lote): void
    {
        $consulta->where('establecimiento_id', $establecimientoId)
            ->where('medicamento_id', $medicamentoId)
            ->whereRaw('LOWER(lote) = ?', [mb_strtolower(trim($lote))]);
    }

    // QF y MEDICO solo ven lotes de su establecimiento; ADMIN_CENTRAL ve todos
    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('QF', 'MEDICO')) {
            $consulta->where('establecimiento_id', $usuario->establecimiento_id ?? 0);
        }
    }
}