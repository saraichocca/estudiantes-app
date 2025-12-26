<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';

    // Set primary key to idestudiante (auto-incrementing integer)
    protected $primaryKey = 'idestudiante';
    public $incrementing = true;
    protected $keyType = 'int';

    // The table intentionally does not include created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'idestudiante',
        'nombre',
        'codigoestudiante',
        'telefono',
        'Dni',
    ];

    // Use idestudiante for route model binding
    public function getRouteKeyName()
    {
        return 'idestudiante';
    }
}
