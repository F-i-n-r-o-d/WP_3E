@extends('layout')

@section('content')
<div class="row">
    <h1>Moje ochutnávky</h1>
    <a class="button" href="{{ route('drinks.create') }}">Přidat nápoj</a>
</div>

<form class="filters" method="GET" action="{{ route('drinks.index') }}">
    <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Hledat podle názvu" aria-label="Hledat podle názvu">
    <select name="type" aria-label="Typ nápoje">
        <option value="">Všechny typy</option>
        @foreach (\App\Models\Drink::TYPES as $type)
            <option @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
        @endforeach
    </select>
    <select name="rating" aria-label="Minimální hodnocení">
        <option value="">Jakékoli hodnocení</option>
        @foreach (range(1, 5) as $i)
            <option value="{{ $i }}" @selected(($filters['rating'] ?? '') == $i)>Alespoň {{ $i }} ★</option>
        @endforeach
    </select>
    <select name="sort" aria-label="Řazení">
        @foreach (['newest' => 'Nejnovější', 'oldest' => 'Nejstarší', 'best' => 'Nejlépe hodnocené'] as $value => $label)
            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button>Filtrovat</button>
    <a href="{{ route('drinks.index') }}">Zrušit filtry</a>
</form>

@forelse ($drinks as $drink)
    <article>
        <div class="row">
            <h2>{{ $drink->name }}</h2>
            <span class="stars" aria-label="Hodnocení {{ $drink->rating }} z 5">{{ str_repeat('★', $drink->rating) }}{{ str_repeat('☆', 5 - $drink->rating) }}</span>
        </div>
        <p class="muted">{{ $drink->type }}, ochutnáno {{ $drink->tasted_at->format('j. n. Y') }}</p>
        @if ($drink->note)
            <p>{{ $drink->note }}</p>
        @endif
        <form method="POST" action="{{ route('drinks.destroy', $drink) }}" onsubmit="return confirm('Opravdu smazat?')">
            @csrf
            @method('DELETE')
            <a href="{{ route('drinks.edit', $drink) }}">Upravit</a>
            <button class="plain">Smazat</button>
        </form>
    </article>
@empty
    <p>Nic tu není. Přidejte první nápoj, nebo zrušte filtry.</p>
@endforelse

<p class="row">
    @if ($drinks->previousPageUrl()) <a href="{{ $drinks->previousPageUrl() }}">Předchozí</a> @endif
    @if ($drinks->nextPageUrl()) <a href="{{ $drinks->nextPageUrl() }}">Další</a> @endif
</p>
@endsection
