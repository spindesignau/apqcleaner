<?php

namespace App\Console\Commands;

use App\Enums\EmploymentType;
use App\Enums\Role;
use App\Models\User;
use App\Services\Audit;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Adds (or updates) staff from a JSON file kept outside Git, e.g. storage/app/private/staff-list.json.
 * Each entry: name, email, mobile, abn?, notes?, hourly_rate, saturday_rate?, sunday_rate?.
 * People are matched by email. A person with an ABN is a contractor, otherwise casual.
 */
class ImportStaffList extends Command
{
    protected $signature = 'apq:import:staff-list
        {file : Path to the JSON file}
        {--commit : Write to the database (otherwise dry run)}';

    protected $description = 'Add staff (contact details and pay rates) from a JSON file';

    public function handle(): int
    {
        $file = $this->argument('file');
        $people = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        if (! is_array($people) || $people === []) {
            $this->error('Could not read a list of people from that file.');

            return self::FAILURE;
        }

        $rows = [];
        foreach ($people as $i => $p) {
            $email = Str::lower(trim((string) ($p['email'] ?? '')));
            $name = trim((string) ($p['name'] ?? ''));
            if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error('Entry '.($i + 1).' needs a name and a valid email.');

                return self::FAILURE;
            }

            $fields = [
                'name' => $name,
                'mobile' => $this->mobile($p['mobile'] ?? null),
                'abn' => ($abn = preg_replace('/\D/', '', (string) ($p['abn'] ?? ''))) !== '' ? $abn : null,
                'notes' => ($p['notes'] ?? null) ?: null,
                'employment_type' => isset($p['abn']) && $p['abn'] !== '' ? EmploymentType::ContractorAbn : EmploymentType::Casual,
                'hourly_rate' => $p['hourly_rate'] ?? null,
                'saturday_rate' => $p['saturday_rate'] ?? null,
                'sunday_rate' => $p['sunday_rate'] ?? null,
            ];

            $existing = User::withTrashed()->where('email', $email)->first();
            $temp = null;
            if ($this->option('commit')) {
                if ($existing) {
                    $existing->forceFill($fields)->save();
                    Audit::log('user.updated', $existing, after: $fields, reason: 'Imported staff list');
                } else {
                    $temp = Str::password(12, symbols: false);
                    $user = new User;
                    $user->forceFill($fields + [
                        'email' => $email,
                        'password' => $temp,
                        'role' => Role::Staff,
                        'locale' => 'en',
                        'must_change_password' => true,
                        'is_active' => true,
                    ])->save();
                    Audit::log('user.created', $user, reason: 'Imported staff list');
                }
            }

            $rows[] = [$name, $email, $existing ? 'update' : 'create', $fields['hourly_rate'], $fields['saturday_rate'] ?? 'weekday rate', $fields['sunday_rate'] ?? 'weekday rate', $temp ?? '—'];
        }

        $this->table(['Name', 'Email', 'Action', 'Weekday', 'Saturday', 'Sunday', 'Temp password'], $rows);
        $this->line($this->option('commit')
            ? '<info>Done.</info> Share each temporary password privately; each person sets their own at first sign-in.'
            : '<comment>Dry run — nothing saved. Re-run with --commit.</comment>');

        return self::SUCCESS;
    }

    private function mobile(?string $raw): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', (string) $raw);
        if (preg_match('/^0(4\d{8})$/', $digits, $m)) {
            return '+61'.$m[1];
        }

        return preg_match('/^614\d{8}$/', $digits) ? '+'.$digits : ($digits ?: null);
    }
}
