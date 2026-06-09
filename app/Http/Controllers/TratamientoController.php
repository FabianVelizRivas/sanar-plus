<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TratamientoController extends Controller 
{
    // 1. GET ALL (Traer todos los tratamientos / Vista Web)
    public function index(Request $request) {
        $tratamientos = DB::table('tratamientos')->get();

        if ($request->wantsJson()) {
            return response()->json($tratamientos, 200);
        }

        return view('modulos.tratamientos', compact('tratamientos'));
    }

    // 2. POST (Crear Tratamiento)
    public function store(Request $request) {
        DB::table('tratamientos')->insert([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'duracion' => $request->duracion,
            'diagnostico_id' => $request->diagnostico_id,
            'medico_id' => $request->medico_id,
            'estado' => $request->estado,
            'frecuencia_administracion' => $request->frecuencia, // Mapeado como lo tenías
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevoTratamiento = DB::table('tratamientos')->orderBy('id', 'desc')->first();
            return response()->json($nuevoTratamiento, 201); 
        }

        return redirect()->route('tratamientos.index');
    }

    // 3. GET SINGLE (Traer un tratamiento específico por ID)
    public function show(Request $request, $id) {
        $tratamiento = DB::table('tratamientos')->where('id', $id)->first();

        if (!$tratamiento) {
            return response()->json(['message' => 'Tratamiento no encontrado'], 404);
        }

        return response()->json($tratamiento, 200);
    }

    // 4. PUT (Actualizar Tratamiento)
    public function update(Request $request, $id) {
        $tratamiento = DB::table('tratamientos')->where('id', $id)->first();

        if (!$tratamiento) {
            return response()->json(['message' => 'Tratamiento no encontrado'], 404);
        }

        DB::table('tratamientos')->where('id', $id)->update([
            'nombre' => $request->nombre ?? $tratamiento->nombre,
            'descripcion' => $request->descripcion ?? $tratamiento->descripcion,
            'duracion' => $request->duracion ?? $tratamiento->duracion,
            'diagnostico_id' => $request->diagnostico_id ?? $tratamiento->diagnostico_id,
            'medico_id' => $request->medico_id ?? $tratamiento->medico_id,
            'estado' => $request->estado ?? $tratamiento->estado,
            'frecuencia_administracion' => $request->frecuencia ?? $tratamiento->frecuencia_administracion,
            'updated_at' => now()
        ]);

        $tratamientoActualizado = DB::table('tratamientos')->where('id', $id)->first();
        return response()->json($tratamientoActualizado, 200);
    }

    // 5. DELETE (Eliminar Tratamiento)
    public function destroy($id) {
        $tratamiento = DB::table('tratamientos')->where('id', $id)->first();

        if (!$tratamiento) {
            return response()->json(['message' => 'Tratamiento no encontrado'], 404);
        }

        DB::table('tratamientos')->where('id', $id)->delete();

        return response()->json(['message' => 'Tratamiento eliminado correctamente'], 200);
    }
}