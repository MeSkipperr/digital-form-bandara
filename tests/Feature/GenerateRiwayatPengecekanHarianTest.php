<?php

namespace Tests\Feature;

use App\Models\FormAlat;
use App\Models\RiwayatPengecekan;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Mockery;
use Psr\Log\LoggerInterface;
use Tests\TestCase;

class GenerateRiwayatPengecekanHarianTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_one_pending_riwayat_for_every_form_alat(): void
    {
        $daftarFormAlat = FormAlat::factory()->count(3)->create();

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertDatabaseCount('riwayat_pengecekan', 3);

        foreach ($daftarFormAlat as $formAlat) {
            $this->assertDatabaseHas('riwayat_pengecekan', [
                'id_form_alat' => $formAlat->id,
                'id_pengguna' => null,
                'catatan' => null,
                'status' => 'tertunda',
                'dicek_pada' => null,
            ]);
        }
    }

    public function test_it_skips_form_alat_whose_alat_or_template_form_was_deleted(): void
    {
        $formAlat = FormAlat::factory()->create();
        FormAlat::factory()->create()->alat->delete();
        FormAlat::factory()->create()->templateForm->delete();

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertDatabaseCount('riwayat_pengecekan', 1);
        $this->assertDatabaseHas('riwayat_pengecekan', ['id_form_alat' => $formAlat->id]);
    }

    public function test_a_second_run_on_the_same_wita_day_adds_only_the_missing_riwayat(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 00:00:00', 'Asia/Makassar'));
        $lama = FormAlat::factory()->create();
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->travelTo(Carbon::parse('2026-12-20 15:00:00', 'Asia/Makassar'));
        $baru = FormAlat::factory()->create();
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame(1, $lama->riwayatPengecekan()->count());
        $this->assertSame(1, $baru->riwayatPengecekan()->count());
    }

    public function test_the_next_wita_day_gets_a_new_set_of_riwayat(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 00:00:00', 'Asia/Makassar'));
        $formAlat = FormAlat::factory()->create();
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->travelTo(Carbon::parse('2026-12-21 00:00:00', 'Asia/Makassar'));
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame(['terlewati', 'tertunda'], $formAlat->riwayatPengecekan()->orderBy('id')->pluck('status')->all());
    }

    public function test_local_simulation_treats_every_run_as_a_new_day(): void
    {
        $this->app['env'] = 'local';
        config(['app.simulasi_hari_riwayat' => true]);
        $formAlat = FormAlat::factory()->create();

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();
        $this->travel(10)->seconds();
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame(['terlewati', 'tertunda'], $formAlat->riwayatPengecekan()->orderBy('id')->pluck('status')->all());
    }

    public function test_local_without_the_simulation_follows_the_real_day(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 15:00:00', 'Asia/Makassar'));
        $this->app['env'] = 'local';
        config(['app.simulasi_hari_riwayat' => false]);
        $formAlat = FormAlat::factory()->create();

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();
        $this->travel(10)->seconds();
        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame(['tertunda'], $formAlat->riwayatPengecekan()->pluck('status')->all());
    }

    public function test_it_marks_pending_riwayat_from_previous_wita_days_as_terlewati(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 00:00:00', 'Asia/Makassar'));

        $kemarin = RiwayatPengecekan::factory()->tertunda()->create(['dibuat_pada' => Carbon::parse('2026-12-19 00:00:00', 'Asia/Makassar')]);
        $tanpaTanggal = RiwayatPengecekan::factory()->tertunda()->create();
        $tanpaTanggal->forceFill(['dibuat_pada' => null])->saveQuietly();
        $sudahDicek = RiwayatPengecekan::factory()->bagus()->create(['dibuat_pada' => Carbon::parse('2026-12-19 00:00:00', 'Asia/Makassar')]);

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame('terlewati', $kemarin->fresh()->status);
        $this->assertSame('terlewati', $tanpaTanggal->fresh()->status);
        $this->assertSame('bagus', $sudahDicek->fresh()->status);
    }

    public function test_it_keeps_pending_riwayat_of_the_current_wita_day(): void
    {
        $this->travelTo(Carbon::parse('2026-12-20 15:00:00', 'Asia/Makassar'));

        $hariIni = RiwayatPengecekan::factory()->tertunda()->create(['dibuat_pada' => Carbon::parse('2026-12-20 00:00:00', 'Asia/Makassar')]);

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame('tertunda', $hariIni->fresh()->status);
    }

    public function test_newly_generated_riwayat_stay_tertunda(): void
    {
        FormAlat::factory()->create();

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $this->assertSame(0, RiwayatPengecekan::query()->where('status', 'terlewati')->count());
        $this->assertSame(1, RiwayatPengecekan::query()->where('status', 'tertunda')->count());
    }

    public function test_it_logs_the_start_and_finish_of_each_run(): void
    {
        FormAlat::factory()->count(2)->create();

        $logger = Mockery::spy(LoggerInterface::class);
        Log::shouldReceive('channel')->with('riwayat_pengecekan')->andReturn($logger);

        $this->artisan('riwayat-pengecekan:generate')->assertSuccessful();

        $logger->shouldHaveReceived('info')
            ->with('Generate riwayat_pengecekan dimulai', Mockery::on(fn (array $konteks): bool => isset($konteks['waktu'])))
            ->once();
        $logger->shouldHaveReceived('info')
            ->with('Generate riwayat_pengecekan selesai', Mockery::on(fn (array $konteks): bool => $konteks['jumlah'] === 2))
            ->once();
    }

    public function test_it_is_scheduled_daily_at_midnight_wita_outside_local(): void
    {
        $event = collect($this->app->make(Schedule::class)->events())
            ->first(fn (Event $event): bool => str_contains($event->command, 'riwayat-pengecekan:generate'));

        $this->assertNotNull($event);
        $this->assertSame('0 0 * * *', $event->expression);
        $this->assertSame('Asia/Makassar', $event->timezone);
    }
}
