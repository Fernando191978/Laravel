<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProyectoService;

class ProyectoController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
    }

    public function mostrar(Request $request)
    {
        $datos = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        // El servicio hace toda la magia
        $datosVista = $this->proyectoService->obtenerDatosParaVistaProyecto($datos['id']);
        
        // Agregamos el tipo de usuario
        $datosVista['tipoUsuario'] = auth()->user()->tipo ?? null;

        return view('proyectoTest', $datosVista);
    }

    public function mostrarInformes(Request $request)
    {
        $datos = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $datosVista = $this->proyectoService->obtenerInforme($datos['id']);

        return view('informesCargados', $datosVista);
    }
}