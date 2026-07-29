<?php
// app/Models/SuscripcionGimnasio.php
namespace App\Models;

use App\Enums\EstadoSuscripcion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuscripcionGimnasio extends Model
{
    use HasFactory;
    
    protected $table = 'suscripciones_gimnasio';
    
    protected $fillable = ['gimnasio_id', 'plan_chegym_id', 'estado', 'fecha_inicio', 'fecha_vencimiento', 'proveedor_pago', 'referencia_pago'];

    protected $casts = [
        'estado' => EstadoSuscripcion::class,
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanChegym::class, 'plan_chegym_id');
    }
}