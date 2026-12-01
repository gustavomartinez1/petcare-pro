<?php

namespace App\Models;

use Database\Factories\MascotaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * MODELO (la "M" de MVC).
 *
 * Representa un registro de la tabla "mascotas". Gracias a Eloquent ORM
 * cada fila de la tabla se convierte en un objeto PHP y podemos hacer el CRUD
 * sin escribir SQL:
 *
 *   Mascota::all();                 // SELECT * FROM mascotas
 *   Mascota::find(1);               // SELECT * FROM mascotas WHERE id = 1
 *   Mascota::create([...]);         // INSERT INTO mascotas ...
 *   $mascota->update([...]);        // UPDATE mascotas SET ... WHERE id = ?
 *   $mascota->delete();             // DELETE FROM mascotas WHERE id = ?
 *
 * @property int $id
 * @property string $nombre
 * @property string $tipo
 * @property string|null $raza
 * @property int $edad
 * @property string $propietario
 * @property bool $activo
 */
class Mascota extends Model
{
    /** @use HasFactory<MascotaFactory> */
    use HasFactory;

    /**
     * Tipos de mascota permitidos. Se reutilizan en las validaciones
     * (Form Requests), en el seeder y en la factory.
     */
    public const TIPOS = ['Perro', 'Gato', 'Ave', 'Otro'];

    /**
     * Nombre de la tabla definido de forma explícita.
     * (Por convención Laravel buscaría "mascotas", pero lo declaramos
     * para que quede claro y no dependa de reglas de pluralización en inglés.)
     */
    protected $table = 'mascotas';

    /**
     * Asignación masiva: solo estos campos pueden llenarse con create() o update().
     * Protege contra que un usuario envíe campos no deseados (por ejemplo "id").
     */
    protected $fillable = [
        'nombre',
        'tipo',
        'raza',
        'edad',
        'propietario',
        'activo',
    ];

    /**
     * Valores predeterminados del modelo antes de guardarlo.
     * Coincide con el DEFAULT true de la columna "activo".
     */
    protected $attributes = [
        'activo' => true,
    ];

    /**
     * Campos que no se incluyen al convertir el modelo a JSON,
     * para que la respuesta de la API coincida con el formato solicitado.
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * Casts: convierten automáticamente los valores de la base de datos
     * al tipo PHP correcto. Sin el cast, MySQL devolvería "activo" como 1/0;
     * con él, el JSON muestra true/false.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'edad' => 'integer',
            'activo' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
