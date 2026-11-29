<?php

namespace App\Repositories\Interfaces;

interface ActividadRepositoryInterface
{
    public function getByProyecto($idProyecto);
    public function getAllPaginated($perPage = 10);
    public function create(array $data);
}