<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosticoController extends Controller 
{
    // 1. GET ALL (Muestra todos los diagnósticos con todos sus campos)
    public function index(Request $request) {
        $diagnosticos = DB::table('diagnosticos')->get();

        if ($request->wantsJson()) {
            return response()->json($diagnosticos, 200);
        }

        return view('modulos.diagnosticos', compact('diagnosticos'));
    }

    // 2. POST (Inserta todos los campos en la base de datos)
    public function store(Request $request) {
        DB::table('diagnosticos')->insert([
            'descripcion' => $request->descripcion,
            'fecha' => $request->fecha,
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'gravedad' => $request->gravedad,
            'recomendaciones' => $request->recomendaciones,
            'tipo_diagnostico' => $request->tipo_diagnostico,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevoDiagnostico = DB::table('diagnosticos')->orderBy('id', 'desc')->first();
            return response()->json($nuevoDiagnostico, 201); 
        }

        return redirect()->route('diagnosticos.index');
    }

    // 3. GET SINGLE (Trae un diagnóstico específico por ID con todos sus campos)
    public function show(Request $request, $id) {
        $diagnostico = DB::table('diagnosticos')->where('id', $id)->first();

        if (!$diagnostico) {
            return response()->json(['message' => 'Diagnóstico no encontrado'], 404);
        }

        return response()->json($diagnostico, 200);
    }

    // 4. PUT (Permite actualizar cualquiera de los campos enviados)
    public function update(Request $request, $id) {
        $diagnostico = DB::table('diagnosticos')->where('id', $id)->first();

        if (!$diagnostico) {
            return response()->json(['message' => 'Diagnóstico no encontrado'], 404);
        }

        DB::table('diagnosticos')->where('id', $id)->update([
            'descripcion' => $request->descripcion ?? $diagnostico->descripcion,
            'fecha' => $request->fecha ?? $diagnostico->fecha,
            'paciente_id' => $request->paciente_id ?? $diagnostico->paciente_id,
            'medico_id' => $request->medico_id ?? $diagnostico->medico_id,
            'gravedad' => $request->gravedad ?? $diagnostico->gravedad,
            'recomendaciones' => $request->recomendaciones ?? $diagnostico->recomendaciones,
            'tipo_diagnostico' => $request->tipo_diagnostico ?? $diagnostico->tipo_diagnostico,
            'updated_at' => now()
        ]);

        $diagnosticoActualizado = DB::table('diagnosticos')->where('id', $id)->first();
        return response()->json($diagnosticoActualizado, 200);
    }

    // 5. DELETE
    public function destroy($id) {
        $diagnostico = DB::table('diagnosticos')->where('id', $id)->first();

        if (!$diagnostico) {
            return response()->json(['message' => 'Diagnóstico no encontrado'], 404);
        }

        DB::table('diagnosticos')->where('id', $id)->delete();

        return response()->json(['message' => 'Diagnóstico eliminado correctamente'], 200);
    }
}