@extends('layout')
@section('title', 'Bulut Sözlüğü')
@section('content')
<header class="cover">
    <div class="wrap">
        <p class="langs">AWS – Azure – Google Cloud</p>
        <h1>Bulut Sözlüğü</h1>
        <form id="search" role="search" action="/" method="get">
            <label for="q">Servis ya da kavram ara</label>
            <input id="q" name="q" type="search" maxlength="100" autocomplete="off" placeholder="örneğin EC2, yük, Blob">
        </form>
        <p id="status" role="status"></p>
    </div>
</header>
<main class="wrap entries">
    @foreach ($groups as $letter => $services)
        <section class="letter">
            <h2>{{ $letter }}</h2>
            @foreach ($services as $service)
                <article data-slug="{{ $service['slug'] }}">
                    <h3><a href="{{ route('service', $service['slug'], absolute: false) }}">{{ $service['term'] }}</a> <small>{{ $service['short'] }}</small></h3>
                    <p>{{ $service['definition'] }}</p>
                    <dl>
                        <div><dt>AWS</dt><dd>{{ $service['aws'] }}</dd></div>
                        <div><dt>Azure</dt><dd>{{ $service['azure'] }}</dd></div>
                        <div><dt>GCP</dt><dd>{{ $service['gcp'] }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </section>
    @endforeach
</main>
@endsection
