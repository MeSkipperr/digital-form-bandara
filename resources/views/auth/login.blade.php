<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Petugas - Digital Form Bandara</title>
    
    <!-- Load Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F3F6FA] md:bg-[#F7FAFE] min-h-screen md:h-screen flex flex-col md:flex-row justify-between relative overflow-x-hidden md:overflow-hidden font-sans text-[#1F2937]">

    <!-- KOLOM KIRI: Tampilan Mobile Utuh + Panel Form Desktop -->
    <div class="w-full md:w-[47%] min-h-screen md:h-full flex flex-col justify-between md:justify-center relative bg-[#F3F6FA] md:bg-[#F7FAFE]">
        
        <!-- Dekorasi Gelombang Vertikal Sisi Kiri (Khusus Desktop) -->
        <svg class="hidden md:block absolute inset-y-0 left-0 h-full w-full pointer-events-none z-0" viewBox="0 0 500 900" preserveAspectRatio="none">
            <path d="M0,0 L185,0 C145,160 65,280 72,410 C78,530 120,610 112,730 C105,820 75,865 65,900 L0,900 Z" fill="#DFECFA" />
        </svg>

        <!-- Header Banner Bandara (Khusus Mobile) -->
        <div class="relative h-64 w-full bg-[#12345A] md:hidden">
            <img 
                src="{{ asset('images/gambar-login-mobile.png') }}"
                alt="Background Login Bandara"
                class="w-full h-full object-cover opacity-65"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#12345A]/50 via-transparent to-[#12345A]/90"></div>
        </div>

        <!-- Area Form Login -->
        <div class="relative z-10 -mt-24 md:mt-0 px-6 flex-1 md:flex-none flex flex-col md:justify-center w-full md:max-w-[440px] md:mx-auto">
            <!-- Card Form Login (Aktif di Mobile & Desktop) -->
            <div class="bg-white rounded-3xl shadow-lg md:shadow-[0_12px_35px_rgba(18,52,90,0.08)] p-7 md:p-10 border border-slate-100">
                <div class="text-center mb-6 md:mb-8">
                    <h1 class="text-3xl md:text-4xl font-extrabold md:font-bold tracking-wide text-[#12345A] md:text-[#16447D] mt-1">
                        MASUK
                    </h1>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 text-xs text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4 md:space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs md:text-sm font-semibold md:font-medium text-[#12345A] md:text-[#64748B] mb-1.5">
                            Nama Pengguna
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-user text-sm md:text-base"></i>
                            </span>
                            <input type="text" name="id" value="{{ old('id') }}" required
                                placeholder="Masukkan Nama Pengguna"
                                class="w-full pl-10 md:pl-11 pr-4 py-3 text-xs md:text-sm rounded-xl md:rounded-lg bg-white border border-slate-200 md:border-slate-300 text-[#1F2937] placeholder-slate-400 focus:outline-none focus:border-[#19A7A0] md:focus:border-[#1D4E89] transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-semibold md:font-medium text-[#12345A] md:text-[#64748B] mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 md:pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-key text-sm md:text-base"></i>
                            </span>
                            <input type="password" name="password" required
                                placeholder="••••••••••••"
                                class="w-full pl-11 pr-4 py-3 text-sm rounded-xl md:rounded-lg bg-[#F3F6FA] md:bg-white border border-slate-200 md:border-slate-300 focus:bg-white focus:outline-none focus:border-[#19A7A0] md:focus:border-[#1D4E89] transition">
                        </div>
                    </div>

                    <div class="pt-2 md:pt-3">
                        <button type="submit" 
                            class="w-full md:w-[80%] md:mx-auto md:block py-3.5 md:py-3 rounded-xl md:rounded-lg bg-[#1D4E89] hover:bg-[#12345A] active:scale-[0.99] text-white font-bold md:font-semibold text-sm md:text-base tracking-wide uppercase md:normal-case shadow-md md:shadow-sm transition">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>

            <!-- Dekorasi Gelombang Bawah (Khusus Mobile) -->
            <div class="md:hidden absolute bottom-0 left-0 right-0 z-20 pointer-events-none leading-none">
                <svg class="w-full h-36 block" viewBox="0 0 390 150" preserveAspectRatio="none">
                    <path d="M90 128 C 190 130, 260 65, 390 25 L 390 150 L 90 150 Z" fill="#19A7A0"/>
                    <path d="M90 135 C 195 135, 270 75, 390 42 L 390 150 L 90 150 Z" fill="#38B2AC" opacity="0.5"/>
                    <path d="M120 145 C 210 142, 290 85, 390 65 L 390 150 L 120 150 Z" fill="#1D4E89"/>
                    <path d="M0 45 C 65 55, 95 95, 115 150 L 0 150 Z" fill="#1D4E89"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: Gambar Bandara Full Height (Khusus Desktop) -->
    <div class="hidden md:block md:w-[53%] h-full relative">
        <img 
            src="{{ asset('images/gambar-login-desktop.png') }}"
            alt="Background Login Bandara"
            class="w-full h-full object-cover"
        >
    </div>

</body>
</html>