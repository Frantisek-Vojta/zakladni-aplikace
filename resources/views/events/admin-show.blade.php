@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>{{ $event->location }} · {{ $event->starts_at->format('d. m. Y H:i') }}</p>
    <p>Kapacita: {{ $event->registrations_count }} / {{ $event->capacity }} · {{ $event->published ? 'Publikováno' : 'Skryto' }}</p>
    <p><a href="{{ route('events.edit', $event) }}">Upravit akci</a> · <a href="{{ route('events.index') }}">Zpět na správu</a></p>
    @if ($event->published && $event->starts_at->isFuture()) <p><a href="{{ route('events.public.show', $event) }}">Veřejný detail</a></p> @endif
    <h2>Registrace</h2>
    <div class="table-scroll"><table>
        <tr><th>Jméno</th><th>E-mail</th><th>Registrován</th></tr>
        @forelse ($event->registrations as $registration)
            <tr><td>{{ $registration->name }}</td><td>{{ $registration->email }}</td><td>{{ $registration->registered_at->format('d. m. Y H:i') }}</td></tr>
        @empty
            <tr><td colspan="3" class="muted">Zatím se nikdo neregistroval.</td></tr>
        @endforelse
    </table></div>
@endsection
