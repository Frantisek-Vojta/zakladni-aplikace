@extends('layouts.app')

@section('title', 'Správa akcí')

@section('content')
    <h1>Správa akcí</h1>
    <p><a href="{{ route('events.create') }}">+ Přidat akci</a> · <a href="{{ route('events.public.index') }}">Veřejný katalog</a></p>
    <div class="table-scroll"><table>
        <tr><th>Akce</th><th>Místo</th><th>Začátek</th><th>Obsazeno</th><th>Publikováno</th><th></th></tr>
        @forelse ($events as $event)
            <tr>
                <td><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></td>
                <td>{{ $event->location }}</td>
                <td>{{ $event->starts_at->format('d. m. Y H:i') }}</td>
                <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                <td>{{ $event->published ? 'Ano' : 'Ne' }}</td>
                <td><a href="{{ route('events.edit', $event) }}">Upravit</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Zatím zde nejsou žádné akce.</td></tr>
        @endforelse
    </table></div>
@endsection
