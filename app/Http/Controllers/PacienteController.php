<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller 
{
    // 1. GET ALL (Traer todos los pacientes)
    public function index(Request $request) {
        $pacientes = DB::table('pacientes')->get();

        if ($request->wantsJson()) {
            return response()->json($pacientes, 200);
        }

        return view('modulos.pacientes', compact('pacientes'));
    }

    // 2. POST (Crear Paciente)
    public function store(Request $request) {
        DB::table('pacientes')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'tipo_sangre' => $request->tipo_sangre,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->wantsJson()) {
            $nuevoPaciente = DB::table('pacientes')->orderBy('id', 'desc')->first();
            return response()->json($nuevoPaciente, 201); 
        }

        return redirect()->route('pacientes.index');
    }

    // 3. GET SINGLE (Traer un paciente específico por ID - El que te fallaba)
    public function show(Request $request, $id) {
        $paciente = DB::table('pacientes')->where('id', $id)->first();

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        return response()->json($paciente, 200);
    }

    // 4. PUT / PATCH (Actualizar Paciente)
    public function update(Request $request, $id) {
        $paciente = DB::table('pacientes')->where('id', $id)->first();

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        DB::table('pacientes')->where('id', $id)->update([
            'nombre' => $request->nombre ?? $paciente->nombre,
            'apellido' => $request->apellido ?? $paciente->apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento ?? $paciente->fecha_nacimiento,
            'genero' => $request->genero ?? $paciente->genero,
            'telefono' => $request->telefono ?? $paciente->telefono,
            'direccion' => $request->direccion ?? $paciente->direccion,
            'tipo_sangre' => $request->tipo_sangre ?? $paciente->tipo_sangre,
            'updated_at' => now()
        ]);

        $pacienteActualizado = DB::table('pacientes')->where('id', $id)->first();
        return response()->json($pacienteActualizado, 200);
    }

    // 5. DELETE (Eliminar Paciente)
    public function destroy($id) {
        $paciente = DB::table('pacientes')->where('id', $id)->first();

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        DB::table('pacientes')->where('id', $id)->delete();

        return response()->json(['message' => 'Paciente eliminado correctamente'], 200);
    }
}