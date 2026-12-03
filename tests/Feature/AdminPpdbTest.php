<?php

namespace Tests\Feature;

use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPpdbTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();

        $this->actingAs(User::where('email', 'admin@marusrus.sch.id')->firstOrFail());
    }

    private function period(): PpdbPeriod
    {
        return PpdbPeriod::where('name', 'PPDB 2026/2027')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Siswa Percobaan',
            'nisn' => '0098765432',
            'tempat_lahir' => 'Kudus',
            'tgl_lahir' => '2011-05-17',
            'jk' => 'L',
            'asal_sekolah' => 'MTs Contoh',
            'nama_ortu' => 'Bapak Percobaan',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 1, Kudus',
            'berkas' => [
                'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 200, 'application/pdf'),
                'kk' => UploadedFile::fake()->create('kk.pdf', 200, 'application/pdf'),
            ],
        ], $overrides);
    }

    public function test_activating_a_period_deactivates_the_others(): void
    {
        $other = PpdbPeriod::create([
            'name' => 'PPDB 2027/2028',
            'start_date' => now()->addMonths(3),
            'end_date' => now()->addMonths(6),
            'quota' => 150,
            'is_active' => false,
        ]);

        $this->putJson(route('admin.ppdb-periods.update', $other->id), [
            'name' => $other->name,
            'start_date' => $other->start_date->format('Y-m-d'),
            'end_date' => $other->end_date->format('Y-m-d'),
            'quota' => 150,
            'is_active' => 1,
        ])->assertOk();

        $this->assertTrue($other->fresh()->is_active);
        $this->assertFalse($this->period()->fresh()->is_active);
        $this->assertSame(1, PpdbPeriod::where('is_active', true)->count());
    }

    public function test_a_period_with_registrations_cannot_be_deleted(): void
    {
        $response = $this->deleteJson(route('admin.ppdb-periods.destroy', $this->period()->id));

        $response->assertStatus(422);
        $this->assertDatabaseHas('ppdb_periods', ['id' => $this->period()->id]);
        $this->assertSame(8, PpdbRegistration::where('period_id', $this->period()->id)->count());
    }

    public function test_an_empty_period_can_be_deleted(): void
    {
        $empty = PpdbPeriod::create([
            'name' => 'Gelombang Kosong',
            'start_date' => now()->addMonths(3),
            'end_date' => now()->addMonths(4),
            'quota' => 10,
            'is_active' => false,
        ]);

        $this->deleteJson(route('admin.ppdb-periods.destroy', $empty->id))->assertOk();

        $this->assertDatabaseMissing('ppdb_periods', ['id' => $empty->id]);
    }

    public function test_deleting_a_registration_removes_its_uploaded_files(): void
    {
        $this->post(route('ppdb.store'), $this->payload());

        $registration = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();
        $paths = array_values($registration->berkas);

        $this->assertCount(2, $paths);

        foreach ($paths as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $this->deleteJson(route('admin.ppdb-registrations.destroy', $registration->id))->assertOk();

        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }

        $this->assertDatabaseMissing('ppdb_registrations', ['id' => $registration->id]);
    }

    public function test_quota_is_validated_as_a_non_negative_integer(): void
    {
        $this->putJson(route('admin.ppdb-periods.update', $this->period()->id), [
            'name' => 'PPDB 2026/2027',
            'start_date' => now()->subDays(45)->format('Y-m-d'),
            'end_date' => now()->addDays(75)->format('Y-m-d'),
            'quota' => -5,
        ])->assertStatus(422)->assertJsonValidationErrors('quota');
    }
}
