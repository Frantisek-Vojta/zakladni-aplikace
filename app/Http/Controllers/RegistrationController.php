<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->isPubliclyVisible(), 404);
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        DB::transaction(function () use ($request, $event): void {
            $lockedEvent = Event::query()->publiclyVisible()->lockForUpdate()->findOrFail($event->id);

            $data = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', Rule::unique('registrations', 'email')->where('event_id', $lockedEvent->id)],
            ])->validate();

            if ($lockedEvent->registrations()->count() >= $lockedEvent->capacity) {
                throw ValidationException::withMessages(['email' => 'Akce je již plně obsazena.']);
            }

            $lockedEvent->registrations()->create([...$data, 'registered_at' => now()]);
        });

        return redirect()->route('events.public.show', $event)->with('status', 'Registrace byla úspěšně uložena.');
    }
}
