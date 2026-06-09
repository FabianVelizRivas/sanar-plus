<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicamentoController extends Controller 
{
    // 1. GET ALL (Traer todos los medicamentos / Vista Web)
    public function index(Request $request) {
        $medicamentos = DB::table('medicamentos')->get();

        if ($request->wantsJson()) {
            return response()->json($medicamentos, 200);
        }

        return view('modulos.medicamentos', compact('medicamentos'));
    }

    // 2. POST (Crear Medicamento)
    public function store(Request $request) {
        DB::table('medicamentos')->insert([
            'nombre' => $request->nombre,
            'dosis' => $request->dosis,
            'frecuencia' => $request->frecuencia,
            'duracion' => $request->duracion,
            'tratamiento_id' => $request->tratamiento_id,
            'Proveedor' => $request->proveedor, // Mapeado flexible para Postman ($request->proveedor)
            'Efectos_secundarios' => $request->efectos_secundarios,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevoMedicamento = DB::table('medicamentos')->orderBy('id', 'desc')->first();
            return response()->json($nuevoMedicamento, 201); 
        }

        return redirect()->route('medicamentos.index');
    }

    // 3. GET SINGLE (Traer un medicamento específico por ID)
    public function show(Request $request, $id) {
        $medicamento = DB::table('medicamentos')->where('id', $id)->first();

        if (!$medicamento) {
            return response()->json(['message' => 'Medicamento no encontrado'], 404);
        }

        return response()->json($medicamento, 200);
    }

    // 4. PUT (Actualizar Medicamento)
    public function update(Request $request, $id) {
        $medicamento = DB::table('medicamentos')->where('id', $id)->first();

        if (!$medicamento) {
            return response()->json(['message' => 'Medicamento no encontrado'], 404);
        }

        DB::table('medicamentos')->where('id', $id)->update([
            'nombre' => $request->nombre ?? $medicamento->nombre,
            'dosis' => $request->dosis ?? $medicamento->dosis,
            'frecuencia' => $request->frecuencia ?? $medicamento->frecuencia,
            'duracion' => $request->duracion ?? $medicamento->duracion,
            'tratamiento_id' => $request->tratamiento_id ?? $medicamento->tratamiento_id,
            'Proveedor' => $request->proveedor ?? $medicamento->Proveedor,
            'Efectos_secundarios' => $request->efectos_secundarios ?? $medicamento->Efectos_secundarios,
            'updated_at' => now()
        ]);

        $medicamentoActualizado = DB::table('medicamentos')->where('id', $id)->first();
        return response()->json($medicamentoActualizado, 200);
    }

    // 5. DELETE (Eliminar Medicamento)
    public function destroy($id) {
        $medicamento = DB::table('medicamentos')->where('id', $id)->first();

        if (!$medicamento) {
            return response()->json(['message' => 'Medicamento no encontrado'], 404);
        }

        DB::table('medicamentos')->where('id', $id)->delete();

        return response()->json(['message' => 'Medicamento eliminado correctamente'], 200);
    }
}