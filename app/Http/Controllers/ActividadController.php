<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\ObjetivoEspecifico;
use App\Services\ActividadService;
use Illuminate\Pagination\Paginator;

class ActividadController extends Controller
{
    protected $actividadService;

    // Laravel inyecta el servicio automáticamente
    public function __construct(ActividadService $actividadService)
    {
        $this->actividadService = $actividadService;
    }

    // Listar las actividades de un proyecto
    public function index($idProyecto)
    {
        $proyecto = Proyecto::findOrFail($idProyecto);
        
        // Usamos el servicio en lugar del Modelo directamente
        $actividades = $this->actividadService->obtenerPorProyecto($idProyecto);
        $objetivos = ObjetivoEspecifico::where('proyecto', $idProyecto)->get();

        return view('actividades.listaActividades', compact('proyecto', 'actividades', 'objetivos'));
    }

    // Listar TODAS las actividades (con paginación)
    public function listaCompletaActividades()
    {
        Paginator::useBootstrapFive(); 
        
        // Usamos el servicio
        $actividades = $this->actividadService->obtenerTodasPaginadas(10);

        return view('actividades.listaCompletaActividades', compact('actividades'));
    }

    // Mostrar el formulario de carga
    public function create($idProyecto)
    {
        $proyecto = Proyecto::findOrFail($idProyecto);
        $objetivos = ObjetivoEspecifico::where('proyecto', $idProyecto)->get();

        return view('actividades.createActividad', compact('proyecto', 'objetivos'));
    }

    // Guardar la actividad
    public function store(Request $request, $idProyecto)
    {
        $request->validate([
            'nombre' => 'required',
            'objetivoEspecifico' => 'required',
            'tipo' => 'required',
        ]);

        // Preparamos los datos
        $datos = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion ?? '',
            'inicio' => $request->inicio ?? '',
            'inicio_t' => $request->inicio_t ?? '',
            'fin' => $request->fin ?? '',
            'fin_t' => $request->fin_t ?? '',
            'inicio2' => $request->inicio2 ?? '',
            'inicio_t2' => $request->inicio_t2 ?? '',
            'fin2' => $request->fin2 ?? '',
            'fin_t2' => $request->fin_t2 ?? '',
            'tipo' => $request->tipo,
            'frecuencia' => $request->frecuencia ?? '',
            'fechaRealizacion' => $request->fechaRealizacion ?? '',
            'proyecto' => $idProyecto,
            'objetivoEspecifico' => $request->objetivoEspecifico,
        ];

        // Le pasamos la responsabilidad de guardar al servicio
        $this->actividadService->crearActividad($datos);

        return redirect()->route('actividades.index', $idProyecto)
                         ->with('success', 'Actividad creada exitosamente.');
    }
}