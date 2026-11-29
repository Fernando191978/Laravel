<?php

namespace App\Repositories\Interfaces;

interface ProyectoRepositoryInterface
{
    public function findById($id);
    public function getObjetivos($idProyecto);
    public function getIndicadores($idProyecto);
    public function getActividadesPorObjetivo($objetivos);
    public function getInformeAvance($idProyecto);
}