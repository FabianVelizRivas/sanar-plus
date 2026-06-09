<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>SANAR+ | Gestión de Médicos</title>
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
                <a href="{{ route('dashboard') }}" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-300 transition-all flex items-center gap-1.5 shadow-sm">← Volver</a>
                <h1 class="font-title text-2xl md:text-3xl font-extrabold text-slate-800 uppercase tracking-wide">Tabla de Médicos</h1>
            </div>
            <button onclick="toggleForm()" class="bg-blue-600 text-white font-bold text-sm tracking-wider uppercase px-5 py-3 rounded-xl hover:bg-blue-700 hover:shadow-lg transition-all active:scale-95">+ Agregar Médico</button>
        </div>

        <div id="formContainer" class="hidden bg-white rounded-2xl p-6 mb-8 border border-slate-200 shadow-lg">
            <h2 class="text-lg font-bold text-slate-800 mb-4 uppercase tracking-wider">Registrar Nuevo Médico</h2>
            <form action="{{ route('medicos.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nombre</label><input type="text" name="nombre" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Apellido</label><input type="text" name="apellido" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Especialidad</label><input type="text" name="especialidad" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Teléfono</label><input type="text" name="telefono" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Licencia Médica</label><input type="text" name="licencia" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Años Experiencia</label><input type="number" name="anos_experiencia" required class="w-full border rounded-lg p-2 text-sm bg-slate-50"></div>
                <div class="md:col-span-3 flex justify-end gap-2 mt-2">
                    <button type="button" onclick="toggleForm()" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-bold uppercase">Cancelar</button>
                    <button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm font-bold uppercase to-hover">Guardar Registro</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold text-xs uppercase tracking-wider">
                            <th class="p-4">ID</th><th class="p-4">Nombre</th><th class="p-4">Apellido</th><th class="p-4">Especialidad</th><th class="p-4">Teléfono</th><th class="p-4">Email</th><th class="p-4">Licencia</th><th class="p-4">Años Exp</th><th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700 text-sm divide-y divide-slate-100">
                        @forelse($medicos as $medico)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4 font-semibold">{{ $medico->id }}</td>
                                <td class="p-4">{{ $medico->nombre }}</td>
                                <td class="p-4">{{ $medico->apellido }}</td>
                                <td class="p-4 font-semibold text-blue-600">{{ $medico->especialidad }}</td>
                                <td class="p-4">{{ $medico->telefono }}</td>
                                <td class="p-4">{{ $medico->email }}</td>
                                <td class="p-4 font-mono text-xs">{{ $medico->licencia }}</td>
                                <td class="p-4 text-center">{{ $medico->anos_experiencia }}</td>
                                <td class="p-4 text-center flex justify-center gap-2">
                        <button type="button" 
                                onclick="openEditModal({{ json_encode($medico) }})" 
                                class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-lg hover:bg-amber-600 transition-colors">
                            Editar
                        </button>

                        <form action="{{ route('medicos.destroy', $medico->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este médico?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-lg hover:bg-red-600 transition-colors">
                                Eliminar
                            </button>
                        </form>
                    </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="p-12 text-center text-slate-400">No hay registros disponibles.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
    // Controlar el formulario de creación superior
    function toggleForm() { 
        document.getElementById('formContainer').classList.toggle('hidden'); 
    }

    // Abrir modal de edición y poblar los campos correspondientes
    function openEditModal(medico) {
        document.getElementById('edit_nombre').value = medico.nombre;
        document.getElementById('edit_apellido').value = medico.apellido;
        document.getElementById('edit_especialidad').value = medico.especialidad;
        document.getElementById('edit_telefono').value = medico.telefono;
        document.getElementById('edit_email').value = medico.email;
        document.getElementById('edit_licencia').value = medico.licencia;
        document.getElementById('edit_anos_experiencia').value = medico.anos_experiencia;

        // Asignar dinámicamente la ruta PUT con el ID del médico
        document.getElementById('editForm').action = `/api/medicos/${medico.id}`;

        // Mostrar ventana modal
        document.getElementById('editModal').classList.remove('hidden');
    }

    // Cerrar el modal
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl p-6 max-w-4xl w-full border border-slate-200 shadow-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-lg font-bold text-slate-800 mb-4 uppercase tracking-wider">Modificar Datos del Médico</h2>
        
        <form id="editForm" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nombre</label>
                <input type="text" id="edit_nombre" name="nombre" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Apellido</label>
                <input type="text" id="edit_apellido" name="apellido" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Especialidad</label>
                <input type="text" id="edit_especialidad" name="especialidad" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Teléfono</label>
                <input type="text" id="edit_telefono" name="telefono" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                <input type="email" id="edit_email" name="email" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Licencia Médica</label>
                <input type="text" id="edit_licencia" name="licencia" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Años de Experiencia</label>
                <input type="number" id="edit_anos_experiencia" name="anos_experiencia" required class="w-full border rounded-lg p-2 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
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