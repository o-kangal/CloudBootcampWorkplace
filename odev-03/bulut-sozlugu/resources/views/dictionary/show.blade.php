@extends('layout')
@section('title', $service['term'].' – Bulut Sözlüğü')
@section('content')
<header class="cover slim">
    <div class="wrap"><a href="/">← Bulut Sözlüğü</a></div>
</header>
<main class="wrap detail">
    <p class="category">{{ $service['category'] }}</p>
    <h1>{{ $service['term'] }} <small>{{ $service['short'] }}</small></h1>
    <p class="definition">{{ $service['definition'] }}</p>
    <dl class="big">
        <div><dt>AWS</dt><dd>{{ $service['aws'] }}</dd></div>
        <div><dt>Azure</dt><dd>{{ $service['azure'] }}</dd></div>
        <div><dt>GCP</dt><dd>{{ $service['gcp'] }}</dd></div>
    </dl>
    <h2>Aradaki fark</h2>
    <p>{{ $service['difference'] }}</p>
    @if ($related->isNotEmpty())
        <h2>Ayrıca bakınız</h2>
        <ul>
            @foreach ($related as $item)
                <li><a href="{{ route('service', $item['slug'], absolute: false) }}">{{ $item['term'] }}</a></li>
            @endforeach
        </ul>
    @endif
    <p class="json"><a href="/api/services/{{ $service['slug'] }}">Bu maddeyi JSON olarak aç</a></p>
</main>
@endsection
