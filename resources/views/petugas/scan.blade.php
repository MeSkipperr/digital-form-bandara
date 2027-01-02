<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindai QR - Digital Form Bandara</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <style>
        #reader {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
        }
        #reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 24px;
        }
        /* Animasi garis laser scanner */
        @keyframes scanLine {
            0%, 100% { top: 14%; opacity: 0.45; }
            50% { top: 82%; opacity: 1; }
        }
        .animate-scan-line {
            animation: scanLine 2.4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-[#F3F6FA] min-h-screen flex flex-col justify-between font-['Inter'] text-[#1F2937] relative overflow-x-hidden">

    <!-- ORNAMEN GARIS SVG LENGKUNG (LATAR BELAKANG) -->
    <div class="fixed top-0 right-0 pointer-events-none z-0">
        <svg width="306" height="99" viewBox="0 0 306 99" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.480469 -40.2725C90.7369 80.5451 226.122 13.4242 338.942 -13.4241" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path d="M23.0444 -40.2725C107.66 93.9692 237.403 33.5605 338.942 13.4242" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.18"/>
            <path d="M45.6089 -40.2725C124.583 107.393 248.686 53.6967 338.942 40.2726" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.22"/>
            <path d="M68.1729 -40.2725C141.506 120.818 259.968 73.833 338.942 67.1209" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.18"/>
        </svg>
    </div>

    <div class="fixed left-0 top-1/3 pointer-events-none z-0">
        <svg width="44" height="505" viewBox="0 0 44 505" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M-33.8462 0.460938C78.9743 94.4301 56.4102 309.217 -33.8462 403.186" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.2"/>
            <path d="M-33.8462 27.3093C67.6923 114.566 45.1282 329.353 -33.8462 423.322" stroke-width="1.2" stroke="#1D4E89" stroke-opacity="0.15"/>
            <path d="M-33.8462 54.1576C56.4102 134.703 33.8461 349.489 -33.8462 443.459" stroke-width="1.2" stroke="#19A7A0" stroke-opacity="0.2"/>
        </svg>
    </div>

    <!-- HEADER PROFIL & TOMBOL KEMBALI -->
    <header class="relative z-10 w-full max-w-md md:max-w-2xl mx-auto px-5 pt-6 pb-4">
        <!-- Kartu Profil -->
        <div class="anim-fade-up bg-white/95 backdrop-blur-xs rounded-[22px] px-4 py-3.5 shadow-[0_6px_24px_rgba(18,52,90,0.07)] border border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="relative w-12 h-12 rounded-full p-[2.5px] bg-gradient-to-b from-[#19A7A0] to-[#12345A] shrink-0">
                    <div class="w-full h-full rounded-full bg-white flex flex-col items-center justify-end overflow-hidden pt-1">
                        <div class="w-4 h-4 rounded-full bg-gradient-to-b from-[#19A7A0] to-[#1D4E89] mb-0.5"></div>
                        <div class="w-8 h-3.5 rounded-t-full bg-gradient-to-b from-[#1D4E89] to-[#12345A]"></div>
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-[#22C55E] ring-2 ring-white"></span>
                </div>

                <div>
                    <p class="text-xs font-extrabold text-[#9CA3AF] leading-tight">Selamat Datang</p>
                    <h1 class="text-sm md:text-base font-semibold text-[#6B7280] mt-0.5 leading-tight">
                        {{ auth()->user()->nama }}
                    </h1>
                </div>
            </div>

            <form id="formRedirectScan" action="{{ route('petugas.scan.proses') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="kode_alat" id="hiddenKodeAlat">
            </form>

            <form action="{{ route('logout') }}" method="POST" class="form-loading" data-loading-text="Keluar dari sesi...">
                @csrf
                <button type="submit" title="Keluar"
                    class="w-9 h-9 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-500 flex items-center justify-center transition active:scale-90">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>

        <!-- Alert Notifikasi -->
        @if (session('success'))
            <div class="anim-alert mt-3 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium flex items-center justify-between gap-3 shadow-2xs shrink-0">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="tutupAlert(this.closest('.anim-alert'))" class="text-emerald-400 hover:text-emerald-700 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div data-persist class="anim-alert mt-3 p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium flex items-center justify-between gap-3 shadow-2xs shrink-0">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-sm"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="tutupAlert(this.closest('.anim-alert'))" class="text-amber-400 hover:text-amber-700 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <!-- Bar Navigasi Kembali ke Riwayat -->
        <div class="anim-fade-up mt-3.5 flex items-center justify-between" style="animation-delay: 70ms;">
            <a href="{{ route('petugas.beranda') }}"
               class="link-loading inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-[#164278] text-[#164278] hover:text-white border border-slate-200/80 text-xs font-bold shadow-2xs transition active:scale-95"
               data-loading-text="Memuat beranda...">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                <span>Kembali ke Riwayat</span>
            </a>

            <span class="text-[11px] font-semibold text-slate-400 hidden sm:inline-flex items-center gap-1.5">
                <i class="fa-solid fa-qrcode text-[#19A7A0]"></i> Mode Pemindaian Alat
            </span>
        </div>

    </header>

    <!-- AREA UTAMA KAMERA SCANNER -->
    <main class="anim-fade-up relative z-10 flex-1 flex flex-col w-full md:max-w-2xl md:mx-auto md:pb-8" style="animation-delay: 130ms;">
        <div class="flex-1 bg-gradient-to-b from-[#1D4E89] to-[#12345A] rounded-t-[32px] md:rounded-[32px] px-6 pt-8 pb-9 flex flex-col items-center justify-center shadow-[0_-8px_30px_rgba(18,52,90,0.15)] md:shadow-xl">
            
            <!-- Judul Panduan -->
            <div class="text-center mb-5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-[#5EEAD4] text-[11px] font-semibold tracking-wide mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#5EEAD4] animate-pulse"></span>
                    <span id="labelKamera">Kamera Aktif</span>
                </span>
                <h2 class="text-white text-base md:text-lg font-extrabold tracking-wide">
                    Pindai Kode QR Fasilitas
                </h2>
                <p id="petunjukScan" class="text-xs text-blue-200/85 mt-1 max-w-xs mx-auto">
                    Posisikan kode QR yang tertempel pada alat tepat di dalam kotak bidik kamera
                </p>
            </div>

            <!-- Kotak Kamera -->
            <div class="relative w-64 h-64 sm:w-72 sm:h-72 bg-[#0D2542] rounded-[28px] p-1.5 border-2 border-[#19A7A0]/80 shadow-[0_12px_32px_rgba(0,0,0,0.3)] overflow-hidden flex items-center justify-center">
                <div id="reader"></div>

                <!-- 4 Siku Sudut Bidik -->
                <div class="pointer-events-none absolute inset-5">
                    <span class="absolute top-0 left-0 w-7 h-7 border-t-[3.5px] border-l-[3.5px] border-[#5EEAD4] rounded-tl-xl"></span>
                    <span class="absolute top-0 right-0 w-7 h-7 border-t-[3.5px] border-r-[3.5px] border-[#5EEAD4] rounded-tr-xl"></span>
                    <span class="absolute bottom-0 left-0 w-7 h-7 border-b-[3.5px] border-l-[3.5px] border-[#5EEAD4] rounded-bl-xl"></span>
                    <span class="absolute bottom-0 right-0 w-7 h-7 border-b-[3.5px] border-r-[3.5px] border-[#5EEAD4] rounded-br-xl"></span>
                    
                    <!-- Garis Laser Scan -->
                    <div id="garisLaser" class="absolute left-2 right-2 h-0.5 bg-gradient-to-r from-transparent via-[#5EEAD4] to-transparent shadow-[0_0_8px_#5EEAD4] animate-scan-line"></div>
                </div>
                
                <!-- Pesan Status Kamera -->
                <div id="statusKamera" class="absolute inset-0 bg-[#0D2542]/85 flex flex-col items-center justify-center text-xs text-blue-100 text-center px-5 transition-opacity duration-300">
                    <i id="ikonStatus" class="fa-solid fa-camera mb-2 text-xl text-[#5EEAD4] animate-pulse"></i>
                    <span id="teksStatus">Menyalakan kamera...</span>
                    <button type="button" id="tombolFotoQr"
                        class="hidden mt-4 px-5 py-2.5 rounded-full bg-[#19A7A0] hover:bg-[#148C86] text-white text-xs font-bold transition active:scale-95 disabled:opacity-60">
                        <i class="fa-solid fa-camera mr-1.5"></i> Ambil Foto QR
                    </button>
                    <!-- capture membuka aplikasi kamera HP, yang tetap bisa dipakai tanpa HTTPS -->
                    <input type="file" id="inputFotoQr" accept="image/*" capture="environment" class="hidden">
                </div>
            </div>

        </div>
    </main>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        const statusKamera = document.getElementById('statusKamera');
        const garisLaser = document.getElementById('garisLaser');
        const teksStatus = document.getElementById('teksStatus');
        const tombolFotoQr = document.getElementById('tombolFotoQr');
        const inputFotoQr = document.getElementById('inputFotoQr');
        let sedangMemproses = false;

        function ekstrakIdAlat(rawText) {
            let teks = rawText.trim();
            if (teks.includes('/')) {
                teks = teks.replace(/\/+$/, '').split('/').pop();
            }
            return teks;
        }

        function kirimKodeKeServer(idAlat) {
            document.getElementById('hiddenKodeAlat').value = idAlat;
            document.getElementById('formRedirectScan').submit();
        }

        function onScanSuccess(decodedText) {
            if (navigator.vibrate) navigator.vibrate(80);
            if (sedangMemproses) return;
            sedangMemproses = true;

            const idAlat = ekstrakIdAlat(decodedText);

            if (typeof window.tampilkanLoading === 'function') {
                window.tampilkanLoading('Memverifikasi alat ' + idAlat + '...');
            } else {
                statusKamera.style.display = 'flex';
                statusKamera.classList.remove('opacity-0');
                statusKamera.innerHTML = '<i class="fa-solid fa-spinner fa-spin mb-2 text-2xl text-[#5EEAD4]"></i><span class="font-semibold">Memverifikasi ' + idAlat + '...</span>';
            }

            // stop() melempar error jika kamera langsung tidak berjalan (mode foto)
            if (!html5QrCode.isScanning) {
                kirimKodeKeServer(idAlat);
                return;
            }

            html5QrCode.stop().then(() => {
                kirimKodeKeServer(idAlat);
            }).catch(() => {
                kirimKodeKeServer(idAlat);
            });
        }

        // Dipakai saat kamera langsung tidak tersedia, misalnya halaman dibuka lewat HTTP
        function aktifkanModeFoto(pesan) {
            garisLaser.style.display = 'none';
            document.getElementById('labelKamera').textContent = 'Mode Foto';
            document.getElementById('petunjukScan').textContent = 'Ambil foto kode QR yang tertempel pada alat, pastikan seluruh kode terlihat jelas';
            document.getElementById('ikonStatus').classList.remove('animate-pulse');
            teksStatus.textContent = pesan;
            tombolFotoQr.classList.remove('hidden');
        }

        async function perkecilFoto(foto, sisiMaks) {
            const gambar = await createImageBitmap(foto);
            const skala = Math.min(1, sisiMaks / Math.max(gambar.width, gambar.height));
            const kanvas = document.createElement('canvas');
            kanvas.width = Math.round(gambar.width * skala);
            kanvas.height = Math.round(gambar.height * skala);
            kanvas.getContext('2d').drawImage(gambar, 0, 0, kanvas.width, kanvas.height);
            gambar.close();

            const blob = await new Promise((resolve) => kanvas.toBlob(resolve, 'image/jpeg', 0.92));

            return new File([blob], 'qr.jpg', { type: blob.type });
        }

        // QR sering tidak terbaca pada foto resolusi besar, jadi dicoba dalam beberapa ukuran
        async function bacaQrDariFoto(foto) {
            for (const sisiMaks of [1000, 600, 1600]) {
                try {
                    return await html5QrCode.scanFile(await perkecilFoto(foto, sisiMaks), false);
                } catch {
                    // lanjut ke ukuran berikutnya
                }
            }

            return html5QrCode.scanFile(foto, false);
        }

        tombolFotoQr.addEventListener('click', () => inputFotoQr.click());

        inputFotoQr.addEventListener('change', async () => {
            const foto = inputFotoQr.files[0];
            if (!foto) return;

            tombolFotoQr.disabled = true;
            teksStatus.textContent = 'Membaca kode QR...';

            try {
                onScanSuccess(await bacaQrDariFoto(foto));
            } catch {
                teksStatus.textContent = 'Kode QR tidak terbaca. Foto ulang lebih dekat dan pastikan tidak buram.';
            } finally {
                tombolFotoQr.disabled = false;
                // Kosongkan agar foto yang sama bisa dipilih lagi
                inputFotoQr.value = '';
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            // Browser hanya mengizinkan kamera langsung di HTTPS atau localhost
            if (!window.isSecureContext) {
                aktifkanModeFoto('Kamera langsung tidak tersedia di HTTP. Gunakan foto kode QR.');
                return;
            }

            html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 15,
                    qrbox: { width: 200, height: 200 }
                },
                onScanSuccess,
                () => {}
            ).then(() => {
                statusKamera.classList.add('opacity-0');
                setTimeout(() => {
                    statusKamera.style.display = 'none';
                }, 300);
            }).catch(() => {
                aktifkanModeFoto('Kamera tidak aktif. Izinkan kamera pada browser, atau gunakan foto kode QR.');
            });
        });

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                sedangMemproses = false;
            }
        });
    </script>

    @include('partials.ui-animations')
</body>
</html>