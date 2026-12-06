<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Petugas - Inspeksi Bandara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] text-[#1F2937] font-['Inter'] min-h-screen relative overflow-x-hidden flex flex-col justify-between">

    <!-- ========================================================= -->
    <!-- 4 ORNAMEN GARIS SVG LENGKUNG (LATAR BELAKANG)             -->
    <!-- ========================================================= -->
    <div class="fixed top-0 right-0 pointer-events-none z-0">
        <svg width="306" height="99" viewBox="0 0 306 99" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.480469 -40.2725C90.7369 80.5451 226.122 13.4242 338.942 -13.4241" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.22"/>
            <path d="M23.0444 -40.2725C107.66 93.9692 237.403 33.5605 338.942 13.4242" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.22"/>
            <path d="M45.6089 -40.2725C124.583 107.393 248.686 53.6967 338.942 40.2726" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.25"/>
            <path d="M68.1729 -40.2725C141.506 120.818 259.968 73.833 338.942 67.1209" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.2"/>
            <path opacity="0.6" d="M90.7368 -40.2725C158.429 134.242 271.25 93.9692 338.942 93.9692" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.22"/>
        </svg>
    </div>

    <div class="fixed left-0 top-1/3 pointer-events-none z-0">
        <svg width="44" height="505" viewBox="0 0 44 505" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M-33.8462 0.460938C78.9743 94.4301 56.4102 309.217 -33.8462 403.186" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.22"/>
            <path d="M-33.8462 27.3093C67.6923 114.566 45.1282 329.353 -33.8462 423.322" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path d="M-33.8462 54.1576C56.4102 134.703 33.8461 349.489 -33.8462 443.459" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.22"/>
            <path d="M-33.8462 81.006C45.1282 154.839 22.5641 369.626 -33.8462 463.595" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.15"/>
            <path opacity="0.5" d="M-33.8462 107.854C33.8461 174.975 11.282 389.762 -33.8462 483.731" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.22"/>
            <path opacity="0.3" d="M-33.8462 134.703C22.5641 195.111 -3.60012e-05 409.898 -33.8462 503.867" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.22"/>
        </svg>
    </div>

    <div class="fixed right-0 top-24 pointer-events-none z-0">
        <svg width="52" height="498" viewBox="0 0 52 498" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M85.426 0.503174C-38.6766 81.0482 -16.1125 268.987 85.426 376.38" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path d="M85.426 27.3516C-27.3945 107.897 -4.83038 289.123 85.426 396.516" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.25"/>
            <path d="M85.4259 54.2C-16.1126 134.745 6.45153 309.259 85.4259 416.653" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path d="M85.426 81.0481C-4.83046 161.593 17.7336 329.395 85.426 436.789" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.2"/>
            <path opacity="0.6" d="M85.4261 107.896C6.45177 188.442 29.0159 349.532 85.4261 456.925" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path opacity="0.4" d="M85.4258 134.745C17.7335 215.29 40.2976 369.668 85.4258 477.061" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path opacity="0.2" d="M85.4259 161.593C29.0157 242.138 51.5798 389.804 85.4259 497.198" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
        </svg>
    </div>

    <div class="fixed right-0 bottom-0 pointer-events-none z-0">
        <svg width="44" height="230" viewBox="0 0 44 230" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M76.8874 0.362183C-35.9331 107.756 -13.369 282.27 76.8874 362.815" stroke="#1D4E89" stroke-opacity="0.1"/>
            <path d="M76.8873 27.2104C-24.6511 127.892 -2.08704 302.406 76.8873 382.951" stroke="#19A7A0" stroke-opacity="0.15"/>
        </svg>
    </div>

    <!-- ========================================================= -->
    <!-- KONTEN UTAMA                                              -->
    <!-- ========================================================= -->
    <div id="kontenUtama" class="relative z-10 w-full max-w-md mx-auto px-5 pt-7 pb-28 flex-1 flex flex-col">

        <!-- CARD HEADER SELAMAT DATANG -->
        <div class="bg-white rounded-[22px] px-5 py-4 shadow-[0_6px_24px_rgba(18,52,90,0.08)] border border-slate-100 flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <!-- Avatar Bulat Gradien Toska-Biru + Titik Hijau Online -->
                <div class="relative shrink-0">
                    <div class="w-14 h-14 rounded-full p-[3px] bg-gradient-to-b from-[#19A7A0] to-[#12345A]">
                        <div class="w-full h-full rounded-full bg-white flex flex-col items-center justify-end overflow-hidden pt-1.5">
                            <!-- Kepala -->
                            <div class="w-5 h-5 rounded-full bg-gradient-to-b from-[#19A7A0] to-[#1D4E89] mb-0.5"></div>
                            <!-- Bahu -->
                            <div class="w-9 h-4 rounded-t-full bg-gradient-to-b from-[#1D4E89] to-[#12345A]"></div>
                        </div>
                    </div>
                    <!-- Indikator Online Hijau -->
                    <span class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full bg-[#22C55E] ring-2 ring-white"></span>
                </div>

                <div>
                    <p class="text-sm font-extrabold text-[#9CA3AF] leading-tight">
                        Selamat Datang
                    </p>
                    <h1 class="text-base font-medium text-[#9CA3AF] mt-0.5 leading-tight">
                        {{ Auth::user()->nama }}
                    </h1>
                </div>
            </div>

            <!-- Tombol Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar"
                    class="w-9 h-9 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-500 flex items-center justify-center transition">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium text-center shadow-2xs">
                <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
            </div>
        @endif

        <!-- KONTAINER UTAMA RIWAYAT -->
        <div class="bg-white/95 backdrop-blur-xs rounded-[24px] border border-[#1D4E89]/50 shadow-xs p-5 flex-1 flex flex-col max-h-[62vh]">
            <h2 class="text-center text-xl font-extrabold text-[#164278] tracking-wide mb-3 shrink-0">
                Riwayat
            </h2>

            <!-- Switch Filter: Hari Ini vs Semua Riwayat -->
            <div class="grid grid-cols-2 gap-1.5 bg-[#EEF2F7] p-1 rounded-full mb-4 shrink-0">
                <a href="{{ route('petugas.beranda', ['filter' => 'hari_ini']) }}"
                   class="py-1.5 rounded-full text-center text-[11px] font-bold transition {{ $filter !== 'semua' ? 'bg-[#164278] text-white shadow-xs' : 'text-slate-500 hover:text-[#164278]' }}">
                    Hari Ini
                </a>
                <a href="{{ route('petugas.beranda', ['filter' => 'semua']) }}"
                   class="py-1.5 rounded-full text-center text-[11px] font-bold transition {{ $filter === 'semua' ? 'bg-[#164278] text-white shadow-xs' : 'text-slate-500 hover:text-[#164278]' }}">
                    Semua Riwayat
                </a>
            </div>

            <!-- List Kartu Riwayat (Bisa di-scroll) -->
            <div class="space-y-3.5 overflow-y-auto pr-1.5 flex-1 custom-scrollbar">
                @forelse($riwayatPengecekan as $item)
                    @php
                        $alat = $item->formAlat->alat ?? null;
                        $template = $item->formAlat->templateForm ?? null;
                        $isBagus = $item->status === 'bagus';
                    @endphp

                    <div class="bg-white rounded-[18px] border border-[#19A7A0]/70 p-3.5 shadow-[0_3px_10px_rgba(25,167,160,0.08)]">
                        <!-- Baris Atas: Badge ID Alat & Badge Status -->
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3.5 py-1 rounded-full bg-[#164278] text-white text-xs font-extrabold tracking-wide uppercase">
                                {{ $alat->id ?? '-' }}
                            </span>

                            @if($isBagus)
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-[#D1FAE5] border border-[#34D399] text-[#059669] text-[10px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-amber-50 border border-amber-300 text-amber-700 text-[10px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Perlu Perbaikan
                                </span>
                            @endif
                        </div>

                        <!-- Lokasi / Nama Form -->
                        <p class="text-[11px] text-[#9CA3AF] mt-2 font-medium">
                            {{ $alat->lokasi ?? ($template->nama ?? '-') }}
                            @if($template && str_contains(strtoupper($template->nama), 'X-RAY'))
                                &bull; {{ $template->nama }}
                            @endif
                        </p>

                        <hr class="border-slate-100 my-2.5">

                        <!-- Baris Bawah: Tanggal | Pemeriksa & Tombol Lihat > -->
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[10px] text-[#9CA3AF] truncate">
                                {{ $item->dicek_pada ? $item->dicek_pada->format('d-m-Y') : '-' }}
                                <span class="mx-1">|</span>
                                Di Periksa Oleh : {{ $item->pengguna->nama ?? Auth::user()->nama }}
                            </p>

                            <button type="button"
                                onclick="bukaDetailRiwayat(this)"
                                data-alat="{{ $alat->id ?? '-' }}"
                                data-form="{{ $template->nama ?? '-' }}"
                                data-lokasi="{{ $alat->lokasi ?? '-' }}"
                                data-waktu="{{ $item->dicek_pada ? $item->dicek_pada->format('d M Y, H:i') . ' WIB' : '-' }}"
                                data-status="{{ $isBagus ? 'Selesai (Bagus)' : 'Kurang Bagus / Perlu Perbaikan' }}"
                                data-catatan="{{ $item->catatan ?: 'Tidak ada catatan tambahan.' }}"
                                class="shrink-0 inline-flex items-center gap-1 px-3.5 py-1 rounded-full border border-[#164278] text-[#164278] hover:bg-[#164278] hover:text-white text-[11px] font-bold transition">
                                <span>Lihat</span>
                                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="h-44 flex flex-col items-center justify-center text-center px-4">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-2.5">
                            <i class="fa-solid fa-clipboard-list text-lg"></i>
                        </div>
                        <p class="text-xs font-semibold text-slate-500">
                            {{ $filter === 'semua' ? 'Belum ada riwayat pengecekan' : 'Belum ada pengecekan hari ini' }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            {{ $filter === 'semua' ? 'Tekan tombol QR di bawah untuk mulai memindai alat.' : 'Tap tab "Semua Riwayat" untuk melihat pengecekan sebelumnya, atau scan QR baru.' }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- BOTTOM BAR NAVY + TOMBOL SCAN QR BULAT DI TENGAH          -->
    <!-- ========================================================= -->
    <div class="fixed bottom-0 inset-x-0 z-30 flex justify-center pointer-events-none">
        <div class="w-full max-w-md relative h-16 pointer-events-auto">
            <!-- Bentuk Bar Bawah dengan Lekukan Tengah -->
            <svg class="w-full h-full drop-shadow-[0_-4px_12px_rgba(18,52,90,0.12)]" viewBox="0 0 390 64" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 16C0 7.16344 7.16344 0 16 0H145C153 0 156 6 159 13C165 27 178 36 195 36C212 36 225 27 231 13C234 6 237 0 245 0H374C382.837 0 390 7.16344 390 16V64H0V16Z" fill="#164278"/>
            </svg>

            <!-- Tombol Scan QR Bulat Mengambang -->
            <a href="{{ route('petugas.scan') }}" title="Scan QR Alat"
               class="absolute -top-6 left-1/2 -translate-x-1/2 w-16 h-16 rounded-full bg-gradient-to-b from-[#19A7A0] to-[#1D4E89] p-1 shadow-[0_8px_20px_rgba(25,167,160,0.45)] hover:scale-105 active:scale-95 transition flex items-center justify-center">
                <div class="w-full h-full rounded-full border-2 border-white/40 flex items-center justify-center text-white">
                    <i class="fa-solid fa-qrcode text-2xl"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- MODAL DETAIL RIWAYAT (SAAT KLIK "LIHAT >")                 -->
    <!-- ========================================================= -->
    <div id="modalDetail" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-xs p-5">
        <div class="w-full max-w-sm bg-white rounded-3xl p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-3">
                <span id="detailAlat" class="px-3.5 py-1 rounded-full bg-[#164278] text-white text-xs font-extrabold"></span>
                <button type="button" onclick="tutupDetailRiwayat()" class="text-slate-400 hover:text-slate-600 text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-2 text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px]">Form Pemeriksaan</span>
                    <span id="detailForm" class="font-bold text-[#1F2937]"></span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Lokasi</span>
                        <span id="detailLokasi" class="font-semibold text-[#1F2937]"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Waktu Cek</span>
                        <span id="detailWaktu" class="font-semibold text-[#1F2937]"></span>
                    </div>
                </div>
                <div class="pt-1">
                    <span class="text-slate-400 block text-[10px]">Status</span>
                    <span id="detailStatus" class="font-bold text-[#19A7A0]"></span>
                </div>
                <div class="pt-1">
                    <span class="text-slate-400 block text-[10px] mb-1">Catatan</span>
                    <div id="detailCatatan" class="p-3 rounded-2xl bg-[#F3F6FA] text-[#1F2937] whitespace-pre-line text-[11px] leading-relaxed"></div>
                </div>
            </div>

            <button type="button" onclick="tutupDetailRiwayat()"
                class="w-full mt-5 py-2.5 rounded-full bg-[#164278] hover:bg-[#12345A] text-white text-xs font-bold transition">
                Tutup
            </button>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #E5E7EB;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #9CA3AF;
            border-radius: 9999px;
        }
    </style>

    <script>
        function bukaDetailRiwayat(btn) {
            document.getElementById('detailAlat').textContent = btn.dataset.alat;
            document.getElementById('detailForm').textContent = btn.dataset.form;
            document.getElementById('detailLokasi').textContent = btn.dataset.lokasi;
            document.getElementById('detailWaktu').textContent = btn.dataset.waktu;
            document.getElementById('detailStatus').textContent = btn.dataset.status;
            document.getElementById('detailCatatan').textContent = btn.dataset.catatan;

            const modal = document.getElementById('modalDetail');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupDetailRiwayat() {
            const modal = document.getElementById('modalDetail');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>