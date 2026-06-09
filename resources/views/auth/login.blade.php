<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SANAR+ | Acceso Avanzado</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Animación de ECG de alta complejidad */
        @keyframes ecg-flow {
            0% { stroke-dashoffset: 600; opacity: 0; }
            10% { opacity: 1; }
            80% { opacity: 1; }
            100% { stroke-dashoffset: 0; opacity: 0; }
        }
        @keyframes glitch {
            0% { transform: skewX(0deg); }
            5% { transform: skewX(5deg); }
            10% { transform: skewX(0deg); }
        }
        .ecg-line {
            stroke-dasharray: 200;
            stroke-dashoffset: 200;
            animation: ecg-flow 2.5s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        .glitch-container { animation: glitch 4s infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6" style="background: radial-gradient(circle at top right, #1a4a42, #0b221e);">

    <div class="w-full max-w-5xl bg-white/5 backdrop-blur-xl border border-white/10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.5)] overflow-hidden grid grid-cols-1 md:grid-cols-2 min-h-[600px]">
        
        <!-- Panel Izquierdo: Monitor Hospitalario -->
        <div class="hidden md:flex flex-col justify-between p-12 bg-[#0b221e] relative overflow-hidden glitch-container">
            <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(#4cbca3 1px, transparent 1px), linear-gradient(90deg, #4cbca3 1px, transparent 1px); background-size: 40px 40px;"></div>
            
            <div class="z-10">
                <h2 class="text-white text-4xl font-extrabold tracking-tight">SANAR<span class="text-[#4cbca3]">+</span></h2>
                <div class="flex items-center gap-2 mt-2">
                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    <p class="text-[#4cbca3] text-[10px] font-bold uppercase tracking-[0.2em]">Live Status: Active</p>
                </div>
            </div>

            <!-- Animación de ECG Compleja -->
            <div class="z-10 py-10">
                <svg width="350" height="120" viewBox="0 0 400 120" fill="none">
                    <defs>
                        <linearGradient id="line-grad" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0%" stop-color="#4cbca3" stop-opacity="0"/>
                            <stop offset="50%" stop-color="#4cbca3"/>
                            <stop offset="100%" stop-color="#4cbca3" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path class="ecg-line" d="M0 60 L50 60 L70 30 L90 90 L110 60 L400 60" stroke="url(#line-grad)" stroke-width="4" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="z-10 border-l-2 border-[#4cbca3] pl-6">
                <p class="text-white/80 text-sm italic font-light">"Sincronización de constantes vitales en tiempo real."</p>
            </div>
        </div>

        <!-- Panel Derecho: Formulario -->
        <!-- Reemplaza el bloque del lado derecho (el que tiene el fondo #f0f9f7) con este código -->
<!-- Aplica este bloque para el lado derecho, con fuentes ligeramente mayores -->
<div class="bg-white/80 backdrop-blur-md p-12 flex flex-col justify-center border-l border-white/20">
    <div class="max-w-sm w-full mx-auto">
        <!-- Títulos con mayor jerarquía -->
        <h3 class="text-4xl font-bold text-[#0b221e] tracking-tight mb-3">Bienvenido</h3>
        <p class="text-gray-600 text-base mb-10">Acceso al sistema central de datos.</p>
        
        <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
            @csrf
            <!-- Aplica este cambio en ambos inputs dentro de tu form -->
<div class="space-y-2">
    <label class="text-[11px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Usuario Institucional</label>
    <input type="email" name="email" value="" autocomplete="off" required class="w-full px-5 py-4 bg-[#eef3f2] border-none rounded-2xl text-base focus:ring-2 focus:ring-[#4cbca3] focus:bg-white transition-all outline-none">
</div>

<div class="space-y-2">
    <label class="text-[11px] font-black text-gray-500 uppercase tracking-[0.2em] ml-1">Contraseña</label>
    <input type="password" name="password" value="" autocomplete="new-password" required class="w-full px-5 py-4 bg-[#eef3f2] border-none rounded-2xl text-base focus:ring-2 focus:ring-[#4cbca3] focus:bg-white transition-all outline-none">
</div>
            
            <button type="submit" class="w-full bg-[#0b221e] text-white py-4 rounded-2xl font-bold text-base hover:shadow-[0_0_20px_rgba(76,188,163,0.3)] transition-all">
                Iniciar Sesión
            </button>
        </form>

        <div class="flex items-center gap-4 my-8">
            <div class="h-px flex-1 bg-gray-200"></div>
            <span class="text-[11px] text-gray-400 font-bold uppercase">o continuar con</span>
            <div class="h-px flex-1 bg-gray-200"></div>
        </div>

        <div class="grid grid-cols-2 gap-4">
    <a href="{{ route('social.login', 'google') }}" class="flex items-center justify-center py-3 border border-gray-200 bg-white rounded-xl hover:border-[#4cbca3] transition-all group">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" class="w-5 h-5 opacity-50 group-hover:opacity-100 transition-opacity">
    </a>

    <a href="{{ route('social.login', 'github') }}" class="flex items-center justify-center py-3 border border-gray-200 bg-white rounded-xl hover:border-[#4cbca3] transition-all group">
        <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Octicons-mark-github.svg" class="w-5 h-5 opacity-50 group-hover:opacity-100 transition-opacity">
    </a>
</div>
    </div>
</div>