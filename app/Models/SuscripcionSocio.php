<?php
// app/Models/SuscripcionSocio.php
namespace App\Models;

use App\Enums\EstadoSuscripcion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuscripcionSocio extends Model
{
    use HasFactory;
    
    // Atributos de la tabla asignables en masa (Mass Assignment)
    protected $fillable = ['socio_id', 'membresia_id', 'estado', 'fecha_inicio', 'fecha_vencimiento'];

    // Conversiones automáticas de tipos de datos para las columnas al interactuar con la base de datos
    protected $casts = [
        'estado' => EstadoSuscripcion::class, // Parsea el estado guardado en BD al Backed Enum nativo (EstadoSuscripcion)
        'fecha_inicio' => 'date',             // Convierte la fecha de inicio a una instancia Carbon/Date de PHP
        'fecha_vencimiento' => 'date',        // Convierte la fecha de vencimiento a una instancia Carbon/Date de PHP
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con el socio.
     * 
     * Retorna el registro del socio (`Socio`) que posee esta suscripción contratada.
     *
     * @return BelongsTo
     */
    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class);
    }

    /**
     * Define la relación de pertenencia (1 a N inversa) con el plan de membresía.
     * 
     * Retorna la membresía/plan (`Membresia`) asociada a esta suscripción del gimnasio.
     *
     * @return BelongsTo
     */
    public function membresia(): BelongsTo
    {
        return $this->belongsTo(Membresia::class);
    }

    /**
     * Define la relación de uno a muchos (1 a N) con los pagos.
     * 
     * Retorna el historial de pagos de la cuota/facturas generados para mantener o activar esta suscripción.
     *
     * @return HasMany
     */
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    /**
     * Calcula el porcentaje de días de la suscripción que aún le quedan al socio por disfrutar.
     * 
     * Lógica de negocio:
     * 1. Valida que existan las fechas de inicio y vencimiento.
     * 2. Calcula la duración total en días del período contratado.
     * 3. Calcula la diferencia entre la fecha actual (`now()`) y el vencimiento (el valor `false` permite obtener valores negativos si ya venció).
     * 4. Retorna el valor en base 100, delimitado estrictamente entre 0% y 100%.
     *
     * @return int Porcentaje de tiempo remanente (entre 0 y 100).
     */
    public function porcentajeRestante(): int
    {
        if (! $this->fecha_inicio || ! $this->fecha_vencimiento) {
            return 0;
        }

        $totalDias = $this->fecha_inicio->diffInDays($this->fecha_vencimiento);
        $diasRestantes = now()->diffInDays($this->fecha_vencimiento, false);

        if ($totalDias <= 0) {
            return 0;
        }

        return (int) max(0, min(100, round(($diasRestantes / $totalDias) * 100)));
    }
}