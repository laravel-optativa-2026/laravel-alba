<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Tabla a la que está asociado el modelo
    protected $table = 'employees';

    // La clave primaria no se llama "id", sino "emp_id"
    protected $primaryKey = 'emp_id';

    // La clave primaria NO es autoincremental: el id lo ponemos nosotras
    public $incrementing = false;

    // Tipo de la clave primaria
    protected $keyType = 'int';

    // Campos que se pueden rellenar con Employee::create([...])
    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary',
    ];

    // Convierte las fechas en objetos Carbon, para calcular la edad y darles formato
    protected $casts = [
        'emp_birth_date' => 'date',
        'emp_hire_date' => 'date',
    ];
}
