<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Area Pemindaian - {{ $alat->id }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#12345A] min-h-screen flex flex-col justify-between font-['Inter'] text-white px-6 py-8 relative overflow-hidden">

    <!-- ========================================================= -->
    <!-- LATAR BELAKANG GELOMBANG & GARIS ASIMETRIS                -->
    <!-- ========================================================= -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <!-- Gradasi dasar -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#164A6E] via-[#174873] to-[#12345A]"></div>

        <!-- Gelombang organik SVG -->
        <svg class="w-full h-full object-cover" viewBox="0 0 390 844" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M-30 10C90 35 230 -20 340 60C430 125 360 280 240 310C120 340 10 260 -30 330V10Z" fill="#19A7A0" fill-opacity="0.14"/>
            <path d="M420 220C310 270 250 400 320 520C390 640 240 730 110 780C20 815 -20 700 -40 620V860H420V220Z" fill="#0F2B4A" fill-opacity="0.55"/>
            <path d="M-20 460C90 430 180 540 130 660C80 780 -20 820 -40 844V460H-20Z" fill="#1D4E89" fill-opacity="0.45"/>
            <!-- Garis lengkung tipis -->
            <path d="M-20 215C110 265 270 205 410 125" stroke="#19A7A0" stroke-opacity="0.3" stroke-width="1.2"/>
        </svg>
    </div>

    <!-- ========================================================= -->
    <!-- HEADER: X-RAY & PILIH AREA PEMINDAIAN                     -->
    <!-- ========================================================= -->
    <div class="anim-fade-up relative z-10 text-center pt-2 max-w-md mx-auto w-full">
        <h1 class="text-xl font-extrabold tracking-wide uppercase">
            {{ $alat->kategoriAlat->nama ?? 'X-RAY' }}
        </h1>
        <p class="text-xs text-blue-100/85 font-medium mt-1">
            Pilih Area Pemindaian
        </p>

        @if(session('success'))
            <div class="anim-alert mt-4 p-3 rounded-2xl bg-[#19A7A0]/25 border border-[#19A7A0] text-white text-xs font-medium flex items-center justify-between gap-2 backdrop-blur-xs">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-[#5eead4]"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="tutupAlert(this.closest('.anim-alert'))" class="text-white/70 hover:text-white transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('warning'))
            <div data-persist class="anim-alert mt-4 p-3 rounded-2xl bg-amber-500/25 border border-amber-300 text-white text-xs font-medium flex items-center justify-between gap-2 backdrop-blur-xs">
                <div class="flex items-center gap-2 text-left">
                    <i class="fa-solid fa-triangle-exclamation text-amber-300 shrink-0"></i>
                    <span>{{ session('warning') }}</span>
                </div>
                <button type="button" onclick="tutupAlert(this.closest('.anim-alert'))" class="text-white/70 hover:text-white transition shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- ========================================================= -->
    <!-- KARTU PILIHAN AREA (BAGIAN ATAS/BAWAH & BAGIAN SAMPING)   -->
    <!-- ========================================================= -->
    <div class="relative z-10 space-y-6 my-auto max-w-md w-full mx-auto py-4">
        @foreach($daftarForm as $itemForm)
            @php
                $sudahDicekHariIni = $itemForm->riwayatPengecekan()
                    ->whereNot('status', 'tertunda')
                    ->whereDate('dicek_pada', today())
                    ->exists();

                $namaArea = strtolower($itemForm->templateForm->nama ?? '');
                $isSamping = str_contains($namaArea, 'samping');
            @endphp

            <div class="anim-fade-up card-smooth bg-[#F3F6FA] text-[#1F2937] rounded-[28px] p-6 shadow-[0_12px_30px_rgba(8,25,48,0.28)] relative"
                 style="animation-delay: {{ ($loop->index + 1) * 90 }}ms;">
                
                <!-- Badge Status Selesai (jika sudah diisi hari ini) -->
                @if($sudahDicekHariIni)
                    <span class="absolute top-3.5 right-4 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">
                        <i class="fa-solid fa-circle-check"></i> Selesai
                    </span>
                @endif

                <div class="flex items-center gap-5">
                    <!-- KIRI: ILUSTRASI SVG KUSTOM SESUAI AREA -->
                    <div class="w-24 h-28 flex items-center justify-center shrink-0">
                        @if($isSamping)
                            <!-- SVG Ilustrasi Bagian Samping -->
                            <svg class="w-24 h-24" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="gradBoxSamping_{{ $itemForm->id }}" x1="36" y1="24" x2="72" y2="72" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#19A7A0"/>
                                        <stop offset="1" stop-color="#1D4E89"/>
                                    </linearGradient>
                                </defs>
                                <!-- Garis Sensor Vertikal Kiri -->
                                <path d="M18 18V78" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M11 48H18" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                                <!-- Lengkungan Gelombang Kiri -->
                                <path d="M26 28C23.5 39 23.5 57 26 68" stroke="#19A7A0" stroke-width="2.2" stroke-linecap="round"/>
                                <!-- Objek Pemindaian (Koper/Paket) -->
                                <path d="M35 33L52 24L69 33V65C69 67.2091 67.2091 69 65 69H39C36.7909 69 35 67.2091 35 65V33Z" fill="url(#gradBoxSamping_{{ $itemForm->id }})"/>
                                <!-- Lengkungan Gelombang Kanan -->
                                <path d="M77 28C79.5 39 79.5 57 77 68" stroke="#19A7A0" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        @else
                            <!-- SVG Ilustrasi Bagian Atas/Bawah -->
                            <svg class="w-24 h-28" viewBox="0 0 96 112" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="gradBoxAB_{{ $itemForm->id }}" x1="30" y1="34" x2="66" y2="78" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#19A7A0"/>
                                        <stop offset="1" stop-color="#1D4E89"/>
                                    </linearGradient>
                                </defs>
                                <!-- Garis Sensor Horizontal Atas -->
                                <path d="M48 11V18" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M18 18H78" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                                <!-- Gelombang Atas -->
                                <path d="M30 25L48 31L66 25" stroke="#19A7A0" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <!-- Objek Pemindaian -->
                                <path d="M30 42L48 33L66 42V72C66 74.2091 64.2091 76 62 76H34C31.7909 76 30 74.2091 30 72V42Z" fill="url(#gradBoxAB_{{ $itemForm->id }})"/>
                                <path d="M48 33V76" stroke="#12345A" stroke-opacity="0.35" stroke-width="1.2"/>
                                <!-- Gelombang Bawah -->
                                <path d="M30 83L48 77L66 83" stroke="#19A7A0" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <!-- Garis Sensor Horizontal Bawah -->
                                <path d="M18 90H78" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M48 90V97" stroke="#1D4E89" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </div>

                    <!-- KANAN: JUDUL, DESKRIPSI & TOMBOL ISI CHECKLIST -->
                    <div class="flex-1 min-w-0">
                        <h2 class="text-base font-extrabold text-[#1F2937] leading-snug">
                            {{ $itemForm->templateForm->nama }}
                        </h2>

                        <p class="text-[11px] text-slate-500 leading-relaxed mt-1">
                            @if($isSamping)
                                Mulai checklist untuk pemindaian dari sisi samping.
                            @else
                                Mulai checklist untuk pemindaian atas &amp; bawah.
                            @endif
                        </p>

                        <a href="{{ route('petugas.form', $itemForm->kodeTerenkripsi()) }}" 
                           class="link-loading mt-4 w-full py-2.5 px-4 rounded-full bg-gradient-to-r from-[#19A7A0] to-[#1D4E89] hover:opacity-95 active:scale-[0.98] text-white text-xs font-bold shadow-md transition flex items-center justify-center gap-2"
                           data-loading-text="Membuka formulir...">
                            <span>Isi Checklist</span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ========================================================= -->
    <!-- TOMBOL KEMBALI (KIRI BAWAH)                               -->
    <!-- ========================================================= -->
    <div class="anim-fade-up relative z-10 max-w-md mx-auto w-full pt-2" style="animation-delay: 260ms;">
        <a href="{{ route('petugas.scan') }}" 
           class="link-loading inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#19A7A0] to-[#1D4E89] hover:opacity-95 active:scale-95 text-white text-xs font-bold shadow-lg transition"
           data-loading-text="Kembali ke pemindai...">
            <i class="fa-solid fa-chevron-left text-[10px]"></i>
            <span>Kembali</span>
        </a>
    </div>

    @include('partials.ui-animations')
</body>
</html>