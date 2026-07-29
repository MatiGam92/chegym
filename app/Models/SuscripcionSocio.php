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
}