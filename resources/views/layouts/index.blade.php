<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>SANAR+ | Panel Principal</title>
    
    <!-- Fuentes tipográficas premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0d3a32 0%, #1c5e4f 50%, #4cbca3 100%);
        }
        /* Texto "SISTEMA DE GESTIÓN" en un verde claro vibrante y tecnológico */
        .modern-title {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.12em;
            background: linear-gradient(180deg, #a7f3d0 0%, #4cbca3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Cuadrícula médica exacta del login */
        .medical-grid {
            background-size: 20px 20px;
            background-image: 
                linear-gradient(to right, rgba(76, 188, 163, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(76, 188, 163, 0.08) 1px, transparent 1px);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 md:p-6 relative overflow-x-hidden">

    <!-- Contenedor Principal (CORREGIDO: Gris regular sólido con opacidad óptima) -->
    <div class="w-full max-w-4xl bg-slate-950/85 backdrop-blur-xl rounded-[28px] shadow-[0_25px_50px_-12px_rgba(6,38,33,0.7)] border border-teal-500/30 p-6 md:p-8 relative z-10 overflow-hidden group">
    
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none overflow-hidden">
        <div class="absolute inset-0" style="background-image: linear-gradient(rgba(20, 184, 166, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(20, 184, 166, 0.1) 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="absolute inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-teal-400 to-transparent animate-scan" style="animation: scan 4s linear infinite;"></div>
    </div>

    <style>
        @keyframes scan {
            0% { top: -10%; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 110%; opacity: 0; }
        }
    </style>

        <!-- Encabezado con más margen superior para bajar el texto -->
        <div class="flex flex-col items-center justify-center pt-4 pb-6 mb-8 text-center">
            <!-- Texto modernizado en color verde claro -->
            <h1 class="modern-title text-2xl md:text-4xl font-black uppercase tracking-widest drop-shadow-[0_2px_8px_rgba(13,58,50,0.4)]">
                SISTEMA DE GESTIÓN
            </h1>
            
            <!-- Detalle de pulso cardíaco minimalista -->
            <div class="flex items-center justify-center w-full max-w-[180px] mt-3 opacity-60">
                <div class="h-[1.5px] bg-slate-200 flex-grow"></div>
                <svg class="w-8 h-5 text-[#4cbca3] mx-2" viewBox="0 0 40 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10H12L15 2L19 18L23 7L25 10H40" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="h-[1.5px] bg-slate-200 flex-grow"></div>
            </div>
        </div>

        <!-- Rejilla de Módulos (Cuadros pequeños estilo Login con cuadrícula) -->
        <!-- Rejilla de Módulos Modificada -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-5">
    @foreach([
        ['nombre' => 'Pacientes', 'icon' => '👥', 'route' => 'pacientes.index'],
        ['nombre' => 'Médicos', 'icon' => '🩺', 'route' => 'medicos.index'],
        ['nombre' => 'Citas', 'icon' => '📅', 'route' => 'citas.index'],
        ['nombre' => 'Diagnósticos', 'icon' => '📋', 'route' => 'diagnosticos.index'],
        ['nombre' => 'Tratamientos', 'icon' => '💊', 'route' => 'tratamientos.index'],
        ['nombre' => 'Medicamentos', 'icon' => '📦', 'route' => 'medicamentos.index']
    ] as $item)
        <a href="{{ route($item['route']) }}" class="group relative bg-[#0d2e27] medical-grid p-6 h-36 rounded-2xl border border-emerald-900/40 shadow-md flex flex-col items-center justify-center text-center transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-[0_15px_25px_rgba(13,58,50,0.4)] hover:border-[#4cbca3] cursor-pointer overflow-hidden">
            <div class="absolute inset-0 bg-radial-gradient from-[#4cbca3]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
            <div class="w-12 h-12 bg-emerald-950/60 rounded-xl flex items-center justify-center text-2xl mb-3 border border-emerald-800/30 transition-all duration-300 group-hover:scale-110 group-hover:bg-[#4cbca3] group-hover:text-white relative z-10">
                <span class="transition-transform duration-300 group-hover:rotate-6">{{ $item['icon'] }}</span>
            </div>
            <span class="text-sm font-bold text-slate-200 group-hover:text-white tracking-wide transition-colors duration-200 relative z-10">
                {{ $item['nombre'] }}
            </span>
            <div class="absolute bottom-0 left-0 h-[3px] bg-[#4cbca3] w-0 group-hover:w-full transition-all duration-300"></div>
        </a>
    @endforeach
</div>

        <!-- Footer / Botón Cerrar Panel Cambiado a Rojo -->
        <div class="flex justify-end mt-8 border-t border-slate-500/40 pt-5">
            <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-red-600 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-xl hover:bg-red-700 shadow-md hover:shadow-[0_8px_20px_rgba(220,38,38,0.3)] transition-all duration-200 active:scale-95 group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-red-200 group-hover:text-white transition-colors duration-200">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    Cerrar panel
                </button>
            </form>
        </div>

    </div>

    <!-- Script original -->
    <script src="{{ asset('js/global.js') }}"></script>
</body>
</html>