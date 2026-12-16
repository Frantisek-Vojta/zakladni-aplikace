@extends('layouts.app')

@section('title', 'Akce')

@section('content')
    <h1>Nadcházející akce</h1>

    <form class="filters" method="GET" action="{{ route('events.public.index') }}">
        <label>Měsíc <input type="month" name="month" value="{{ $filters['month'] ?? '' }}"></label>
        <label>Místo <input type="text" name="location" value="{{ $filters['location'] ?? '' }}" placeholder="Hledat místo"></label>
        <button type="submit">Filtrovat</button>
        @if ($filters !== []) <a href="{{ route('events.public.index') }}">Zrušit filtr</a> @endif
    </form>

    <section class="event-grid">
        @forelse ($events as $event)
            <x-event-card :event="$event" />
        @empty
            <p class="muted">Žádné publikované budoucí akce neodpovídají výběru. Zkontrolujte publikaci a datum akce, nebo upravte filtry.</p>
        @endforelse
    </section>

    <p><a href="{{ route('events.index') }}">Správa akcí</a></p>
@endsection
