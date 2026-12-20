<?php

namespace App\Console\Commands;

use App\Models\FormAlat;
use App\Models\RiwayatPengecekan;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Signature('riwayat-pengecekan:generate')]
#[Description('Tandai riwayat tertunda hari sebelumnya sebagai terlewati, lalu buat riwayat tertunda untuk setiap form alat')]
class GenerateRiwayatPengecekanHarian extends Command
{
    /**
     * Number of form_alat rows processed per bulk insert.
     */
    protected const UKURAN_CHUNK = 500;

    /**
     * Timezone of the airport day: a riwayat belongs to the WITA day it was generated in.
     */
    public const ZONA_WAKTU = 'Asia/Makassar';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $log = Log::channel('riwayat_pengecekan');
        $waktuMulai = microtime(true);

        $log->info('Generate riwayat_pengecekan dimulai', ['waktu' => now()->toDateTimeString()]);

        try {
            $jumlahTerlewati = $this->tandaiTertundaKedaluwarsa();
            $jumlahDibuat = 0;

            FormAlat::query()
                ->terpasang()
                ->select('id')
                ->chunkById(self::UKURAN_CHUNK, function (Collection $daftarFormAlat) use (&$jumlahDibuat): void {
                    RiwayatPengecekan::query()->insert(
                        $daftarFormAlat->map(fn (FormAlat $formAlat): array => [
                            'id_form_alat' => $formAlat->id,
                            'id_pengguna' => null,
                            'catatan' => null,
                            'status' => 'tertunda',
                            'dicek_pada' => null,
                            'dibuat_pada' => now(),
                        ])->all()
                    );

                    $jumlahDibuat += $daftarFormAlat->count();
                });
        } catch (Throwable $exception) {
            $log->error('Generate riwayat_pengecekan gagal', ['pesan' => $exception->getMessage()]);
            report($exception);

            return self::FAILURE;
        }

        $log->info('Generate riwayat_pengecekan selesai', [
            'jumlah' => $jumlahDibuat,
            'jumlah_terlewati' => $jumlahTerlewati,
            'durasi_ms' => (int) round((microtime(true) - $waktuMulai) * 1000),
        ]);

        $this->info("{$jumlahTerlewati} riwayat pengecekan ditandai terlewati.");
        $this->info("{$jumlahDibuat} riwayat pengecekan tertunda dibuat.");

        return self::SUCCESS;
    }

    /**
     * Mark every `tertunda` riwayat generated before the current day as `terlewati`. Old pending rows without
     * `dibuat_pada` come from before that column existed, so they are past too.
     */
    protected function tandaiTertundaKedaluwarsa(): int
    {
        $batasWaktu = $this->awalHariBerjalan();

        return RiwayatPengecekan::query()
            ->where('status', 'tertunda')
            ->where(fn (Builder $query) => $query->where('dibuat_pada', '<', $batasWaktu)->orWhereNull('dibuat_pada'))
            ->update(['status' => 'terlewati']);
    }

    /**
     * Start of the current day in WITA, in the app timezone the database stores. Locally the schedule simulates a
     * new day on every run, so every earlier batch counts as past.
     */
    protected function awalHariBerjalan(): Carbon
    {
        if (app()->isLocal()) {
            return now();
        }

        return now(self::ZONA_WAKTU)->startOfDay()->setTimezone(config('app.timezone'));
    }
}
