<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Services\ClientDeleter;
use Illuminate\Console\Command;

/**
 * Removes every client from the app (used before loading a fresh client list). Same effect as deleting each client
 * in Admin → Clients: hidden everywhere, past visits and invoices kept. Dry run unless --commit is given.
 */
class DeleteAllClients extends Command
{
    protected $signature = 'apq:clients:delete-all {--commit : Delete the clients (otherwise dry run)}';

    protected $description = 'Delete every client in the app (past visits and invoices are kept)';

    public function handle(ClientDeleter $deleter): int
    {
        $count = Client::count();
        $this->line("Clients in the app: <info>{$count}</info>");

        if (! $this->option('commit')) {
            $this->line('<comment>Dry run — nothing deleted. Re-run with --commit.</comment>');

            return self::SUCCESS;
        }

        Client::query()->orderBy('id')->each(fn (Client $client) => $deleter->delete($client, 'Bulk delete before importing a new client list'));
        $this->info("Deleted {$count} client(s).");

        return self::SUCCESS;
    }
}
