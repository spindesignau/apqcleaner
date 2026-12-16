<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\RecurringSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_deletes_a_client_and_it_leaves_the_list(): void
    {
        $admin = User::factory()->admin()->create();
        $client = Client::factory()->create(['display_name' => 'Goner – Manly']);
        Client::factory()->create(['display_name' => 'Keeper – Manly']);

        $this->actingAs($admin)->get(route('admin.clients.show', $client))->assertOk()->assertSee('data-confirm', false);
        $this->delete(route('admin.clients.destroy', $client))->assertRedirect()->assertSessionHas('status');

        $this->assertSoftDeleted($client);
        $this->get(route('admin.clients.index', ['status' => 'all']))->assertOk()->assertDontSee(route('admin.clients.show', $client), false)->assertSee('Keeper – Manly');
        $this->assertDatabaseHas('audit_logs', ['action' => 'client.deleted', 'auditable_id' => $client->id]);
    }

    public function test_deleting_switches_off_schedules_and_removes_future_untouched_visits_but_keeps_history(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = RecurringSchedule::factory()->create(['is_active' => true]);
        $client = $schedule->client;
        $future = Appointment::factory()->create(['client_id' => $client->id, 'recurring_schedule_id' => $schedule->id, 'scheduled_start' => now()->addDays(3), 'status' => 'scheduled', 'is_detached' => false]);
        $past = Appointment::factory()->create(['client_id' => $client->id, 'recurring_schedule_id' => $schedule->id, 'scheduled_start' => now()->subDays(3), 'status' => 'completed']);

        $this->actingAs($admin)->delete(route('admin.clients.destroy', $client))->assertRedirect();

        $this->assertFalse($schedule->fresh()->is_active);
        $this->assertDatabaseMissing('appointments', ['id' => $future->id]);
        $this->assertDatabaseHas('appointments', ['id' => $past->id]);
        $this->assertSame($client->id, $past->fresh()->client->id);   // history still shows the client name
    }

    public function test_staff_cannot_delete_clients(): void
    {
        $client = Client::factory()->create();

        $this->actingAs(User::factory()->create())->delete(route('admin.clients.destroy', $client))->assertForbidden();
        $this->assertNotSoftDeleted($client);
    }

    public function test_delete_all_command_is_a_dry_run_unless_committed(): void
    {
        Client::factory()->count(3)->create();

        $this->artisan('apq:clients:delete-all')->assertSuccessful();
        $this->assertSame(3, Client::count());

        $this->artisan('apq:clients:delete-all', ['--commit' => true])->assertSuccessful();
        $this->assertSame(0, Client::count());
        $this->assertSame(3, Client::onlyTrashed()->count());
        $this->assertSame(3, AuditLog::where('action', 'client.deleted')->count());
    }

    public function test_a_client_list_can_be_imported_again_after_the_old_clients_were_deleted(): void
    {
        $file = base_path('tests/fixtures/clients.csv');
        $this->artisan('apq:import:clients', ['file' => $file, '--commit' => true])->assertSuccessful();
        $first = Client::count();
        $this->assertGreaterThan(0, $first);

        $this->artisan('apq:clients:delete-all', ['--commit' => true])->assertSuccessful();
        $this->artisan('apq:import:clients', ['file' => $file, '--commit' => true])->assertSuccessful();

        $this->assertSame($first, Client::count());   // same names are not treated as duplicates of deleted clients
    }
}
