<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Avance;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AvanceController extends Controller
{
    // Listar los avances de un proyecto.
    public function index($idProyecto)
    {
        $proyecto = Proyecto::findOrFail($idProyecto);

        $avances = Avance::where('proyecto', $idProyecto)
            ->orderBy('fecha', 'desc')
            ->get();

        return view('avances.listaavance', compact('proyecto', 'avances'));
    }

    // Mostrar el formulario para cargar un avance.
    public function create($idProyecto)
    {
        $proyecto = Proyecto::findOrFail($idProyecto);

        $actividades = Actividad::where('proyecto', $idProyecto)->get();

        return view('avances.createavance', compact('proyecto', 'actividades'));
    }

    // Guardar el avance.
    public function store(Request $request, $idProyecto)
    {
        $datos = $request->validate([
            'actividad' => [
                'required',
                'integer',
                Rule::exists('actividades', 'id')
                    ->where('proyecto', $idProyecto),
            ],
            'estado' => ['required', 'string'],
            'inicio' => ['required', 'date'],
            'fin' => ['required', 'date', 'after_or_equal:inicio'],
            'obs' => ['nullable', 'string'],
            'justificacion' => ['nullable', 'string'],
            'fuenteV' => [
                'required',
                'file',
                'mimes:jpg,png,pdf,zip,rar',
                'max:10240',
            ],
        ]);

        $archivo = $request->file('fuenteV');
        $archivoNombre = time() . '_' . $archivo->getClientOriginalName();

        $archivo->storeAs('public/fuenteValidacion', $archivoNombre);

        Avance::create([
            'proyecto' => $idProyecto,
            'actividad' => $datos['actividad'],
            'fecha' => now(),
            'fuenteValidacion' => $archivoNombre,
            'estado' => $datos['estado'],
            'observaciones' => $datos['obs'] ?? null,
            'justificacion' => $datos['justificacion'] ?? '',
            'usuario' => Auth::id(),
            'inicio' => $datos['inicio'],
            'fin' => $datos['fin'],
            'activo' => 1,
        ]);

        return redirect()
            ->route('avances.index', $idProyecto)
            ->with('success', 'Avance cargado exitosamente.');
    }

    // Desactivar un avance.
    public function destroy($idAvance)
    {
        $avance = Avance::findOrFail($idAvance);
        $idProyecto = $avance->proyecto;

        $avance->desactivar();

        return redirect()
            ->route('avances.index', $idProyecto)
            ->with('success', 'Avance eliminado con éxito.');
    }
        // Mostrar el formulario de carga múltiple
    public function cargaMultiple($idProyecto)
    {
        $proyecto = Proyecto::findOrFail($idProyecto);
        
        // Traemos las actividades de este proyecto para el select múltiple
        $actividades = Actividad::where('proyecto', $idProyecto)->get();

        return view('avances.cargaMultiple', compact('proyecto', 'actividades'));
    }

    // Guardar la carga múltiple
    public function guardarMultiple(Request $request, $idProyecto)
    {
        $request->validate([
            'actividades' => 'required|array', // Validamos que sea un array de actividades
            'estado' => 'required',
            'fuenteV' => 'required|file|mimes:jpg,pdf,zip,rar|max:10240', // Máximo 10MB
        ]);

        // Lógica para guardar el archivo (Fuente de verificación)
        $archivoPath = '';
        if ($request->hasFile('fuenteV')) {
            $archivo = $request->file('fuenteV');
            // Lo guardamos en storage/app/public/fuentes
            $archivoPath = $archivo->store('fuentes', 'public');
        }

        // Recorremos el array de actividades seleccionadas
        foreach ($request->actividades as $idActividad) {
            // Creamos un registro de avance para cada actividad
            // Ajustá los campos según tu modelo Avance
            Avance::create([
                'actividad' => $idActividad,
                'estado' => $request->estado,
                'obs' => $request->obs ?? '',
                'fuente_verificacion' => $archivoPath,
                // 'idUser' => auth()->id() // Si guardás quién lo subió
            ]);
        }

        return redirect()->route('simep.main') // O a donde quieras redirigir
                         ->with('success', 'Se cargaron los avances de las actividades seleccionadas.');
    }
}