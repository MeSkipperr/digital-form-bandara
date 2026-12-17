<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Pengguna;
use App\Models\RiwayatPengecekan;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class DasborController extends Controller
{
    public function __invoke(Request $request): View
    {
        $periode = $request->query('periode') === '30' ? '30' : '7';
        $formPerHari = $this->formPerHari((int) $periode);

        return view('admin.dasbor', [
            'statusAlat' => $this->statusAlat(),
            'formHariIni' => $this->formHariIni(),
            'formPerHari' => $formPerHari['titik'],
            'batasGrafik' => $formPerHari['batas'],
            'langkahGrafik' => $formPerHari['langkah'],
            'titikSorot' => $formPerHari['sorot'],
            'penggunaAktif' => $this->penggunaAktif(),
            'periode' => $periode,
        ]);
    }

    /**
     * Labels follow the dashboard design ("Baik" instead of the badge label "Bagus").
     *
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function statusAlat(): array
    {
        $jumlah = Alat::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $label = ['perlu_perbaikan' => 'Perlu Perbaikan', 'bagus' => 'Baik'];

        return collect($label)
            ->map(fn (string $teks, string $status): array => [
                'label' => $teks,
                'value' => (int) ($jumlah[$status] ?? 0),
                'color' => Alat::DAFTAR_STATUS[$status]['warna'],
            ])
            ->values()
            ->all();
    }

    /**
     * The riwayat rows are generated at midnight Asia/Makassar, so "hari ini" follows that day.
     */
    protected const ZONA_WAKTU_HARIAN = 'Asia/Makassar';

    /**
     * Today's forms only: "Tertunda" counts pending rows generated today, "Bagus" and "Kurang Bagus" count
     * inspections done today.
     *
     * @return list<array{label: string, value: int, color: string}>
     */
    protected function formHariIni(): array
    {
        $awalHari = CarbonImmutable::now(self::ZONA_WAKTU_HARIAN)->startOfDay();
        $hariIni = [$awalHari->setTimezone(config('app.timezone')), $awalHari->endOfDay()->setTimezone(config('app.timezone'))];

        $tercatat = RiwayatPengecekan::query()
            ->whereIn('status', ['bagus', 'kurang_bagus'])
            ->whereBetween('dicek_pada', $hariIni)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            [
                'label' => 'Tertunda',
                'value' => RiwayatPengecekan::query()->where('status', 'tertunda')->whereBetween('dibuat_pada', $hariIni)->count(),
                'color' => '#64748B',
            ],
            [
                'label' => 'Bagus',
                'value' => (int) ($tercatat['bagus'] ?? 0),
                'color' => '#16A34A',
            ],
            [
                'label' => 'Kurang Bagus',
                'value' => (int) ($tercatat['kurang_bagus'] ?? 0),
                'color' => '#D97706',
            ],
        ];
    }

    /**
     * Forms filled (bagus or kurang_bagus) per day over the last $hari days, today last.
     *
     * @return array{titik: list<array{label: string, value: int, tooltip: string}>, batas: int, langkah: int, sorot: int}
     */
    protected function formPerHari(int $hari): array
    {
        $hariIni = CarbonImmutable::now()->startOfDay();
        $mulai = $hariIni->subDays($hari - 1);

        $jumlahPerTanggal = RiwayatPengecekan::query()
            ->whereIn('status', ['bagus', 'kurang_bagus'])
            ->whereBetween('dicek_pada', [$mulai, $hariIni->endOfDay()])
            ->pluck('dicek_pada')
            ->countBy(fn ($waktu): string => $waktu->toDateString());

        $titik = [];

        for ($i = 0; $i < $hari; $i++) {
            $tanggal = $mulai->addDays($i)->locale('id');

            $titik[] = [
                'label' => $hari > 7 ? (string) $tanggal->day : $tanggal->isoFormat('ddd'),
                'value' => (int) ($jumlahPerTanggal[$tanggal->toDateString()] ?? 0),
                'tooltip' => $tanggal->isoFormat('dddd, D MMM'),
            ];
        }

        $nilaiTertinggi = max(array_column($titik, 'value'));
        $batas = max(10, (int) ceil($nilaiTertinggi / 10) * 10);
        $langkah = 10;

        if ($batas > 50) {
            $batas = (int) ceil($nilaiTertinggi / 50) * 50;
            $langkah = intdiv($batas, 5);
        }

        return [
            'titik' => $titik,
            'batas' => $batas,
            'langkah' => $langkah,
            'sorot' => (int) array_search($nilaiTertinggi, array_column($titik, 'value'), true),
        ];
    }

    /**
     * Users whose account is active.
     *
     * @return Collection<int, Pengguna>
     */
    protected function penggunaAktif(): Collection
    {
        return Pengguna::query()
            ->where('aktif', true)
            ->orderBy('id')
            ->limit(5)
            ->get();
    }
}
