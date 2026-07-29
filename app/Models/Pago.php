<?php
// app/Models/Pago.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pago extends Model
{
    use HasFactory;
    
    protected $fillable = ['suscripcion_socio_id', 'monto', 'estado', 'proveedor', 'referencia_pago', 'fecha_pago'];

    protected $casts = [
        'fecha_pago' => 'datetime',
    ];

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(SuscripcionSocio::class, 'suscripcion_socio_id');
    }
}