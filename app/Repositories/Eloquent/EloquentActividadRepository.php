<?php

namespace App\Repositories\Eloquent;

use App\Models\Actividad;
use App\Repositories\Interfaces\ActividadRepositoryInterface;

class EloquentActividadRepository implements ActividadRepositoryInterface
{
    protected $model;

    public function __construct(Actividad $model)
    {
        $this->model = $model;
    }

    public function getByProyecto($idProyecto)
    {
        return $this->model->where('proyecto', $idProyecto)->get();
    }

    public function getAllPaginated($perPage = 10)
    {
        // Usamos la relación datosObjetivo (ajustala si en tu modelo se llama distinto)
        return $this->model->with(['datosObjetivoEspecifico'])->paginate($perPage);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }
}