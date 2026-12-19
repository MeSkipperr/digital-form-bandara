<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Bagian - {{ $alat->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-gradient-to-b from-[#0E3A5E] via-[#12436B] to-[#0B2D4A] text-white flex flex-col">

    @includeIf('partials.ui-animations')

    <div class="w-full max-w-md mx-auto flex-1 flex flex-col justify-between px-5 py-8">

        {{-- Header --}}
        <div class="text-center pt-4 pb-6">
            <h1 class="text-2xl font-extrabold tracking-wide uppercase">
                {{ $alat->kategoriAlat->nama ?? $alat->id }}
            </h1>
            <p class="text-xs text-sky-100/80 mt-1">
                Pilih Area Pemindaian
            </p>
        </div>

        {{-- Alert Notifikasi --}}
        @if (session('warning'))
            <div class="mb-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-xs font-medium shadow-sm">
                {{ session('warning') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs font-medium shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Daftar Kartu Form (Tanpa Ikon) --}}
        <div class="flex flex-col gap-5 my-auto">
            @foreach ($daftarRiwayat as $riwayat)
                @php
                    $formAlat = $riwayat->formAlat;
                    $template = $formAlat->templateForm;
                    $status = $riwayat->status;
                    $bisaDikerjakan = $status === 'tertunda';
                @endphp

                <div class="card-smooth bg-[#F4F8FB] rounded-[28px] p-6 shadow-xl border {{ $bisaDikerjakan ? 'border-white/80' : 'border-slate-300/60 opacity-90' }}">
                    <div class="flex flex-col">
                        <h3 class="text-base md:text-lg font-extrabold text-[#102A43] leading-snug">
                            {{ $template->nama }}
                        </h3>

                        @if ($bisaDikerjakan)
                            <p class="text-xs text-slate-500 mt-1.5">
                                Mulai checklist untuk {{ strtolower($template->nama) }}.
                            </p>

                            <a href="{{ route('petugas.form', $formAlat->kodeTerenkripsi()) }}"
                               class="link-loading mt-4 w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-full bg-gradient-to-r from-[#17A29C] to-[#1D4E89] hover:opacity-95 active:scale-[0.98] text-white text-xs font-bold shadow-md transition"
                               data-loading-text="Membuka form checklist...">
                                <span>Isi Checklist</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        @else
                            <p class="text-xs text-slate-500 mt-1.5">
                                Form sudah tidak dapat dikerjakan hari ini.
                            </p>

                            <div class="mt-4 w-full inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-full text-xs font-bold border
                                {{ $status === 'bagus'
                                    ? 'bg-emerald-50 border-emerald-300 text-emerald-700'
                                    : ($status === 'kurang_bagus'
                                        ? 'bg-amber-50 border-amber-300 text-amber-700'
                                        : 'bg-slate-200/80 border-slate-300 text-slate-600') }}">
                                @if ($status === 'bagus')
                                    <span>Selesai &bull; Bagus</span>
                                @elseif ($status === 'kurang_bagus')
                                    <span>Selesai &bull; Kurang Bagus</span>
                                @else
                                    <span>{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tombol Kembali --}}
        <div class="pt-8 pb-2">
            <a href="{{ route('petugas.scan') }}"
               class="link-loading inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#17A29C] to-[#1D4E89] hover:opacity-95 active:scale-95 text-white text-xs font-bold shadow-md transition"
               data-loading-text="Kembali ke scanner...">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                <span>Kembali</span>
            </a>
        </div>

    </div>

</body>
</html>