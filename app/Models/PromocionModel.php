<?php

namespace App\Models;

use CodeIgniter\Model;

class PromocionModel extends Model
{
    protected $table         = 'promociones';
    protected $allowedFields = ['titulo', 'descripcion', 'precio_texto', 'imagen', 'vigencia', 'orden', 'activo'];
    protected $useTimestamps = true;

    /** Promociones activas y no vencidas. */
    public function vigentes(): array
    {
        return $this->where('activo', 1)
            ->groupStart()->where('vigencia', null)->orWhere('vigencia >=', date('Y-m-d'))->groupEnd()
            ->orderBy('orden')->findAll();
    }
}

