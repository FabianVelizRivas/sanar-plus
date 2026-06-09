<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>SANAR+ | Gestión de Citas</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@800&display=swap" rel="stylesheet">
    <style>
    /* Estilos Generales del Body */
    body { 
        font-family: 'Inter', sans-serif; 
        background-color: #020617; /* Fondo oscuro profundo */
        margin: 0;
        padding: 0;
        min-height: 100vh; /* Fuerza al body a ocupar mínimo el 100% de la pantalla */
        width: 100%;
        position: relative;
    }
    
    /* Título con Gradiente Luminoso Clarito */
    .font-title { 
        font-family: 'Montserrat', sans-serif;
        background: linear-gradient(135deg, #ffffff 20%, #99f6e4 60%, #4ade80 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    /* REJILLA COMPLETA (::before) */
    body::before {
        content: "";
        position: fixed; /* Mantiene la rejilla fija para que no se corte al hacer scroll */
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -2;
        background-image: 
            linear-gradient(rgba(45, 212, 191, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(45, 212, 191, 0.03) 1px, transparent 1px);
        background-size: 40px 40px;
        animation: gridMove 20s linear infinite;
    }

    /* GRADIENTE DE FONDO RADIAL COMPLETO (::after) */
    body::after {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -3;
        background: radial-gradient(circle at 50% 40%, #042f2e 0%, #020617 80%);
        pointer-events: none;
    }

    /* CAPA DEL ELECTROCARDIOGRAMA: Corregido para abarcar todo y no verse cortado */
    .ecg-bg-layer {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: -1;
        opacity: 0.18;
        pointer-events: none;
        /* El SVG ahora se repite horizontalmente y cubre el alto de forma fluida */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 200' fill='none' stroke='%232dd4bf' stroke-width='3'%3E%3Cpath d='M0,100 L300,100 L320,70 L340,130 L360,10 L380,180 L400,90 L420,110 L440,100 L1200,100'/%3E%3C/svg%3E");
        background-size: 800px 200px; /* Tamaño controlado de la onda */
        background-position: center center; /* Centrado absoluto */
        background-repeat: repeat-x; /* Se repite infinitamente a los lados */
        animation: ecgPulse 4s ease-in-out infinite, ecgScroll 20s linear infinite;
    }

    /* ANIMACIONES */
    @keyframes gridMove {
        0% { background-position: 0 0; }
        100% { background-position: 40px 40px; }
    }

    @keyframes ecgScroll {
        0% { background-position-x: 0px; }
        100% { background-position-x: -800px; }
    }

    @keyframes ecgPulse {
        0%, 100% { opacity: 0.12; }
        50% { opacity: 0.25; }
    }
</style>
</head>
<body class="bg-slate-100 min-h-screen p-6 md:p-10">
    <div class="ecg-bg-layer"></div>
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-300 flex items-center gap-1.5">← Volver</a>
                <h1 class="font-title text-2xl md:text-3xl font-extrabold text-slate-800 uppercase">Tabla de Citas</h1>
            </div>
            <button onclick="toggleForm()" class="bg-blue-600 text-white font-bold text-sm tracking-wider uppercase px-5 py-3 rounded-xl">+ Agregar Cita</button>
        </div>

        <div id="formContainer" class="hidden bg-white rounded-2xl p-6 mb-8 border shadow-lg">
            <h2 class="text-lg font-bold mb-4 uppercase">Registrar Nueva Cita</h2>
            <form action="{{ route('citas.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div><label class="block text-xs font-bold text-slate-500 mb-1">Fecha & Hora</label><input type="datetime-local" name="fecha" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1">Motivo</label><input type="text" name="motivo" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1">ID Paciente</label><input type="number" name="paciente_id" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1">ID Médico</label><input type="number" name="medico_id" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1">Estado</label><input type="text" name="estado" required class="w-full border rounded-lg p-2 text-sm bg-slate-50" placeholder="Pendiente / Confirmada"></div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1">Sala / Consultorio</label><input type="text" name="sala" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div class="md:col-span-3"><label class="block text-xs font-bold text-slate-500 mb-1">Observaciones</label><textarea name="observaciones" class="w-full border rounded-lg p-2 text-sm bg-slate-50"></textarea></div>
                <div class="md:col-span-3 flex justify-end gap-2"><button type="button" onclick="toggleForm()" class="bg-slate-200 px-4 py-2 rounded-lg text-sm font-bold">Cancelar</button><button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm font-bold">Guardar</button></div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b text-xs text-slate-600 font-bold uppercase">
                    <tr><th class="p-4">ID</th><th class="p-4">Fecha & Hora</th><th class="p-4">Motivo</th><th class="p-4">ID Paciente</th><th class="p-4">ID Médico</th><th class="p-4">Estado</th><th class="p-4">Sala</th></tr>
                </thead>
                <tbody class="text-slate-700 text-sm divide-y divide-slate-100">
            @forelse($citas as $cita)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="p-4 font-semibold">#{{ $cita->id }}</td>
                    <td class="p-4">{{ $cita->fecha }}</td>
                    <td class="p-4">{{ $cita->motivo }}</td>
                    <td class="p-4 font-mono">#{{ $cita->paciente_id }}</td>
                    <td class="p-4 font-mono">#{{ $cita->medico_id }}</td>
                    <td class="p-4">
                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full font-bold text-xs">{{ $cita->estado }}</span>
                    </td>
                    <td class="p-4 font-semibold">{{ $cita->sala }}</td>
                    
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button type="button" 
                                    onclick="openEditModal({{ json_encode($cita) }})" 
                                    class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-lg hover:bg-amber-600 transition-colors">
                                Editar
                            </button>

                            <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta cita?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-lg hover:bg-red-600 transition-colors">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-12 text-center text-slate-400">No hay citas programadas.</td>
                </tr>
            @endforelse
        </tbody>
            </table>
        </div>
    </div>
    <script>
    // Controlar el formulario de creación superior
    function toggleForm() { 
        document.getElementById('formContainer').classList.toggle('hidden'); 
    }

    // Abrir modal de edición y rellenar campos correspondientes
    function openEditModal(cita) {
        document.getElementById('edit_fecha').value = cita.fecha;
        document.getElementById('edit_motivo').value = cita.motivo;
        document.getElementById('edit_paciente_id').value = cita.paciente_id;
        document.getElementById('edit_medico_id').value = cita.medico_id;
        document.getElementById('edit_estado').value = cita.estado;
        document.getElementById('edit_sala').value = cita.sala;
        document.getElementById('edit_observaciones').value = cita.observaciones || '';

        // Definir la ruta PUT apuntando dinámicamente al ID de la cita
        document.getElementById('editForm').action = `/api/citas/${cita.id}`;

        // Mostrar el modal
        document.getElementById('editModal').classList.remove('hidden');
    }

    // Cerrar el modal
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl p-6 max-w-4xl w-full border border-slate-200 shadow-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-lg font-bold text-slate-800 mb-4 uppercase tracking-wider">Modificar Datos de la Cita</h2>
        
        <form id="editForm" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Fecha & Hora</label>
                <input type="datetime-local" id="edit_fecha" name="fecha" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Motivo</label>
                <input type="text" id="edit_motivo" name="motivo" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">ID Paciente</label>
                <input type="number" id="edit_paciente_id" name="paciente_id" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">ID Médico</label>
                <input type="number" id="edit_medico_id" name="medico_id" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Estado</label>
                <input type="text" id="edit_estado" name="estado" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Sala / Consultorio</label>
                <input type="text" id="edit_sala" name="sala" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Observaciones</label>
                <textarea id="edit_observaciones" name="observaciones" class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="md:col-span-3 flex justify-end gap-2 mt-2">
                <button type="button" onclick="closeEditModal()" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-bold uppercase hover:bg-slate-300 transition-colors">Cancelar</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold uppercase hover:bg-blue-700 transition-colors">Actualizar Cambios</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>