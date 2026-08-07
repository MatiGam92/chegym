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
    
    protected $fillable = ['socio_id', 'membresia_id', 'estado', 'fecha_inicio', 'fecha_vencimiento'];

    protected $casts = [
        'estado' => EstadoSuscripcion::class,
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function socio(): BelongsTo
    {
        return $this->belongsTo(Socio::class);
    }

    public function membresia(): BelongsTo
    {
        return $this->belongsTo(Membresia::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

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