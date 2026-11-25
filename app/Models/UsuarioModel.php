<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $allowedFields = ['usuario', 'nombre', 'password'];
    protected $useTimestamps = true;
}

