<?php

namespace App\Controllers\Admin;

use App\Models\MaquinaModel;

class Maquinas extends Crud
{
    protected string $slug       = 'maquinas';
    protected string $titulo     = 'Máquinas';
    protected string $singular   = 'máquina';
    protected string $modelClass = MaquinaModel::class;
    protected string $carpetaImg = 'uploads/maquinas';

    protected function campos(): array
    {
        return [
            'nombre'      => ['label' => 'Nombre del modelo', 'tipo' => 'text', 'req' => true],
            'etiqueta'    => ['label' => 'Etiqueta', 'tipo' => 'text', 'ayuda' => 'Texto corto sobre la foto, ej.: "La más vendida".'],
            'placas'      => ['label' => 'Placas / tipo', 'tipo' => 'text', 'ayuda' => 'Ej.: "7 placas".'],
            'resumen'     => ['label' => 'Resumen (una línea)', 'tipo' => 'text'],
            'descripcion' => ['label' => 'Características', 'tipo' => 'textarea', 'ayuda' => 'Una característica por renglón; cada renglón se muestra como viñeta.'],
            'imagen'      => ['label' => 'Foto', 'tipo' => 'image'],
            'orden'       => ['label' => 'Orden', 'tipo' => 'number'],
            'activo'      => ['label' => 'Visible en la página', 'tipo' => 'check'],
        ];
    }

    protected function columnas(): array
    {
        return ['imagen' => '', 'nombre' => 'Modelo', 'placas' => 'Placas', 'etiqueta' => 'Etiqueta'];
    }
}
