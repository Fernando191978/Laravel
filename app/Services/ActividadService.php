<?php

namespace App\Services;

use App\Repositories\Interfaces\ActividadRepositoryInterface;

class ActividadService
{
    protected $repository;

    public function __construct(ActividadRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function obtenerPorProyecto($idProyecto)
    {
        return $this->repository->getByProyecto($idProyecto);
    }

    public function obtenerTodasPaginadas($perPage = 10)
    {
        return $this->repository->getAllPaginated($perPage);
    }

    public function crearActividad(array $data)
    {
        // Acá podrías agregar lógica extra a futuro (ej. enviar correos)
        return $this->repository->create($data);
    }
}