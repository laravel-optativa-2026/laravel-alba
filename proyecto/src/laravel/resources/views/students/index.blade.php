<!DOCTYPE html>
<html lang="es">
    
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Estudiantes</title>
</head>
<body>
 <h1>Listado de Estudiantes</h1>
 <p>No hay estudiantes que cumplan el criterio</p>
 <p>Número de registros: {{ $students->count() }}</p>
 <table>
 <thead>
 <tr>
 <th>ID</th>
 <th>Apellidos</th>
 <th>Nombre</th>
 <th>Edad</th>
 <th>Fecha de matrícula</th>
 </tr>
 </thead>
 <tbody>
 <tr>
 <td>{{ $student->stu_id }}</td>
 <td>{{ $student->stu_lastname }}</td>
 <td>{{ $student->stu_firstname }}</td>

 <td>{{ \Carbon\Carbon::parse($student->stu_birth_date)->age }}</td>
 <td>{{ \Carbon\Carbon::parse($student->stu_enrollment_date)->format('d/m/Y') }}</td>
 </tr>
 </tbody>
 </table>
</body>
</html>