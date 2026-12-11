<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h1>Lista de usuarios</h1>

    @if ($usuarios->isEmpty())
        <p>No hay usuarios disponibles.</p>
    @else
        <ul>
            @foreach ($usuarios as $usuario)
                <li>
                    {{ $loop->iteration }}. {{ $usuario->name }} ({{ $usuario->age }} años) -
                    @switch(true)
                        @case($usuario->age < 18)
                            Menor de edad
                            @break
                        @case($usuario->age <= 65)
                            Adulto
                            @break
                        @default
                            Jubilado
                    @endswitch
                </li>
            @endforeach
        </ul>
    @endif

    <p>
        <a href="{{ route('user.index') }}">Todos</a> |
        <a href="{{ route('user.create') }}">Crear usuarios de prueba</a> |
        <a href="{{ route('user.filter') }}">Filtrar (mayores de edad, CP 28080)</a>
    </p>
</body>
</html>
