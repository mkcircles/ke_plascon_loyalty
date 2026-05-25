<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\Customer;
use Laravel\Sanctum\Sanctum;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_event()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/events', [
            'name' => 'Test Event',
            'venue' => 'Test Venue',
            'start_date' => now()->addDay()->toDateTimeString(),
            'end_date' => now()->addDays(2)->toDateTimeString(),
            'status' => 'upcoming'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Test Event');

        $this->assertDatabaseHas('events', ['name' => 'Test Event']);
    }

    public function test_admin_can_list_events()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        Event::create([
            'name' => 'Test Event 1',
            'venue' => 'Venue 1',
            'start_date' => now(),
            'end_date' => now()->addHour(),
        ]);

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data.data');
    }

    public function test_admin_can_add_attendee()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $event = Event::create([
            'name' => 'Test Event',
            'venue' => 'Venue',
            'start_date' => now(),
            'end_date' => now()->addHour(),
        ]);

        $customer = Customer::factory()->create();

        $response = $this->postJson("/api/events/{$event->id}/attendance", [
            'customer_id' => $customer->id,
            'status' => 'registered'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('event_attendances', [
            'event_id' => $event->id,
            'customer_id' => $customer->id,
            'status' => 'registered'
        ]);
    }

    public function test_admin_can_mark_attendance()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $event = Event::create([
            'name' => 'Test Event',
            'venue' => 'Venue',
            'start_date' => now(),
            'end_date' => now()->addHour(),
        ]);

        $customer = Customer::factory()->create();
        $event->attendees()->attach($customer->id, ['status' => 'registered']);

        $response = $this->postJson("/api/events/{$event->id}/attendance", [
            'customer_id' => $customer->id,
            'status' => 'attended'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('event_attendances', [
            'event_id' => $event->id,
            'customer_id' => $customer->id,
            'status' => 'attended'
        ]);
    }

    public function test_search_customers()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        Customer::factory()->create(['name' => 'John Doe']);

        $response = $this->postJson('/api/events/search-customers', ['query' => 'John']);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'John Doe']);
    }

    public function test_admin_can_update_event_status()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $event = Event::create([
            'name' => 'Test Event',
            'venue' => 'Venue',
            'start_date' => now(),
            'end_date' => now()->addHour(),
            'status' => 'ongoing'
        ]);

        $response = $this->putJson("/api/events/{$event->id}", [
            'status' => 'completed'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status' => 'completed'
        ]);
    }

    public function test_admin_can_partially_update_event()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $event = Event::create([
            'name' => 'Old Name',
            'venue' => 'Old Venue',
            'start_date' => now(),
            'end_date' => now()->addHour(),
        ]);

        $response = $this->putJson("/api/events/{$event->id}", [
            'name' => 'New Name'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'New Name')
            ->assertJsonPath('data.venue', 'Old Venue');
    }
    public function test_admin_can_download_attendance_report()
    {
        $user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($user);

        $event = Event::create([
            'name' => 'Test Event',
            'venue' => 'Venue',
            'start_date' => now(),
            'end_date' => now()->addHour(),
        ]);

        $customer = Customer::factory()->create(['name' => 'John Doe']);
        $event->attendees()->attach($customer->id, ['status' => 'attended']);

        $response = $this->get("/api/events/{$event->id}/attendance-report");

        $response->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('Name,Phone,Location,Status,"Check-in Time"', $content);
        $this->assertStringContainsString('John Doe', $content);
        $this->assertStringContainsString('Attended', $content);
    }
}
