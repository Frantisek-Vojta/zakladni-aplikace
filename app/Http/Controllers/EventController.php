<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    public function publicIndex(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $events = Event::query()
            ->withCount('registrations')
            ->where('published', true)
            ->where('starts_at', '>', now())
            ->when($filters['month'] ?? null, function ($query, string $month): void {
                $date = Carbon::createFromFormat('Y-m', $month);
                $query->whereBetween('starts_at', [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()]);
            })
            ->when($filters['location'] ?? null, fn ($query, string $location) => $query->where('location', 'like', '%'.$location.'%'))
            ->orderBy('starts_at')
            ->get();

        return view('events.index', ['events' => $events, 'filters' => $filters]);
    }

    public function publicShow(Event $event): View
    {
        abort_unless($event->published && $event->starts_at->isFuture(), 404);

        $event->loadCount('registrations');

        return view('events.show', ['event' => $event]);
    }

    public function index(): View
    {
        return view('events.admin-index', ['events' => Event::withCount('registrations')->orderBy('starts_at')->get()]);
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $event = Event::create($request->validate($this->rules()));

        return redirect()->route('events.edit', $event)->with('status', 'Akce byla vytvořena.');
    }

    public function show(Event $event): View
    {
        $event->loadCount('registrations')->load(['registrations' => fn ($query) => $query->orderBy('registered_at')]);

        return view('events.admin-show', ['event' => $event]);
    }

    public function edit(Event $event): View
    {
        return view('events.edit', ['event' => $event]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($request->validate($this->rules()));

        return redirect()->route('events.show', $event)->with('status', 'Akce byla upravena.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Akce byla smazána.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'published' => ['sometimes', 'boolean'],
        ];
    }
}
