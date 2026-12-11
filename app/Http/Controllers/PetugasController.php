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
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;


class PetugasController extends Controller
{
    public function beranda(Request $request)
    {
        $filter = $request->query('filter', 'hari_ini');

        $query = RiwayatPengecekan::with(['formAlat.alat', 'formAlat.templateForm', 'pengguna'])
            ->where('id_pengguna', Auth::id())
            ->where('status', '!=', 'tertunda')
            ->latest('dicek_pada')
            ->latest('id');

        if ($filter === 'semua') {
            $riwayatPengecekan = $query
                ->where('dicek_pada', '>=', now()->subDays(30)->startOfDay())
                ->paginate(10)
                ->withQueryString();
        } else {
            $riwayatPengecekan = $query
                ->whereDate('dicek_pada', today())
                ->get();
        }

        return view('petugas.beranda', compact('riwayatPengecekan', 'filter'));
    }

    public function scan()
    {
        return view('petugas.scan');
    }

    // Cek Hasil Scan QR
    public function cekAlat(string $token)
    {
        try {
            $kode = trim(Crypt::decryptString($token));
        } catch (DecryptException $e) {
            return redirect()->route('petugas.scan')
                ->with('error', 'Tautan alat tidak valid atau telah dimodifikasi.');
        }

        $alat = Alat::with(['kategoriAlat', 'formAlat.templateForm'])
            ->where('id', $kode)
            ->first();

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
        return redirect()->route('petugas.form', $daftarForm->first()->kodeTerenkripsi());
    }

    // Tampilkan 1 File Form Dinamis
    public function tampilForm(string $token)
    {
        try {
            $idFormAlat = Crypt::decryptString($token);
        } catch (DecryptException $e) {
            return redirect()->route('petugas.scan')
                ->with('error', 'Tautan form tidak valid atau telah dimodifikasi.');
        }

        $formAlat = FormAlat::find($idFormAlat);

        if (! $formAlat || ! $formAlat->masihTerpasang()) {
            return redirect()->route('petugas.scan')
                ->with('error', 'Form pengecekan tidak ditemukan atau sudah tidak aktif.');
        }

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

    public function simpanForm(Request $request, string $token, GoogleDriveService $driveService)
    {
        try {
            $idFormAlat = Crypt::decryptString($token);
        } catch (DecryptException $e) {
            return redirect()->route('petugas.scan')
                ->with('error', 'Tautan form tidak valid atau telah dimodifikasi.');
        }

        $formAlat = FormAlat::findOrFail($idFormAlat);
        abort_unless($formAlat->masihTerpasang(), 404);

        $formAlat->load(['alat.kategoriAlat', 'templateForm.tugas']);
        $daftarTugas = $formAlat->templateForm->tugas;
        $validTugasIds = $daftarTugas->pluck('id')->all();

        abort_if(empty($validTugasIds), 422, 'Template form belum memiliki poin pengecekan.');

        // 1. Validasi jumlah & isi jawaban
        $rules = [
            'jawaban' => ['required', 'array', 'size:' . count($validTugasIds)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($daftarTugas as $tugas) {
            $rules['jawaban.' . $tugas->id] = ['required', 'in:bagus,kurang_bagus'];
        }

        $validated = $request->validate($rules, [
            'jawaban.required'   => 'Jawaban checklist wajib diisi.',
            'jawaban.size'       => 'Semua poin pengecekan wajib diisi lengkap.',
            'jawaban.*.required' => 'Semua poin pengecekan wajib diisi.',
            'jawaban.*.in'       => 'Pilihan status pengecekan tidak valid.',
            'catatan.max'        => 'Catatan maksimal 1000 karakter.',
        ]);

        // 2. Pastikan tidak ada ID tugas asing yang disisipkan lewat Inspect Element
        $keyTidakValid = array_diff(array_keys($validated['jawaban']), $validTugasIds);
        abort_if(! empty($keyTidakValid), 422, 'Data poin pengecekan tidak sesuai dengan template.');

        $adaYangKurang = in_array('kurang_bagus', $validated['jawaban'], true);
        $statusHasil = $adaYangKurang ? 'kurang_bagus' : 'bagus';
        $catatanUser = strip_tags(trim((string) ($validated['catatan'] ?? '')));
        $waktuCek = now();

        // 3. Validasi sisi server: wajib isi catatan jika ada poin 'kurang_bagus'
        if ($adaYangKurang && $catatanUser === '') {
            return back()
                ->withInput()
                ->withErrors(['catatan' => 'Catatan wajib diisi karena terdapat item yang kurang bagus.']);
        }

        // 4. Anti double-submit: cegah penyimpanan ganda dalam 15 detik terakhir untuk form & petugas yang sama
        $baruSajaSubmit = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
            ->where('id_pengguna', Auth::id())
            ->where('status', '!=', 'tertunda')
            ->where('dicek_pada', '>=', now()->subSeconds(15))
            ->exists();

        if ($baruSajaSubmit) {
            return redirect()->route('petugas.beranda')
                ->with('success', 'Laporan pengecekan sebelumnya sudah tersimpan.');
        }

        // Cek apakah alat ini termasuk kategori X-RAY (punya 2 form: Atas/Bawah & Samping)
        $namaKategori = strtoupper($formAlat->alat->kategoriAlat->nama ?? '');
        $isXray = str_contains($namaKategori, 'X-RAY')
            || str_contains($namaKategori, 'XRAY')
            || str_starts_with(strtoupper($formAlat->id_alat), 'XRAY')
            || str_starts_with(strtoupper($formAlat->id_alat), 'X-RAY');

        // 5. Simpan ke database dulu untuk mendapatkan ID riwayat
        $riwayat = DB::transaction(function () use ($formAlat, $statusHasil, $catatanUser, $adaYangKurang, $waktuCek, $isXray) {
            $riwayat = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
                ->where('status', 'tertunda')
                ->latest('id')
                ->first();

            $dataSimpan = [
                'id_form_alat' => $formAlat->id,
                'id_pengguna'  => Auth::id(),
                'catatan'      => $catatanUser !== '' ? $catatanUser : null,
                'status'       => $statusHasil,
                'dicek_pada'   => $waktuCek,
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

        // 6 & 7. Render PDF, simpan lokal, dan upload ke Google Drive dengan error handling
        $gagalUploadDrive = false;
        $gagalBuatPdf = false;

        try {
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

            // Upload PDF ke Google Drive
            try {
                $driveService->uploadPdf($namaFilePdf, $kontenPdf);
            } catch (\Throwable $e) {
                $gagalUploadDrive = true;
                Log::error('Gagal upload PDF ke Google Drive: ' . $e->getMessage(), [
                    'kode_laporan' => $riwayat->kode(),
                    'file_pdf'     => $namaFilePdf,
                ]);
            }
        } catch (\Throwable $e) {
            $gagalBuatPdf = true;
            Log::error('Gagal membuat/menyimpan file PDF laporan: ' . $e->getMessage(), [
                'kode_laporan' => $riwayat->kode(),
                'id_form_alat' => $formAlat->id,
            ]);
        }

        // 8. Redirect sesuai kategori alat
        $ruteTujuan = $isXray
            ? redirect()->route('petugas.cek', $formAlat->alat->kodeTerenkripsi())
            : redirect()->route('petugas.beranda');

        $labelTarget = $isXray
            ? $formAlat->templateForm->nama
            : $formAlat->id_alat;

        if ($gagalBuatPdf) {
            return $ruteTujuan->with(
                'warning',
                'Checklist ' . $labelTarget . ' tersimpan di sistem, tetapi file PDF gagal dibuat. Hubungi admin.'
            );
        }

        if ($gagalUploadDrive) {
            return $ruteTujuan->with(
                'warning',
                'Checklist ' . $labelTarget . ' tersimpan & PDF lokal dibuat, tetapi gagal diunggah ke Google Drive.'
            );
        }

        return $ruteTujuan->with(
            'success',
            'Checklist ' . $labelTarget . ' tersimpan & PDF terunggah ke Drive!'
        );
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

    public function prosesScan(Request $request)
{
    $kodeBersih = strtoupper(trim((string) $request->input('kode_alat')));

    if (! preg_match('/^[A-Z0-9\-_]{2,30}$/', $kodeBersih)) {
        return redirect()->route('petugas.scan')
            ->with('error', 'Format kode QR alat tidak valid.');
    }

    $alat = Alat::find($kodeBersih);
    if (! $alat) {
        return redirect()->route('petugas.scan')
            ->with('error', 'Alat dengan kode "' . $kodeBersih . '" tidak terdaftar.');
    }

    // Redirect ke URL dengan kode alat yang sudah di-hash/enkripsi
    return redirect()->route('petugas.cek', $alat->kodeTerenkripsi());
}
}