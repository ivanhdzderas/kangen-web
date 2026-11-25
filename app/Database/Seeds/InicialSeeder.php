<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class InicialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Usuario administrador con contraseña aleatoria (se muestra una sola vez)
        if ($this->db->table('usuarios')->countAllResults() === 0) {
            $pass = bin2hex(random_bytes(5));
            $this->db->table('usuarios')->insert([
                'usuario'    => 'admin',
                'nombre'     => 'Christian Israel Hernández Martínez',
                'password'   => password_hash($pass, PASSWORD_DEFAULT),
                'created_at' => $now,
            ]);
            CLI::write("Usuario: admin   Contraseña: {$pass}", 'green');
        }

        $config = [
            'nombre_negocio'   => 'Kangen Water® Tepic',
            'distribuidor'     => 'Christian Israel Hernández Martínez',
            'whatsapp'         => '',
            'mensaje_whatsapp' => 'Hola Christian, vi la página y me interesa información sobre las máquinas Kangen.',
            'ciudad'           => 'Tepic, Nayarit',
            'direccion'        => '',
            'horario'          => 'Lunes a sábado · 9:00 a 19:00',
            'hero_titulo'      => 'Agua Kangen® en Tepic, directo en tu casa',
            'hero_subtitulo'   => 'Conoce las máquinas ionizadoras de Enagic®, pide una demostración y recibe asesoría personalizada en Tepic y todo Nayarit.',
            'facebook'         => '',
            'instagram'        => '',
            'logo'             => '',
        ];
        foreach ($config as $clave => $valor) {
            $this->db->query('INSERT IGNORE INTO configuracion (clave, valor) VALUES (?, ?)', [$clave, $valor]);
        }

        if ($this->db->table('maquinas')->countAllResults() === 0) {
            $maquinas = [
                ['Leveluk K8', 'La más potente', '8 placas', 'k8.jpg',
                    'El modelo más avanzado de Enagic, con 8 placas de titanio recubiertas de platino.',
                    "Produce 5 tipos de agua de flujo continuo: Kangen Water®, Strong Kangen, Neutra, Beauty Water y Strong Acidic.\nPantalla táctil con guía por voz en varios idiomas.\nIdeal para familias grandes que usan el agua para beber, cocinar y limpiar."],
                ['Leveluk SD501', 'La más vendida', '7 placas', 'sd501dx.jpg',
                    'El modelo insignia de Enagic, con 7 placas de titanio recubiertas de platino.',
                    "Produce los 5 tipos de agua: Kangen Water®, Strong Kangen, Neutra, Beauty Water y Strong Acidic.\nEl equilibrio entre potencia y precio que eligen la mayoría de las familias."],
                ['Leveluk Super 501', 'Alto rendimiento', '12 placas', 'super501.jpg',
                    'Máquina de 12 placas para quienes necesitan gran volumen de agua.',
                    "Pensada para negocios, consultorios, restaurantes o familias numerosas.\nMayor capacidad de producción en todos los tipos de agua."],
                ['Leveluk JRIV', 'Para empezar', '4 placas', 'jr4.jpg',
                    'Modelo compacto de 4 placas, ideal para 1 o 2 personas.',
                    "La forma más accesible de empezar a tomar agua Kangen®.\nDiseño compacto que cabe en cualquier cocina."],
                ['Anespa DX', 'Para tu baño', 'Spa mineral', 'anespa.jpg',
                    'Sistema de agua mineral para la regadera y la tina.',
                    "Convierte la ducha diaria en un baño de agua mineral tipo spa.\nComplemento ideal para las máquinas Leveluk."],
            ];
            foreach ($maquinas as $i => [$nombre, $etiqueta, $placas, $img, $resumen, $desc]) {
                $this->db->table('maquinas')->insert([
                    'nombre' => $nombre, 'etiqueta' => $etiqueta, 'placas' => $placas,
                    'imagen' => 'uploads/maquinas/' . $img, 'resumen' => $resumen,
                    'descripcion' => $desc, 'orden' => $i + 1, 'activo' => 1, 'created_at' => $now,
                ]);
            }
        }

        if ($this->db->table('promociones')->countAllResults() === 0) {
            $this->db->table('promociones')->insert([
                'titulo'       => 'Demostración gratuita a domicilio',
                'descripcion'  => 'Agenda una prueba de agua en tu casa u oficina en Tepic, sin compromiso. Te mostramos los 5 tipos de agua y cómo se usan.',
                'precio_texto' => 'Sin costo',
                'orden'        => 1,
                'activo'       => 1,
                'created_at'   => $now,
            ]);
        }
    }
}
