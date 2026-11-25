<?php

namespace App\Models;

use CodeIgniter\Model;

class MaquinaModel extends Model
{
    protected $table         = 'maquinas';
    protected $allowedFields = ['nombre', 'etiqueta', 'resumen', 'descripcion', 'placas', 'imagen', 'orden', 'activo'];
    protected $useTimestamps = true;
}

