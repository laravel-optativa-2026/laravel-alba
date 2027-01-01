<h1>Usuarios con recursos</h1>
<ul>
@foreach ($usuarios as $usuario)
    <li>
        <strong>{{ $usuario->name }}</strong> ({{ $usuario->email }})
        <ul>
            @foreach ($usuario->recursos as $recurso)
                <li>
                    {{ $recurso->titulo }}
                    @if($recurso->descripcion)
                        – {{ $recurso->descripcion }}
                    @endif
                </li>
            @endforeach
        </ul>
    </li>
@endforeach
</ul>
