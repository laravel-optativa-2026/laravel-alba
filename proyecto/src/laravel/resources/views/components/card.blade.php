@props(['title' => null])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio" width="128">
    <div>{{ $slot }}</div>
</div>
