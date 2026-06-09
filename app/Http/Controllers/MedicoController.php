<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicoController extends Controller 
{
    // 1. GET ALL
    public function index(Request $request) {
        $medicos = DB::table('medicos')->get();

        if ($request->wantsJson()) {
            return response()->json($medicos, 200);
        }

        return view('modulos.medicos', compact('medicos'));
    }

    // 2. POST (Crear con tus campos reales)
    public function store(Request $request) {
        DB::table('medicos')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'especialidad' => $request->especialidad,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'licencia' => $request->licencia,
            'anos_experiencia' => $request->anos_experiencia,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevoMedico = DB::table('medicos')->orderBy('id', 'desc')->first();
            return response()->json($nuevoMedico, 201); 
        }

        return redirect()->route('medicos.index');
    }

    // 3. GET SINGLE
    public function show(Request $request, $id) {
        $medico = DB::table('medicos')->where('id', $id)->first();

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado'], 404);
        }

        return response()->json($medico, 200);
    }

    // 4. PUT (Actualizar con tus campos reales)
    public function update(Request $request, $id) {
        $medico = DB::table('medicos')->where('id', $id)->first();

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado'], 404);
        }

        DB::table('medicos')->where('id', $id)->update([
            'nombre' => $request->nombre ?? $medico->nombre,
            'apellido' => $request->apellido ?? $medico->apellido,
            'especialidad' => $request->especialidad ?? $medico->especialidad,
            'telefono' => $request->telefono ?? $medico->telefono,
            'email' => $request->email ?? $medico->email,
            'licencia' => $request->licencia ?? $medico->licencia,
            'anos_experiencia' => $request->anos_experiencia ?? $medico->anos_experiencia,
            'updated_at' => now()
        ]);

        $medicoActualizado = DB::table('medicos')->where('id', $id)->first();
        return response()->json($medicoActualizado, 200);
    }

    // 5. DELETE
    public function destroy($id) {
        $medico = DB::table('medicos')->where('id', $id)->first();

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado'], 404);
        }

        DB::table('medicos')->where('id', $id)->delete();

        return response()->json(['message' => 'Médico eliminado correctamente'], 200);
    }
}