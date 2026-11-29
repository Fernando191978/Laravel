<?php

namespace App\Services;

use App\Repositories\Interfaces\ProyectoRepositoryInterface;

class ProyectoService
{
    protected $repository;

    public function __construct(ProyectoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function obtenerDatosProyecto($id)
    {
        $proyecto = $this->repository->findById($id);
        abort_if(!$proyecto, 404);
        
        return $proyecto;
    }

    public function obtenerDatosParaVistaProyecto($id)
    {
        $proyecto = $this->obtenerDatosProyecto($id);
        $objetivos = $this->repository->getObjetivos($id);
        $indicadores = $this->repository->getIndicadores($id);
        
        $actividadesPorObjetivo = $this->repository->getActividadesPorObjetivo($objetivos);

        // Formateamos los trimestres aquí
        foreach ($actividadesPorObjetivo as $item) {
            foreach ($item['actividades'] as $actividad) {
                $actividad->desde = $this->formatearTrimestre($actividad->inicio2);
                $actividad->hasta = $this->formatearTrimestre($actividad->fin2);
            }
        }

        return compact('proyecto', 'objetivos', 'indicadores', 'actividadesPorObjetivo');
    }

    public function obtenerInforme($id)
    {
        $proyecto = $this->obtenerDatosProyecto($id);
        $informe = $this->repository->getInformeAvance($id);

        return compact('proyecto', 'informe');
    }

    private function formatearTrimestre($periodo): string
    {
        if ($periodo === null || $periodo === '') {
            return '';
        }

        $periodo = (int) $periodo;
        $trimestre = intdiv($periodo, 100);
        $anio = $periodo % 100;

        return $trimestre . 'º trimestre de 20' . $anio;
    }
}