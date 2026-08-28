<?php
// app/Models/ConfiguracionPagoGimnasio.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConfiguracionPagoGimnasio extends Model
{
    use HasFactory;
    
    // Atributos de la tabla que se pueden registrar o actualizar de forma masiva (Mass Assignment)
    protected $fillable = ['gimnasio_id', 'proveedor', 'credenciales', 'activo'];

    // Conversiones automáticas de tipos de datos para las columnas al leer o escribir en la base de datos
    protected $casts = [
        'credenciales' => 'encrypted', // Encripta las claves/tokens antes de guardar en BD y las desencripta al consultarlas
        'activo' => 'boolean',         // Parsea el valor numérico (1 o 0) de la BD a un booleano verdadero (true/false)
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con el modelo Gimnasio.
     * 
     * Este método permite acceder al gimnasio dueño de esta configuración de pago
     * mediante la clave foránea 'gimnasio_id'.
     *
     * @return BelongsTo
     */
    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }
}