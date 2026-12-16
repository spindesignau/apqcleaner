<?php

namespace App\Services;

use App\Models\Client;
use App\Services\Scheduling\AppointmentGenerator;
use Illuminate\Support\Facades\DB;

/**
 * Deletes a client from the app. The client is hidden everywhere (soft delete); their past visits, invoices,
 * timesheets and messages stay in the records so accounts and pay history still add up.
 * Regular schedules are switched off and future untouched visits are removed.
 */
class ClientDeleter
{
    public function __construct(private AppointmentGenerator $generator) {}

    public function delete(Client $client, ?string $reason = null): void
    {
        DB::transaction(function () use ($client, $reason) {
            foreach ($client->schedules()->get() as $schedule) {
                $this->generator->removeFutureUntouched($schedule);
                $schedule->update(['is_active' => false]);
            }
            $client->delete();
            Audit::log('client.deleted', $client, before: ['display_name' => $client->display_name], reason: $reason);
        });
    }
}
