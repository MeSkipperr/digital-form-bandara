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

    /**
     * Helper: cek apakah suatu alat memiliki lebih dari 1 form jadwal HARI INI.
     */
    private function hitungPunyaBanyakForm(string $idAlat): bool
    {
        $jumlahForm = RiwayatPengecekan::whereHas('formAlat', function ($q) use ($idAlat) {
                $q->where('id_alat', $idAlat);
            })
            ->whereDate('dibuat_pada', today())
            ->distinct('id_form_alat')
            ->count('id_form_alat');

        return $jumlahForm > 1;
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

        $alat = Alat::with(['kategoriAlat'])
            ->where('id', $kode)
            ->first();

        if (! $alat) {
            return redirect()->route('petugas.scan')
                ->with('error', "Alat dengan ID '$kode' tidak ditemukan di sistem.");
        }

        // Ambil daftar form alat HARI INI dari tabel riwayat_pengecekan (berdasarkan dibuat_pada)
        $daftarRiwayat = RiwayatPengecekan::with(['formAlat.templateForm'])
            ->whereHas('formAlat', function ($q) use ($alat) {
                $q->where('id_alat', $alat->id);
            })
            ->whereDate('dibuat_pada', today())
            ->orderBy('id', 'asc')
            ->get()
            ->unique('id_form_alat')
            ->values();

        if ($daftarRiwayat->isEmpty()) {
            return redirect()->route('petugas.scan')
                ->with('error', "Alat '$kode' belum memiliki jadwal/form pengecekan hari ini.");
        }

        // Jika jumlah form lebih dari 1 -> arahkan ke halaman Pilih Bagian
        if ($daftarRiwayat->count() > 1) {
            return view('petugas.pilih-bagian', compact('alat', 'daftarRiwayat'));
        }

        $riwayat = $daftarRiwayat->first();

        if ($riwayat->status !== 'tertunda') {
            $labelStatus = strtolower(str_replace('_', ' ', $riwayat->status));

            if ($riwayat->status === 'terlewati') {
                return redirect()->route('petugas.scan')
                    ->with('warning', "Form alat '{$kode}' sudah terlewati dan tidak dapat dikerjakan.");
            }

            return redirect()->route('petugas.scan')
                ->with('success', "Form alat '{$kode}' sudah dikerjakan dengan hasil {$labelStatus}.");
        }

        return redirect()->route('petugas.form', $riwayat->formAlat->kodeTerenkripsi());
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
        $punyaBanyakForm = $this->hitungPunyaBanyakForm($alat->id);

        // Cek status form HARI INI di riwayat_pengecekan
        $riwayat = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
            ->whereDate('dibuat_pada', today())
            ->latest('id')
            ->first();

        if (! $riwayat) {
            return redirect()->route('petugas.scan')
                ->with('error', 'Form ' . $formAlat->templateForm->nama . ' belum memiliki jadwal pengecekan hari ini.');
        }

        if ($riwayat->status !== 'tertunda') {
            $labelStatus = strtolower(str_replace('_', ' ', $riwayat->status));
            $ruteKembali = $punyaBanyakForm
                ? redirect()->route('petugas.cek', $alat->kodeTerenkripsi())
                : redirect()->route('petugas.scan');

            if ($riwayat->status === 'terlewati') {
                return $ruteKembali->with('warning', "Form {$formAlat->templateForm->nama} sudah terlewati dan tidak dapat dikerjakan.");
            }

            return $ruteKembali->with('success', "Form {$formAlat->templateForm->nama} sudah dikerjakan dengan hasil {$labelStatus}.");
        }

        return view('petugas.form-pengecekan', [
            'formAlat'        => $formAlat,
            'alat'            => $alat,
            'template'        => $formAlat->templateForm,
            'daftarTugas'     => $formAlat->templateForm->tugas,
            'punyaBanyakForm' => $punyaBanyakForm,
            'isXray'          => $punyaBanyakForm,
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

        $punyaBanyakForm = $this->hitungPunyaBanyakForm($formAlat->id_alat);

        // 0. Pastikan form HARI INI masih berstatus 'tertunda' di riwayat_pengecekan
        $riwayatAktif = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
            ->whereDate('dibuat_pada', today())
            ->where('status', 'tertunda')
            ->latest('id')
            ->first();

        if (! $riwayatAktif) {
            $ruteKembali = $punyaBanyakForm
                ? redirect()->route('petugas.cek', $formAlat->alat->kodeTerenkripsi())
                : redirect()->route('petugas.beranda');

            return $ruteKembali->with('warning', 'Form ' . $formAlat->templateForm->nama . ' sudah dikerjakan atau tidak dalam status tertunda.');
        }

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
                ->withErrors(['catatan' => 'Catatan wajib diisi karena terdapat pilihan yang tidak terpenuhi.']);
        }

        // 4. Anti double-submit dalam 15 detik terakhir
        $baruSajaSubmit = RiwayatPengecekan::where('id_form_alat', $formAlat->id)
            ->where('id_pengguna', Auth::id())
            ->where('status', '!=', 'tertunda')
            ->where('dicek_pada', '>=', now()->subSeconds(15))
            ->exists();

        if ($baruSajaSubmit) {
            return redirect()->route('petugas.beranda')
                ->with('success', 'Laporan pengecekan sebelumnya sudah tersimpan.');
        }

        // 5. Update record riwayat_pengecekan yang berstatus 'tertunda'
        $riwayat = DB::transaction(function () use ($formAlat, $riwayatAktif, $statusHasil, $catatanUser, $adaYangKurang, $waktuCek, $punyaBanyakForm) {
            $riwayatAktif->update([
                'id_pengguna' => Auth::id(),
                'catatan'     => $catatanUser !== '' ? $catatanUser : null,
                'status'      => $statusHasil,
                'dicek_pada'  => $waktuCek,
            ]);

            if ($punyaBanyakForm) {
                $this->sinkronkanStatusBanyakForm($formAlat->id_alat);
            } else {
                $formAlat->alat->update([
                    'status' => $adaYangKurang ? 'perlu_perbaikan' : 'bagus',
                ]);
            }

            return $riwayatAktif;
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

            Storage::disk('public')->put('laporan-pdf/' . $namaFilePdf, $kontenPdf);

            // Upload PDF ke Google Drive & simpan url_drive jika berhasil
            try {
                $hasilUpload = $driveService->uploadPdf($namaFilePdf, $kontenPdf);

                if (! empty($hasilUpload)) {
                    $urlDrive = is_string($hasilUpload)
                        ? $hasilUpload
                        : ($hasilUpload['webViewLink'] ?? $hasilUpload['url'] ?? null);

                    if ($urlDrive) {
                        $riwayat->update(['url_drive' => $urlDrive]);
                    }
                }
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

        // 8. Redirect sesuai jumlah form pada alat
        $ruteTujuan = $punyaBanyakForm
            ? redirect()->route('petugas.cek', $formAlat->alat->kodeTerenkripsi())
            : redirect()->route('petugas.beranda');

        $labelTarget = $punyaBanyakForm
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

    private function sinkronkanStatusBanyakForm(string $idAlat): void
    {
        $alat = Alat::with(['formAlat.riwayatPengecekan' => function ($query) {
            $query->whereDate('dibuat_pada', today())
                  ->where('status', '!=', 'tertunda')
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

        return redirect()->route('petugas.cek', $alat->kodeTerenkripsi());
    }
}