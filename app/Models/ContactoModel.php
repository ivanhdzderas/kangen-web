<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactoModel extends Model
{
    protected $table         = 'contactos';
    protected $allowedFields = ['nombre', 'telefono', 'interes', 'mensaje', 'atendido'];
    protected $useTimestamps = true;
}

