@extends('layout')

@section('content')
<h1>{{ $drink->exists ? 'Upravit nápoj' : 'Nový nápoj' }}</h1>
<form class="stack" method="POST" action="{{ $drink->exists ? route('drinks.update', $drink) : route('drinks.store') }}">
    @csrf
    @if ($drink->exists) @method('PUT') @endif
    <label>Název <input name="name" value="{{ old('name', $drink->name) }}" required></label>
    <label>Typ
        <select name="type" required>
            @foreach (\App\Models\Drink::TYPES as $type)
                <option @selected(old('type', $drink->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </label>
    <label>Hodnocení
        <select name="rating" required>
            @foreach (range(5, 1) as $i)
                <option value="{{ $i }}" @selected(old('rating', $drink->rating) == $i)>{{ str_repeat('★', $i) }}</option>
            @endforeach
        </select>
    </label>
    <label>Datum ochutnání <input type="date" name="tasted_at" value="{{ old('tasted_at', $drink->tasted_at?->format('Y-m-d')) }}" required></label>
    <label>Poznámka <textarea name="note" rows="4">{{ old('note', $drink->note) }}</textarea></label>
    <button>Uložit</button>
    <a href="{{ route('drinks.index') }}">Zpět na seznam</a>
</form>
@endsection
