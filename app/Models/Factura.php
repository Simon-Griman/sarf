<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factura extends Model
{
    protected $fillable = [
        'cargamento_id',
        'numero_factura',
        'fecha_inicio',
        'gerencia',
        'cliente',
        'observaciones',
        'pdf_path',
        'anulada',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'anulada' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::created(function (Factura $factura) {
            $factura->forceFill([
                'numero_factura' => sprintf('FAC-%06d', $factura->id),
            ])->saveQuietly();
        });
    }

    public function cargamento(): BelongsTo
    {
        return $this->belongsTo(Cargamento::class);
    }
}
