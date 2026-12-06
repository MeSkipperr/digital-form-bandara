<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\FormAlat;
use App\Models\RiwayatPengecekan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\GoogleDriveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PetugasController extends Controller
{
    public function beranda(Request $request)
    {
        $filter = $request->query('filter', 'hari_ini');

        $query = RiwayatPengecekan::with(['formAlat.alat', 'formAlat.templateForm', 'pengguna'])
            ->where('id_pengguna', Auth::id())
            ->where('status', '!=', 'tertunda');

        if ($filter !== 'semua') {
            $query->whereDate('dicek_pada', today());
        }

        $riwayatPengecekan = $query
            ->latest('dicek_pada')
            ->latest('id')
            ->get();

        return view('petugas.beranda', compact('riwayatPengecekan', 'filter'));
    }

    public function scan()
    {
        return view('petugas.scan');
    }

    // Cek Hasil Scan QR
    public function cekAlat($kode_alat)
    {
        $kode = trim($kode_alat);

        $alat = Alat::with(['kategoriAlat', 'formAlat.templateForm'])
            ->find($kode);

        if (! $alat) {
            return redirect()->route('petugas.scan')
                ->with('error', "Alat dengan ID '$kode' tidak ditemukan di sistem.");
        }

        $daftarForm = $alat->formAlat;

        if ($daftarForm->isEmpty()) {
            return redirect()->route('petugas.scan')
                ->with('error', "Alat '$kode' belum memiliki template form pengecekan.");
        }

        // Cek apakah alat ini termasuk kategori X-RAY
        $namaKategori = strtoupper($alat->kategoriAlat->nama ?? '');
        $isXray = str_contains($namaKategori, 'X-RAY') || str_contains($namaKategori, 'XRAY') || str_starts_with(strtoupper($alat->id), 'XRAY');

        // Khusus X-RAY: wajib diarahkan ke halaman Pilih Bagian dulu
        if ($isXray) {
            return view('petugas.pilih-bagian', compact('alat', 'daftarForm'));
        }

        // Selain X-RAY (ETD, WTMD, HHMD): langsung masuk ke 1 file form
        return redirect()->route('petugas.form', $daftarForm->first()->id);
    }

    // Tampilkan 1 File Form Dinamis
    public function tampilForm(FormAlat $formAlat)
    {
        abort_unless($formAlat->masihTerpasang(), 404);

        $formAlat->load(['alat.kategoriAlat', 'templateForm.tugas']);

        $alat = $formAlat->alat;
        $namaKategori = strtoupper($alat->kategoriAlat->nama ?? '');
        $isXray = str_contains($namaKategori, 'X-RAY') || str_contains($namaKategori, 'XRAY') || str_starts_with(strtoupper($alat->id), 'XRAY');

        return view('petugas.form-pengecekan', [
            'formAlat'    => $formAlat,
            'alat'        => $alat,
            'template'    => $formAlat->templateForm,
            'daftarTugas' => $formAlat->templateForm->tugas,
            'isXray'      => $isXray,
        ]);
    }

    public function simpanForm(Request $request, FormAlat $formAlat, GoogleDriveService $driveService)
    {
        abort_unless($formAlat->masihTerpasang(), 404);

        $formAlat->load(['alat.kategoriAlat', 'templateForm.tugas']);
        $daftarTugas = $formAlat->templateForm->tugas;

        $rules = [
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
        foreach ($daftarTugas as $tugas) {
            $rules['jawaban.'.$tugas->id] = ['required', 'in:bagus,kurang_bagus'];
        }

        $validated = $request->validate($rules, [
            'jawaban.*.required' => 'Semua poin pengecekan wajib diisi.',
        ]);

        $adaYangKurang = in_array('kurang_bagus', $validated['jawaban'] ?? [], true);
        $statusHasil = $adaYangKurang ? 'kurang_bagus' : 'bagus';
        $catatanUser = trim((string) ($validated['catatan'] ?? ''));
        $waktuCek = now();

        // Cek apakah alat ini termasuk kategori X-RAY (punya 2 form: Atas/Bawah & Samping)
        $namaKategori = strtoupper($formAlat->alat->kategoriAlat->nama ?? '');
        $isXray = str_contains($namaKategori, 'X-RAY')
            || str_contains($namaKategori, 'XRAY')
            || str_starts_with(strtoupper($formAlat->id_alat), 'XRAY')
            || str_starts_with(strtoupper($formAlat->id_alat), 'X-RAY');

        // 1. Simpan ke database dulu untuk mendapatkan ID riwayat
        $riwayat = DB::transaction(function () use ($formAlat, $statusHasil, $catatanUser, $adaYangKurang, $waktuCek, $isXray) {
            $riwayat = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
                ->where('status', 'tertunda')
                ->latest('id')
                ->first();

            $dataSimpan = [
                'id_form_alat' => $formAlat->id,
                'id_pengguna' => Auth::id(),
                'catatan' => $catatanUser !== '' ? $catatanUser : null,
                'status' => $statusHasil,
                'dicek_pada' => $waktuCek,
            ];

            if ($riwayat) {
                $riwayat->update($dataSimpan);
            } else {
                $riwayat = RiwayatPengecekan::create($dataSimpan);
            }

            if ($isXray) {
                // Khusus X-RAY: gabungkan evaluasi dari kedua form (Atas/Bawah & Samping)
                $this->sinkronkanStatusXray($formAlat->id_alat);
            } else {
                // Alat lain (1 form): langsung update status alat sesuai hasil form ini
                $formAlat->alat->update([
                    'status' => $adaYangKurang ? 'perlu_perbaikan' : 'bagus',
                ]);
            }

            return $riwayat;
        });

        // 2. Render tampilan hasil form menjadi PDF
        $gambarRelatif = ltrim((string) $formAlat->templateForm->path_gambar, '/');
        $pathGambarLokal = ($gambarRelatif !== '' && Storage::disk('public')->exists($gambarRelatif))
            ? Storage::disk('public')->path($gambarRelatif)
            : null;

        $pdf = Pdf::loadView('petugas.pdf-hasil-pengecekan', [
            'kodeLaporan'     => $riwayat->kode(),
            'alat'            => $formAlat->alat,
            'template'        => $formAlat->templateForm,
            'daftarTugas'     => $daftarTugas,
            'jawabanUser'     => $validated['jawaban'],
            'catatan'         => $catatanUser,
            'statusHasil'     => $statusHasil,
            'waktuCek'        => $waktuCek,
            'petugas'         => Auth::user(),
            'pathGambarLokal' => $pathGambarLokal,
        ])->setPaper('a4', 'portrait');

        $kontenPdf = $pdf->output();
        $namaFilePdf = $waktuCek->format('Y-m-d_H-i') . '_' . $formAlat->id_alat . '_' . $riwayat->kode() . '.pdf';

        // Simpan salinan lokal di storage/app/public/laporan-pdf
        Storage::disk('public')->put('laporan-pdf/' . $namaFilePdf, $kontenPdf);

        // 3. Upload PDF ke Google Drive
        try {
            $driveService->uploadPdf($namaFilePdf, $kontenPdf);
        } catch (\Throwable $e) {
            Log::error('Gagal upload PDF ke Google Drive: ' . $e->getMessage());
        }

        // 4. Redirect sesuai kategori alat
        if ($isXray) {
            return redirect()->route('petugas.cek', $formAlat->id_alat)
                ->with('success', 'Checklist ' . $formAlat->templateForm->nama . ' tersimpan & PDF terunggah ke Drive!');
        }

        return redirect()->route('petugas.beranda')
            ->with('success', 'Checklist ' . $formAlat->id_alat . ' tersimpan & PDF terunggah ke Drive!');
    }

    private function sinkronkanStatusXray(string $idAlat): void
    {
        $alat = Alat::with(['formAlat.riwayatPengecekan' => function ($query) {
            $query->where('status', '!=', 'tertunda')
                  ->latest('dicek_pada')
                  ->latest('id');
        }])->find($idAlat);

        if (! $alat) {
            return;
        }

        $formAktif = $alat->formAlat->filter(fn ($form) => $form->masihTerpasang());

        if ($formAktif->isEmpty()) {
            return;
        }

        $adaYangRusak = false;
        $semuaFormTerpenuhi = true;

        foreach ($formAktif as $form) {
            $riwayatTerakhir = $form->riwayatPengecekan->first();

            if (! $riwayatTerakhir) {
                $semuaFormTerpenuhi = false;
                continue;
            }

            if ($riwayatTerakhir->status === 'kurang_bagus') {
                $adaYangRusak = true;
                $semuaFormTerpenuhi = false;
            } elseif ($riwayatTerakhir->status !== 'bagus') {
                $semuaFormTerpenuhi = false;
            }
        }

        if ($adaYangRusak) {
            $alat->update(['status' => 'perlu_perbaikan']);
        } elseif ($semuaFormTerpenuhi) {
            $alat->update(['status' => 'bagus']);
        }
    }
}