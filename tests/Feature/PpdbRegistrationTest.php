<?php

namespace Tests\Feature;

use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    private function period(): PpdbPeriod
    {
        return PpdbPeriod::where('is_active', true)->firstOrFail();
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

    public function test_guest_can_register_and_gets_a_registration_number(): void
    {
        $response = $this->post(route('ppdb.store'), $this->payload());

        $registration = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();

        $response->assertRedirect(route('ppdb.success', $registration->no_pendaftaran));
        $this->assertSame($this->period()->id, $registration->period_id);
        $this->assertSame('baru', $registration->status);
    }

    public function test_nisn_is_normalized_before_saving(): void
    {
        $this->post(route('ppdb.store'), $this->payload(['nisn' => '0098 765 432']));

        $this->assertDatabaseHas('ppdb_registrations', ['nisn' => '0098765432']);
    }

    public function test_same_nisn_cannot_register_twice_in_one_period(): void
    {
        $this->post(route('ppdb.store'), $this->payload())->assertRedirect();

        $response = $this->from(route('ppdb.index'))->post(route('ppdb.store'), $this->payload([
            'nama' => 'Nama Berbeda',
            'no_hp' => '089999999999',
        ]));

        $response->assertRedirect(route('ppdb.index'));
        $response->assertSessionHasErrors('nisn');
        $this->assertSame(1, PpdbRegistration::where('nisn', '0098765432')->count());
    }

    public function test_duplicate_message_does_not_reveal_the_existing_name(): void
    {
        $this->post(route('ppdb.store'), $this->payload(['nama' => 'Pemilik Pertama']));

        $response = $this->from(route('ppdb.index'))->post(route('ppdb.store'), $this->payload([
            'nama' => 'Pemilik Kedua',
            'no_hp' => '089999999999',
        ]));

        $response->assertSessionHasErrors([
            'nisn' => 'NISN 0098765432 sudah terdaftar pada gelombang ini. Jika ini pendaftaran Anda, cek status dengan NISN dan tanggal lahir. Jika NISN yang Anda masukkan keliru, perbaiki lalu kirim ulang.',
        ]);
        $response->assertSessionDoesntHaveErrors('nama');
    }

    public function test_resubmitting_the_same_form_returns_the_existing_registration(): void
    {
        $first = $this->post(route('ppdb.store'), $this->payload());
        $registration = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();

        $second = $this->post(route('ppdb.store'), $this->payload());

        $first->assertRedirect(route('ppdb.success', $registration->no_pendaftaran));
        $second->assertRedirect(route('ppdb.success', $registration->no_pendaftaran));
        $this->assertSame(1, PpdbRegistration::where('nisn', '0098765432')->count());
    }

    public function test_cek_nisn_reports_a_registered_nisn(): void
    {
        $this->post(route('ppdb.store'), $this->payload());

        $this->get(route('ppdb.index', ['cek_nisn' => '0098765432']))
            ->assertOk()
            ->assertSee('NISN 0098765432 sudah terdaftar');
    }

    public function test_cek_nisn_reports_an_unregistered_nisn(): void
    {
        $this->get(route('ppdb.index', ['cek_nisn' => '0011111111']))
            ->assertOk()
            ->assertSee('NISN 0011111111 belum terdaftar');
    }

    public function test_cek_nisn_rejects_an_empty_value(): void
    {
        $this->get(route('ppdb.index', ['cek_nisn' => 'abc']))
            ->assertOk()
            ->assertSee('Masukkan NISN yang valid');
    }

    public function test_status_can_be_checked_with_nisn_number_and_birth_date(): void
    {
        $this->post(route('ppdb.store'), $this->payload());
        $registration = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();

        $this->get(route('ppdb.status', [
            'nisn' => '0098765432',
            'no_pendaftaran' => $registration->no_pendaftaran,
            'tgl_lahir' => '2011-05-17',
        ]))
            ->assertOk()
            ->assertSee('Siswa Percobaan')
            ->assertSee($registration->no_pendaftaran);
    }

    public function test_status_check_fails_with_the_wrong_birth_date(): void
    {
        $this->post(route('ppdb.store'), $this->payload());
        $registration = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();

        $this->get(route('ppdb.status', [
            'nisn' => '0098765432',
            'no_pendaftaran' => $registration->no_pendaftaran,
            'tgl_lahir' => '2011-05-18',
        ]))
            ->assertOk()
            ->assertSee('Data pendaftaran tidak ditemukan')
            ->assertDontSee('Siswa Percobaan');
    }

    public function test_status_check_fails_with_the_wrong_registration_number(): void
    {
        $this->post(route('ppdb.store'), $this->payload());

        $this->get(route('ppdb.status', [
            'nisn' => '0098765432',
            'no_pendaftaran' => 'PPDB20269999',
            'tgl_lahir' => '2011-05-17',
        ]))
            ->assertOk()
            ->assertSee('Data pendaftaran tidak ditemukan')
            ->assertDontSee('Siswa Percobaan');
    }

    public function test_status_page_is_separate_from_the_registration_page(): void
    {
        $this->get(route('ppdb.index'))
            ->assertOk()
            ->assertSee('Langkah mendaftar')
            ->assertSee(route('ppdb.status'))
            ->assertDontSee('name="no_pendaftaran"', false);

        $this->get(route('ppdb.status'))
            ->assertOk()
            ->assertSee('name="no_pendaftaran"', false)
            ->assertSee('name="tgl_lahir"', false);
    }

    public function test_check_nisn_endpoint_returns_html_for_javascript_clients(): void
    {
        $this->post(route('ppdb.store'), $this->payload());

        $this->getJson(route('ppdb.cek-nisn', ['nisn' => '0098765432']))
            ->assertOk()
            ->assertJson(['nisn' => '0098765432', 'exists' => true])
            ->assertJsonPath('html', fn (string $html) => str_contains($html, 'sudah terdaftar'));

        $this->getJson(route('ppdb.cek-nisn', ['nisn' => '0011111111']))
            ->assertOk()
            ->assertJson(['exists' => false])
            ->assertJsonPath('html', fn (string $html) => str_contains($html, 'belum terdaftar'));
    }

    public function test_check_nisn_endpoint_flags_invalid_input(): void
    {
        $this->getJson(route('ppdb.cek-nisn', ['nisn' => '123']))
            ->assertOk()
            ->assertJson(['valid' => false, 'exists' => false])
            ->assertJsonPath('html', fn (string $html) => str_contains($html, 'Masukkan NISN yang valid'));
    }

    public function test_honeypot_field_blocks_bot_submissions(): void
    {
        $response = $this->from(route('ppdb.index'))->post(route('ppdb.store'), $this->payload([
            'website' => 'http://spam.example.com',
        ]));

        $response->assertRedirect(route('ppdb.index'));
        $this->assertFalse(PpdbRegistration::where('nisn', '0098765432')->exists());
    }

    public function test_nisn_must_be_exactly_ten_digits(): void
    {
        $response = $this->from(route('ppdb.index'))->post(route('ppdb.store'), $this->payload([
            'nisn' => '009876543',
        ]));

        $response->assertSessionHasErrors(['nisn' => 'NISN harus terdiri dari 10 angka.']);
        $this->assertFalse(PpdbRegistration::where('nisn', '009876543')->exists());
    }

    public function test_registration_is_rejected_when_no_period_is_open(): void
    {
        PpdbPeriod::query()->update(['is_active' => false]);

        $this->post(route('ppdb.store'), $this->payload())->assertForbidden();
        $this->assertFalse(PpdbRegistration::where('nisn', '0098765432')->exists());
    }

    public function test_the_same_nisn_may_register_again_in_a_later_period(): void
    {
        $this->post(route('ppdb.store'), $this->payload());

        $this->period()->update(['is_active' => false]);

        PpdbPeriod::create([
            'name' => 'PPDB 2027/2028',
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonths(2),
            'quota' => 200,
            'is_active' => true,
        ]);

        $this->post(route('ppdb.store'), $this->payload())->assertRedirect();

        $this->assertSame(2, PpdbRegistration::where('nisn', '0098765432')->count());
    }

    public function test_database_rejects_a_duplicate_nisn_in_the_same_period(): void
    {
        $this->post(route('ppdb.store'), $this->payload());
        $existing = PpdbRegistration::where('nisn', '0098765432')->firstOrFail();

        $this->expectException(QueryException::class);

        PpdbRegistration::create([
            'period_id' => $existing->period_id,
            'no_pendaftaran' => 'PPDB20269999',
            'nama' => 'Duplikat',
            'nisn' => $existing->nisn,
            'tempat_lahir' => 'Kudus',
            'tgl_lahir' => '2011-05-17',
            'jk' => 'L',
            'asal_sekolah' => 'MTs Contoh',
            'nama_ortu' => 'Bapak Percobaan',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 1',
            'berkas' => [],
            'status' => 'baru',
        ]);
    }
}
