<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empleados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        caption { text-align: left; margin-bottom: 8px; font-weight: bold; }
        th, td { border: 1px solid #ccc; padding: 6px 12px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h1>Listado de empleados</h1>

    <p>
        <a href="{{ route('employees.byId') }}">Por ID</a> |
        <a href="{{ route('employees.byLastName') }}">Por apellidos</a> |
        <a href="{{ route('employees.starts') }}">Apellidos con A</a> |
        <a href="{{ route('employees.born') }}">Nacidos en 1990</a>
    </p>

    @if ($employees->isEmpty())
        <p>No hay empleados que cumplan el criterio.</p>
    @else
        <table>
            <caption>Total de registros: {{ $employees->count() }}</caption>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ $employee->emp_birth_date->age }}</td>
                        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
