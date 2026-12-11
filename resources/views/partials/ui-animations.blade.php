{{-- ========================================================= --}}
{{-- AVIATION & AIRPORT THEME ANIMATIONS + PLANE LOADER        --}}
{{-- ========================================================= --}}
<style>
    /* 1. Animasi Masuk ala Take-Off & Radar Sweep */
    @keyframes takeOffFadeUp {
        0% {
            opacity: 0;
            transform: translateY(16px) scale(0.985);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes modalAirlockIn {
        0% {
            opacity: 0;
            transform: scale(0.92) translateY(12px);
        }
        100% {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes alertBannerSlide {
        0% {
            opacity: 0;
            transform: translateY(-14px) scale(0.97);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* 2. Animasi Pesawat Terbang di Loading Overlay */
    @keyframes planeCruise {
        0% {
            transform: translateX(-85px) translateY(6px) rotate(-6deg);
            opacity: 0;
        }
        20% {
            opacity: 1;
        }
        50% {
            transform: translateX(0px) translateY(-3px) rotate(0deg);
        }
        80% {
            opacity: 1;
        }
        100% {
            transform: translateX(85px) translateY(-10px) rotate(8deg);
            opacity: 0;
        }
    }

    @keyframes cloudDrift {
        0% { transform: translateX(45px); opacity: 0; }
        30% { opacity: 0.7; }
        70% { opacity: 0.7; }
        100% { transform: translateX(-45px); opacity: 0; }
    }

    @keyframes runwayDash {
        0% { background-position: 0 0; }
        100% { background-position: 28px 0; }
    }

    @keyframes radarPing {
        0% { transform: scale(0.85); opacity: 0.75; }
        100% { transform: scale(1.9); opacity: 0; }
    }

    html {
    scroll-behavior: smooth;
    }

    button, a {
        -webkit-tap-highlight-color: transparent;
    }

    .anim-fade-up {
        animation: takeOffFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .anim-modal-box {
        animation: modalAirlockIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .anim-alert {
        animation: alertBannerSlide 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: opacity 0.4s ease, transform 0.4s ease, max-height 0.4s ease, margin 0.4s ease, padding 0.4s ease;
    }

    .anim-alert.is-hiding {
        opacity: 0;
        transform: translateY(-10px);
        max-height: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        overflow: hidden;
    }

    /* 3. Kartu dengan Efek Take-Off Lift & Kilau Radar */
    .card-smooth {
        position: relative;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.28s ease;
    }

    .card-smooth::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 30%, rgba(25, 167, 160, 0.08) 50%, transparent 70%);
        transform: translateX(-100%);
        transition: transform 0.65s ease;
        pointer-events: none;
    }

    .card-smooth:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px -6px rgba(18, 52, 90, 0.14);
        border-color: rgba(25, 167, 160, 0.9);
    }

    .card-smooth:hover::after {
        transform: translateX(100%);
    }

    /* Elemen Visual Pesawat & Runway */
    .plane-fly {
        animation: planeCruise 2.1s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .cloud-move-1 {
        animation: cloudDrift 2.6s linear infinite;
    }

    .cloud-move-2 {
        animation: cloudDrift 3.2s linear infinite 1.1s;
    }

    .runway-track {
        background-image: repeating-linear-gradient(
            90deg,
            #19A7A0 0px,
            #19A7A0 14px,
            transparent 14px,
            transparent 28px
        );
        animation: runwayDash 0.8s linear infinite;
    }

    .radar-ring {
        animation: radarPing 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    /* #3. Highlight Pulse untuk Kartu Riwayat yang Baru Saja Disimpan */
    @keyframes newCardGlow {
        0% {
            box-shadow: 0 0 0 0 rgba(25, 167, 160, 0.55);
            border-color: #19A7A0;
            background-color: #F0FDFB;
        }
        60% {
            box-shadow: 0 0 0 10px rgba(25, 167, 160, 0);
            border-color: #19A7A0;
            background-color: #F8FFFE;
        }
        100% {
            box-shadow: 0 3px 10px rgba(25, 167, 160, 0.08);
            background-color: #FFFFFF;
        }
    }

    .anim-new-card {
        animation: fadeUpSmooth 0.45s cubic-bezier(0.22, 1, 0.36, 1) both,
                   newCardGlow 2.4s ease-out 0.3s 1 both;
    }

    /* #4. Smart Skeleton Shimmer saat Pindah Tab / Halaman */
    @keyframes shimmerSweep {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .skeleton-shimmer {
        background: linear-gradient(90deg, #E2E8F0 25%, #F1F5F9 50%, #E2E8F0 75%);
        background-size: 200% 100%;
        animation: shimmerSweep 1.3s infinite linear;
    }
</style>

{{-- Global Aviation Loading Overlay --}}
<div id="globalLoader"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-[#0F294A]/45 backdrop-blur-[3px] transition-opacity duration-200 opacity-0 px-5">
    <div class="bg-white/95 w-full max-w-[260px] px-6 py-5 rounded-[28px] shadow-[0_20px_50px_rgba(15,41,74,0.3)] border border-[#19A7A0]/30 flex flex-col items-center text-center anim-modal-box">
        
        {{-- Langit & Lintasan Pesawat --}}
        <div class="relative w-full h-16 rounded-2xl bg-gradient-to-b from-[#E6F4F8] to-[#F3F6FA] border border-slate-200/70 overflow-hidden flex items-center justify-center mb-3.5">
            {{-- Awan Bergerak --}}
            <i class="fa-solid fa-cloud text-white text-lg absolute top-2.5 cloud-move-1 drop-shadow-2xs"></i>
            <i class="fa-solid fa-cloud text-white/80 text-sm absolute bottom-3.5 cloud-move-2"></i>

            {{-- Ikon Pesawat Melintas --}}
            <div class="plane-fly relative z-10 flex items-center text-[#12345A]">
                <span class="w-6 h-[2px] bg-gradient-to-r from-transparent to-[#19A7A0] mr-1 rounded-full"></span>
                <i class="fa-solid fa-plane text-2xl text-[#164278] drop-shadow-xs"></i>
            </div>

            {{-- Garis Runway di Bawah --}}
            <div class="runway-track absolute bottom-0 inset-x-0 h-[3px] opacity-80"></div>
        </div>

        {{-- Teks Status Dinamis --}}
        <div class="inline-flex items-center justify-center gap-2">
            <span class="relative flex h-2 w-2 shrink-0">
                <span class="radar-ring absolute inline-flex h-full w-full rounded-full bg-[#19A7A0]"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#19A7A0]"></span>
            </span>
            <p id="globalLoaderText" class="text-xs font-bold text-[#12345A] leading-snug">
                Memproses data...
            </p>
        </div>
    </div>
</div>

<script>
    window.tampilkanLoading = function (pesan = 'Memproses data...') {
        const loader = document.getElementById('globalLoader');
        const text = document.getElementById('globalLoaderText');
        if (!loader) return;
        if (text) text.textContent = pesan;
        loader.classList.remove('hidden');
        loader.classList.add('flex');
        requestAnimationFrame(() => loader.classList.remove('opacity-0'));
    };

    window.sembunyikanLoading = function () {
        const loader = document.getElementById('globalLoader');
        if (!loader) return;
        loader.classList.add('opacity-0');
        setTimeout(() => {
            loader.classList.add('hidden');
            loader.classList.remove('flex');
        }, 200);
    };

    window.tutupAlert = function (el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.style.maxHeight = el.offsetHeight + 'px';
        requestAnimationFrame(() => el.classList.add('is-hiding'));
        setTimeout(() => el.remove(), 420);
    };

    document.addEventListener('DOMContentLoaded', () => {
        // Auto-dismiss alert setelah 5 detik (kecuali alert warning dengan data-persist)
        document.querySelectorAll('.anim-alert:not([data-persist])').forEach((alertEl) => {
            setTimeout(() => window.tutupAlert(alertEl), 5000);
        });

        // Tampilkan pesawat loading saat submit form
        document.querySelectorAll('form.form-loading').forEach((form) => {
            form.addEventListener('submit', function () {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('opacity-70', 'cursor-not-allowed');
                }
                const msg = this.dataset.loadingText || 'Menyimpan data...';
                window.tampilkanLoading(msg);
            });
        });

        // Tampilkan pesawat loading saat klik navigasi/filter/pagination
        document.querySelectorAll('a.link-loading').forEach((link) => {
            link.addEventListener('click', function () {
                const msg = this.dataset.loadingText || 'Memuat data...';
                window.tampilkanLoading(msg);
            });
        });
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) window.sembunyikanLoading();
    });
</script>