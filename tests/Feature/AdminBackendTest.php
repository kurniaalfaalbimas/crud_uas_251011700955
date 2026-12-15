<?php

namespace Tests\Feature;

use App\Models\JadwalKereta;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.jadwal-kereta.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.jadwal-kereta.create'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_with_a_hashed_password_and_log_out(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'username' => 'admin',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_authenticated', true)
            ->assertSessionHas('admin_user_id', $admin->id);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_authenticated');
    }

    public function test_admin_login_rejects_an_incorrect_password(): void
    {
        $this->createAdmin();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['username' => 'admin', 'password' => 'wrong-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('username')
            ->assertSessionMissing('admin_authenticated');
    }

    public function test_dashboard_shows_schedule_and_unique_station_totals(): void
    {
        $this->createAdmin();
        $first = $this->createSchedule(['stasiun_awal' => 'Gambir', 'stasiun_tujuan' => 'Bandung']);
        $this->createSchedule(['stasiun_awal' => 'Gambir', 'stasiun_tujuan' => 'Yogyakarta']);

        $this->adminSession()->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total jadwal')
            ->assertSee('Stasiun awal')
            ->assertSee('Stasiun tujuan')
            ->assertSee($first->nama_kereta);
    }

    public function test_admin_can_create_update_and_delete_a_schedule_and_its_images(): void
    {
        Storage::fake('public');
        $this->createAdmin();

        $this->adminSession()->post(route('admin.jadwal-kereta.store'), $this->validScheduleData())
            ->assertRedirect(route('admin.jadwal-kereta.index'))
            ->assertSessionHas('success');

        $schedule = JadwalKereta::query()->firstOrFail();
        $originalImage = $schedule->gambar;
        $this->assertDatabaseHas('jadwal_keretas', ['id' => $schedule->id, 'nama_kereta' => 'Argo Parahyangan']);
        Storage::disk('public')->assertExists($originalImage);

        $this->adminSession()->get(route('admin.jadwal-kereta.show', $schedule))
            ->assertOk()
            ->assertSee($schedule->nama_kereta)
            ->assertSee(asset('storage/'.$originalImage));

        $this->adminSession()->get(route('admin.jadwal-kereta.edit', $schedule))
            ->assertOk()
            ->assertSee('previewGambar', false);

        $this->adminSession()->post(route('admin.jadwal-kereta.update', $schedule), [
            '_method' => 'PUT',
            'nama_kereta' => 'Argo Parahyangan Ekspres',
            'stasiun_awal' => 'Gambir',
            'stasiun_tujuan' => 'Bandung',
            'waktu_keberangkatan' => '08:10',
            'waktu_kedatangan' => '10:55',
            'gambar' => UploadedFile::fake()->image('kereta-baru.png', 80, 60),
        ])->assertRedirect(route('admin.jadwal-kereta.index'))
            ->assertSessionHas('success');

        $schedule->refresh();
        $this->assertSame('Argo Parahyangan Ekspres', $schedule->nama_kereta);
        $this->assertSame('08:10', substr($schedule->waktu_keberangkatan, 0, 5));
        $this->assertNotSame($originalImage, $schedule->gambar);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($schedule->gambar);

        $this->adminSession()->delete(route('admin.jadwal-kereta.destroy', $schedule))
            ->assertRedirect(route('admin.jadwal-kereta.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('jadwal_keretas', ['id' => $schedule->id]);
        Storage::disk('public')->assertMissing($schedule->gambar);
    }

    public function test_schedule_form_validation_rejects_invalid_time_image_type_and_size(): void
    {
        Storage::fake('public');
        $this->createAdmin();

        $this->adminSession()->post(route('admin.jadwal-kereta.store'), [
            'nama_kereta' => '',
            'stasiun_awal' => '',
            'stasiun_tujuan' => '',
            'waktu_keberangkatan' => '25:80',
            'waktu_kedatangan' => 'invalid',
        ])->assertSessionHasErrors([
            'gambar', 'nama_kereta', 'stasiun_awal', 'stasiun_tujuan',
            'waktu_keberangkatan', 'waktu_kedatangan',
        ]);

        $this->adminSession()->post(route('admin.jadwal-kereta.store'), array_merge(
            $this->validScheduleData(),
            ['gambar' => UploadedFile::fake()->create('kereta.gif', 30, 'image/gif')],
        ))->assertSessionHasErrors('gambar');

        $this->adminSession()->post(route('admin.jadwal-kereta.store'), array_merge(
            $this->validScheduleData(),
            ['gambar' => UploadedFile::fake()->image('kereta.jpg')->size(2049)],
        ))->assertSessionHasErrors('gambar');
    }

    public function test_schedule_index_contains_datatables_assets_and_rows(): void
    {
        Storage::fake('public');
        $this->createAdmin();
        $schedule = $this->createSchedule();

        $this->adminSession()->get(route('admin.jadwal-kereta.index'))
            ->assertOk()
            ->assertSee('id="jadwalTable"', false)
            ->assertSee('dataTables.min.js')
            ->assertSee('id="confirmDeleteModal"', false)
            ->assertSee('data-delete-form', false)
            ->assertSee($schedule->nama_kereta);
    }

    public function test_admin_can_export_the_schedule_report_as_a_pdf(): void
    {
        Storage::fake('public');
        $this->createAdmin();
        $this->createSchedule();

        $response = $this->adminSession()->get(route('admin.laporan.jadwal-kereta'));

        $response
            ->assertOk()
            ->assertDownload('laporan-jadwal-kereta.pdf')
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_public_landing_page_reads_and_filters_database_schedules(): void
    {
        Storage::fake('public');
        $this->createSchedule(['stasiun_awal' => 'Gambir', 'stasiun_tujuan' => 'Bandung']);
        $this->createSchedule(['nama_kereta' => 'Taksaka', 'stasiun_awal' => 'Gambir', 'stasiun_tujuan' => 'Yogyakarta']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Argo Parahyangan')
            ->assertSee('Taksaka');

        $this->get(route('home', ['asal' => 'Gambir', 'tujuan' => 'Bandung']))
            ->assertOk()
            ->assertSee('Argo Parahyangan')
            ->assertDontSee('Taksaka');
    }

    public function test_admin_seeder_stores_a_hash_for_the_requested_password(): void
    {
        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('username', 'admin')->firstOrFail();

        $this->assertTrue(Hash::check('password123', $admin->password));
        $this->assertNotSame('password123', $admin->password);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function adminSession(): static
    {
        return $this->withSession([
            'admin_authenticated' => true,
            'admin_user_id' => User::query()->where('username', 'admin')->value('id'),
            'admin_username' => 'admin',
        ]);
    }

    /** @return array<string, mixed> */
    private function validScheduleData(): array
    {
        return [
            'gambar' => UploadedFile::fake()->image('kereta.jpg', 80, 60),
            'nama_kereta' => 'Argo Parahyangan',
            'stasiun_awal' => 'Gambir',
            'stasiun_tujuan' => 'Bandung',
            'waktu_keberangkatan' => '07:25',
            'waktu_kedatangan' => '10:18',
        ];
    }

    /** @param array<string, mixed> $overrides */
    private function createSchedule(array $overrides = []): JadwalKereta
    {
        return JadwalKereta::query()->create(array_merge([
            'gambar' => 'jadwal-kereta/contoh.jpg',
            'nama_kereta' => 'Argo Parahyangan',
            'stasiun_awal' => 'Gambir',
            'stasiun_tujuan' => 'Bandung',
            'waktu_keberangkatan' => '07:25:00',
            'waktu_kedatangan' => '10:18:00',
        ], $overrides));
    }
}
