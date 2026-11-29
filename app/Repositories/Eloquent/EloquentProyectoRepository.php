<?php

namespace App\Repositories\Eloquent;

use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\ProyectoRepositoryInterface;

class EloquentProyectoRepository implements ProyectoRepositoryInterface
{
    public function findById($id)
    {
        return DB::table('proyectos')->where('id', $id)->first();
    }

    public function getObjetivos($idProyecto)
    {
        return DB::table('objetivos_especificos')
            ->where('proyecto', $idProyecto)
            ->get(['id', 'nombre']);
    }

    public function getIndicadores($idProyecto)
    {
        return DB::table('indicadores')
            ->where('proyecto', $idProyecto)
            ->get(['nombre']);
    }

    public function getActividadesPorObjetivo($objetivos)
    {
        return $objetivos->map(function ($objetivo) {
            $actividades = DB::table('actividades')
                ->where('objetivoEspecifico', $objetivo->id)
                ->get(['id', 'nombre', 'inicio2', 'fin2', 'tipo']);

            foreach ($actividades as $actividad) {
                $actividad->estado = DB::table('grados_avance')
                    ->where('actividad', $actividad->id)
                    ->orderByDesc('id')
                    ->value('estado') ?? '';
            }

            return [
                'objetivo' => $objetivo,
                'actividades' => $actividades,
            ];
        });
    }

    public function getInformeAvance($idProyecto)
    {
        return DB::table('informe_avance')
            ->where('id', $idProyecto)
            ->value('informe') ?? '';
    }
}