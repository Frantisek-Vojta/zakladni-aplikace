@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('events.public.index') }}">← Všechny akce</a></p>
    <h1>{{ $event->title }}</h1>
    <p>Místo: {{ $event->location }}</p>
    <p>Začátek: {{ $event->starts_at->format('d. m. Y H:i') }}</p>
    <p>Zbývá <strong>{{ max(0, $event->capacity - $event->registrations_count) }}</strong> z {{ $event->capacity }} míst.</p>

    @if (session('status')) <p class="success">{{ session('status') }}</p> @endif

    @if ($event->registrations_count >= $event->capacity)
        <p class="muted">Akce je plně obsazena, registrace jsou uzavřené.</p>
    @else
        <h2>Registrace</h2>
        <form class="stack" method="POST" action="{{ route('registrations.store', $event) }}">
            @csrf
            <label>Jméno <input type="text" name="name" value="{{ old('name') }}" required></label>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required></label>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <button type="submit">Registrovat se</button>
        </form>
    @endif
@endsection
