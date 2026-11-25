<?php

namespace App\Models;

use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table         = 'videos';
    protected $allowedFields = ['titulo', 'descripcion', 'url', 'destacado', 'orden', 'activo'];
    protected $useTimestamps = true;
}

