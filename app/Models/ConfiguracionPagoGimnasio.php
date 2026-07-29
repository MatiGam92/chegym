<?php
// app/Models/ConfiguracionPagoGimnasio.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConfiguracionPagoGimnasio extends Model
{
    use HasFactory;
    
    protected $fillable = ['gimnasio_id', 'proveedor', 'credenciales', 'activo'];

    protected $casts = [
        'credenciales' => 'encrypted',
        'activo' => 'boolean',
    ];

    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }
}