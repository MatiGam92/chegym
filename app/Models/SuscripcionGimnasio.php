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
    
    // Indica de forma explícita el nombre de la tabla en la base de datos asociada al modelo
    protected $table = 'suscripciones_gimnasio';
    
    // Atributos de la tabla habilitados para asignación masiva (Mass Assignment)
    protected $fillable = ['gimnasio_id', 'plan_chegym_id', 'estado', 'fecha_inicio', 'fecha_vencimiento', 'proveedor_pago', 'referencia_pago'];

    // Conversiones automáticas de tipos de datos para las columnas al interactuar con la base de datos
    protected $casts = [
        'estado' => EstadoSuscripcion::class, // Mapea automáticamente el estado guardado a un Backed Enum nativo (EstadoSuscripcion)
        'fecha_inicio' => 'date',             // Convierte la fecha de inicio a un objeto Carbon/Date de PHP
        'fecha_vencimiento' => 'date',        // Convierte la fecha de vencimiento a un objeto Carbon/Date de PHP
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con el modelo Gimnasio.
     * 
     * Retorna el gimnasio titular de esta suscripción contratada dentro de la plataforma.
     *
     * @return BelongsTo
     */
    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }

    /**
     * Define la relación de pertenencia (1 a N inversa) con el plan del sistema.
     * 
     * Retorna el plan de Chegym (`PlanChegym`) asociado a esta suscripción
     * mediante la clave foránea explicitada 'plan_chegym_id'.
     *
     * @return BelongsTo
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanChegym::class, 'plan_chegym_id');
    }
}