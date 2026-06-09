<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller 
{
    // 1. GET ALL (Traer todas las citas / Vista Web)
    public function index(Request $request) {
        $citas = DB::table('citas')->get();

        if ($request->wantsJson()) {
            return response()->json($citas, 200);
        }

        return view('modulos.citas', compact('citas'));
    }

    // 2. POST (Crear Cita)
    public function store(Request $request) {
        DB::table('citas')->insert([
            'fecha' => $request->fecha,
            'motivo' => $request->motivo,
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'estado' => $request->estado,
            'observaciones' => $request->observaciones,
            'sala' => $request->sala,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevaCita = DB::table('citas')->orderBy('id', 'desc')->first();
            return response()->json($nuevaCita, 201); 
        }

        return redirect()->route('citas.index');
    }

    // 3. GET SINGLE (Traer una cita específica por ID)
    public function show(Request $request, $id) {
        $cita = DB::table('citas')->where('id', $id)->first();

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        return response()->json($cita, 200);
    }

    // 4. PUT (Actualizar Cita)
    public function update(Request $request, $id) {
        $cita = DB::table('citas')->where('id', $id)->first();

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        DB::table('citas')->where('id', $id)->update([
            'fecha' => $request->fecha ?? $cita->fecha,
            'motivo' => $request->motivo ?? $cita->motivo,
            'paciente_id' => $request->paciente_id ?? $cita->paciente_id,
            'medico_id' => $request->medico_id ?? $cita->medico_id,
            'estado' => $request->estado ?? $cita->estado,
            'observaciones' => $request->observaciones ?? $cita->observaciones,
            'sala' => $request->sala ?? $cita->sala,
            'updated_at' => now()
        ]);

        $citaActualizada = DB::table('citas')->where('id', $id)->first();
        return response()->json($citaActualizada, 200);
    }

    // 5. DELETE (Eliminar Cita)
    public function destroy($id) {
        $cita = DB::table('citas')->where('id', $id)->first();

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        DB::table('citas')->where('id', $id)->delete();

        return response()->json(['message' => 'Cita eliminada correctamente'], 200);
    }
}