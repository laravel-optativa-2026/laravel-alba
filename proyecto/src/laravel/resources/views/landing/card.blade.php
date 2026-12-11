<div class="card">
    <h2>{{ $title }}</h2>
    <p>{{ $content }}</p>
</div>
@props(['title'])
<div class="card">
    @isset($title)
        <h2>{{ $title }}</h2>
    @endisset
    <div>
        <p>{{ $slot }}</p>
    </div>
    <div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('img/tema02/servicios02.png') }}" alt="Servicio" width="128px">
    <p>{{ $content }}</p>
</div>
</div>