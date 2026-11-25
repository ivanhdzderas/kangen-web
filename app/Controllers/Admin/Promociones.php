<?php

namespace App\Controllers\Admin;

use App\Models\PromocionModel;

class Promociones extends Crud
{
    protected string $slug       = 'promociones';
    protected string $titulo     = 'Promociones';
    protected string $singular   = 'promoción';
    protected string $modelClass = PromocionModel::class;
    protected string $carpetaImg = 'uploads/promos';

    protected function campos(): array
    {
        return [
            'titulo'       => ['label' => 'Título', 'tipo' => 'text', 'req' => true],
            'descripcion'  => ['label' => 'Descripción', 'tipo' => 'textarea'],
            'precio_texto' => ['label' => 'Precio o beneficio', 'tipo' => 'text', 'ayuda' => 'Ej.: "12 meses sin intereses", "$5,000 de descuento", "Sin costo".'],
            'imagen'       => ['label' => 'Imagen (opcional)', 'tipo' => 'image'],
            'vigencia'     => ['label' => 'Válida hasta (opcional)', 'tipo' => 'date', 'ayuda' => 'Después de esta fecha se oculta sola.'],
            'orden'        => ['label' => 'Orden', 'tipo' => 'number'],
            'activo'       => ['label' => 'Visible en la página', 'tipo' => 'check'],
        ];
    }

    protected function columnas(): array
    {
        return ['imagen' => '', 'titulo' => 'Título', 'precio_texto' => 'Precio / beneficio', 'vigencia' => 'Vigencia'];
    }
}
