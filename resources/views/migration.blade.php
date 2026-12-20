<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Migrasi Sistem - SIMPEG</title>
    
    <!-- Favicon Logo -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/logo.svg') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind Custom Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    },
                    animation: {
                        'bounce-slow': 'bounce 3s infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-4 text-white relative overflow-hidden bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-950 shadow-2xl">
    
    <!-- Hope UI Background Wave Gradient Overlay from SIMPEG Landing -->
    <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-40" xmlns="http://www.w3.org/2000/svg"
        preserveAspectRatio="none" viewBox="0 0 1000 600">
        <path d="M 200,600 C 360,320 520,60 750,0 L 1000,0 L 1000,600 Z" fill="url(#landingWaveGrad1)"></path>
        <path d="M 450,600 C 600,300 780,140 1000,30 L 1000,600 Z" fill="url(#landingWaveGrad2)"></path>
        <defs>
            <linearGradient id="landingWaveGrad1" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#1d4ed8" stop-opacity="0.55" />
                <stop offset="100%" stop-color="#1e3a8a" stop-opacity="0.35" />
            </linearGradient>
            <linearGradient id="landingWaveGrad2" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#030712" stop-opacity="0.85" />
                <stop offset="100%" stop-color="#0f172a" stop-opacity="0.5" />
            </linearGradient>
        </defs>
    </svg>

    <!-- Top Left Logo SIMPEG -->
    <div class="absolute top-0 left-0 w-full py-5 px-6 md:px-12 z-50">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo/logo.svg') }}" alt="SIMPEG-SP Logo"
                class="w-10 h-10 object-contain drop-shadow-md">
            <div>
                <h1 class="font-extrabold text-lg leading-tight text-white tracking-tight">GTK</h1>
                <p class="text-[10px] uppercase tracking-wider text-blue-200/80 font-semibold">Dinas Pendidikan</p>
            </div>
        </div>
    </div>

    <!-- Main Content Panel -->
    <div class="glass-panel rounded-3xl max-w-2xl w-full p-8 md:p-12 text-center relative z-10">
        
        <!-- Icon/Illustration -->
        <div class="mb-8 flex justify-center">
            <div class="relative">
                <div class="absolute inset-0 bg-blue-500 blur-xl opacity-20 rounded-full animate-pulse-slow"></div>
                <div class="w-24 h-24 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300 border border-blue-400/20">
                    <i class="fa-solid fa-rocket text-4xl text-white"></i>
                </div>
            </div>
        </div>

        <!-- Content -->
        <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">
            Sistem Telah Pindah
        </h1>
        
        <p class="text-lg md:text-xl text-blue-100/90 mb-8 leading-relaxed max-w-lg mx-auto">
            Layanan <span class="font-bold text-white">GTK Jember</span> kini telah bermigrasi ke domain baru untuk peningkatan performa dan keandalan sistem kami.
        </p>

        <div class="bg-blue-900/40 rounded-2xl p-6 mb-10 border border-blue-400/20 backdrop-blur-md shadow-inner">
            <p class="text-sm text-blue-200/80 mb-2 uppercase tracking-wider font-semibold">Alamat Baru Kami</p>
            <div class="flex items-center justify-center gap-3">
                <i class="fa-solid fa-link text-blue-400"></i>
                <a href="https://datagtk.jemberkab.go.id" class="text-xl md:text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-blue-400 hover:from-white hover:to-blue-200 transition-colors">
                    datagtk.jemberkab.go.id
                </a>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="https://datagtk.jemberkab.go.id" 
               class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-blue-600 border border-blue-500/50 rounded-xl hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 focus:ring-offset-blue-900 shadow-lg hover:shadow-blue-500/50 w-full sm:w-auto">
                <span>Menuju Halaman Baru</span>
                <i class="fa-solid fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform text-sm"></i>
            </a>
        </div>
        
        <div class="mt-8 text-xs font-semibold text-blue-200/60 tracking-wide uppercase">
            <p>Otomatis dialihkan dalam <span id="countdown" class="font-bold text-white">15</span> detik...</p>
        </div>
    </div>

    <!-- Auto redirect script -->
    <script>
        let timeLeft = 15;
        const countdownEl = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            timeLeft--;
            countdownEl.textContent = timeLeft;
            
            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = 'https://datagtk.jemberkab.go.id';
            }
        }, 1000);
    </script>
</body>
</html>
