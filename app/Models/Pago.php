<?php
// app/Models/Pago.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pago extends Model
{
    use HasFactory;
    
    // Atributos de la tabla que se pueden asignar masivamente (Mass Assignment)
    protected $fillable = ['suscripcion_socio_id', 'monto', 'estado', 'proveedor', 'referencia_pago', 'fecha_pago'];

    // Conversiones automáticas de tipos de datos para las columnas al leer o escribir en la base de datos
    protected $casts = [
        'fecha_pago' => 'datetime', // Parsea la fecha guardada en BD a una instancia de Carbon/DateTime de PHP para formatear o realizar cálculos de fechas fácilmente
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con la suscripción del socio.
     * 
     * Retorna la suscripción (`SuscripcionSocio`) asociada a este registro de pago
     * mediante la clave foránea explicitada 'suscripcion_socio_id'.
     *
     * @return BelongsTo
     */
    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(SuscripcionSocio::class, 'suscripcion_socio_id');
    }
}