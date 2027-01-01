<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Todos los empleados ordenados por ID.
     */
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();

        return view('employees.index', compact('employees'));
    }

    /**
     * Todos los empleados ordenados por apellidos y, si empatan, por nombre.
     */
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    /**
     * Empleados cuyo apellido empieza por "A".
     */
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    /**
     * Empleados nacidos en 1990.
     */
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }
}
