<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearTablasKangen extends Migration
{
    public function up()
    {
        $ts = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];
        $id = ['id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true]];

        // Usuarios del panel
        $this->forge->addField($id + [
            'usuario'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'nombre'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
        ] + $ts);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('usuario');
        $this->forge->createTable('usuarios');

        // Configuración clave/valor (WhatsApp, textos, redes...)
        $this->forge->addField([
            'clave' => ['type' => 'VARCHAR', 'constraint' => 60],
            'valor' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('clave');
        $this->forge->createTable('configuracion');

        // Máquinas
        $this->forge->addField($id + [
            'nombre'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'etiqueta'    => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'resumen'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'descripcion' => ['type' => 'TEXT', 'null' => true],
            'placas'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'imagen'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'orden'       => ['type' => 'INT', 'default' => 0],
            'activo'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ] + $ts);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('maquinas');

        // Videos (links de YouTube / Facebook)
        $this->forge->addField($id + [
            'titulo'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'descripcion' => ['type' => 'TEXT', 'null' => true],
            'url'         => ['type' => 'VARCHAR', 'constraint' => 500],
            'destacado'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'orden'       => ['type' => 'INT', 'default' => 0],
            'activo'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ] + $ts);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('videos');

        // Promociones
        $this->forge->addField($id + [
            'titulo'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'descripcion'  => ['type' => 'TEXT', 'null' => true],
            'precio_texto' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'imagen'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'vigencia'     => ['type' => 'DATE', 'null' => true],
            'orden'        => ['type' => 'INT', 'default' => 0],
            'activo'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ] + $ts);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('promociones');

        // Contactos que llenan el formulario antes de abrir WhatsApp
        $this->forge->addField($id + [
            'nombre'    => ['type' => 'VARCHAR', 'constraint' => 120],
            'telefono'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'interes'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'mensaje'   => ['type' => 'TEXT', 'null' => true],
            'atendido'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ] + $ts);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('contactos');
    }

    public function down()
    {
        foreach (['contactos', 'promociones', 'videos', 'maquinas', 'configuracion', 'usuarios'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
