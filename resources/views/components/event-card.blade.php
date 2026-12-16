@props(['event'])

<article class="event-card" {{ $attributes }}>
    <p class="event-card__date">{{ $event->starts_at->format('d. m. Y H:i') }}</p>
    <h2><a href="{{ route('events.public.show', $event) }}">{{ $event->title }}</a></h2>
    <p>{{ $event->location }}</p>
    <p>{{ max(0, $event->capacity - $event->registrations_count) }} volných míst z {{ $event->capacity }}</p>
</article>
