<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unpublished_event_is_hidden_from_public_list_and_detail(): void
    {
        $event = Event::factory()->create(['title' => 'Tajná akce', 'published' => false]);

        $this->get(route('events.public.index'))->assertOk()->assertDontSee('Tajná akce');
        $this->get(route('events.public.show', $event))->assertNotFound();
    }

    public function test_unfiltered_public_list_shows_all_upcoming_published_events(): void
    {
        Event::factory()->create(['title' => 'Veřejná akce']);
        Event::factory()->create(['title' => 'Skrytá akce', 'published' => false]);
        Event::factory()->create(['title' => 'Minulá akce', 'starts_at' => now()->subDay()]);

        $this->get(route('events.public.index'))
            ->assertOk()
            ->assertSee('Veřejná akce')
            ->assertDontSee('Skrytá akce')
            ->assertDontSee('Minulá akce');
    }

    public function test_new_event_form_publishes_events_by_default(): void
    {
        $this->get(route('events.create'))
            ->assertOk()
            ->assertSee('value="1" checked', false);
    }

    public function test_email_can_only_register_once_for_an_event(): void
    {
        $event = Event::factory()->create();
        Registration::factory()->create(['event_id' => $event->id, 'email' => 'host@example.com']);

        $this->post(route('registrations.store', $event), ['name' => 'Další host', 'email' => 'HOST@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_registration_is_rejected_when_event_is_full(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);
        Registration::factory()->create(['event_id' => $event->id]);

        $this->post(route('registrations.store', $event), ['name' => 'Nový host', 'email' => 'new@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_visitor_can_register_for_an_available_event(): void
    {
        $event = Event::factory()->create(['capacity' => 2]);

        $this->post(route('registrations.store', $event), ['name' => 'Nový host', 'email' => 'guest@example.com'])
            ->assertRedirect(route('events.public.show', $event))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'name' => 'Nový host',
            'email' => 'guest@example.com',
        ]);
    }

    public function test_public_events_can_be_filtered_by_month_and_location(): void
    {
        Event::factory()->create(['title' => 'Pražská akce', 'location' => 'Praha', 'starts_at' => now()->addMonth()->startOfMonth()]);
        Event::factory()->create(['title' => 'Brněnská akce', 'location' => 'Brno', 'starts_at' => now()->addMonth()->startOfMonth()]);

        $this->get(route('events.public.index', ['month' => now()->addMonth()->format('Y-m'), 'location' => 'Praha']))
            ->assertOk()->assertSee('Pražská akce')->assertDontSee('Brněnská akce');
    }
}
