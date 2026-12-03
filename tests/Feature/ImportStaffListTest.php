<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImportStaffListTest extends TestCase
{
    use RefreshDatabase;

    private function file(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'staff');
        file_put_contents($path, json_encode([
            ['name' => 'Test Casual', 'email' => 'Test.Casual@example.test', 'mobile' => '0412 000 001', 'hourly_rate' => 35, 'saturday_rate' => 37, 'sunday_rate' => 55],
            ['name' => 'Test Contractor', 'email' => 'test.contractor@example.test', 'mobile' => '0412 000 002', 'abn' => '11 111 111 111', 'hourly_rate' => 40, 'notes' => 'Visa status: Tourist visa'],
        ]));

        return $path;
    }

    public function test_dry_run_saves_nothing(): void
    {
        $this->artisan('apq:import:staff-list', ['file' => $this->file()])->assertSuccessful();
        $this->assertSame(0, User::count());
    }

    public function test_it_creates_staff_with_rates_abn_and_notes(): void
    {
        $this->artisan('apq:import:staff-list', ['file' => $this->file(), '--commit' => true])->assertSuccessful();

        $a = User::where('email', 'test.casual@example.test')->sole();
        $this->assertSame('+61412000001', $a->mobile);
        $this->assertSame('casual', $a->employment_type->value);
        $this->assertEquals([35, 37, 55], [$a->hourly_rate, $a->saturday_rate, $a->sunday_rate]);
        $this->assertTrue($a->must_change_password);

        $b = User::where('email', 'test.contractor@example.test')->sole();
        $this->assertSame('contractor_abn', $b->employment_type->value);
        $this->assertSame('11111111111', $b->abn);
        $this->assertNull($b->sunday_rate);
        $this->assertSame('Visa status: Tourist visa', $b->notes);
    }

    public function test_running_it_twice_updates_instead_of_duplicating(): void
    {
        $file = $this->file();
        $this->artisan('apq:import:staff-list', ['file' => $file, '--commit' => true])->assertSuccessful();
        $this->artisan('apq:import:staff-list', ['file' => $file, '--commit' => true])->assertSuccessful();

        $this->assertSame(2, User::count());
    }
}
