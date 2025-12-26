<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $estudiantes = Estudiante::when($search, function ($q, $search) {
            $q->where('nombre', 'like', "%{$search}%");
        })->orderBy('idestudiante', 'asc')->paginate(10)->withQueryString();

        return view('estudiantes.index-simple', compact('estudiantes', 'search'));
    }



    public function create()
    {
        return view('estudiantes.forms-simple');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigoestudiante' => 'required|string|max:100|unique:estudiantes,codigoestudiante',
            'telefono' => 'nullable|string|max:50',
            'Dni' => 'nullable|string|max:50',
        ]);

        Estudiante::create($data);

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante creado correctamente.');
    }

    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes.forms-simple', compact('estudiante'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigoestudiante' => 'required|string|max:100|unique:estudiantes,codigoestudiante,' . $estudiante->idestudiante . ',idestudiante',
            'telefono' => 'nullable|string|max:50',
            'Dni' => 'nullable|string|max:50',
        ]);

        $estudiante->update($data);

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado.');
    }
}