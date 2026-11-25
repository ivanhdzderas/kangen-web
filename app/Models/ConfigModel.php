<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfigModel extends Model
{
    protected $table         = 'configuracion';
    protected $primaryKey    = 'clave';
    protected $allowedFields = ['clave', 'valor'];

    /** Textos editables de la sección "¿Qué es el agua Kangen?"; se usan cuando la clave no existe o está vacía. */
    public const TEXTOS_AGUA = [
        'agua_kicker'        => '¿Qué es el agua Kangen®?',
        'agua_titulo'        => 'Un agua para cada uso de tu hogar',
        'agua_texto'         => 'Las máquinas Kangen® de la empresa japonesa Enagic® filtran el agua de tu llave y, mediante electrólisis con placas de titanio recubiertas de platino, la separan en distintos tipos de agua según su pH. Así, con una sola máquina tienes agua para beber, cocinar, limpiar y para tu cuidado personal.',
        'agua_tipo1_uso'     => 'Limpieza profunda: desengrasa y ayuda a lavar frutas y verduras.',
        'agua_tipo2_uso'     => 'Para beber y cocinar todos los días. Café, té, sopas y arroz con mejor sabor.',
        'agua_tipo3_uso'     => 'Agua filtrada, ideal para tomar medicamentos y preparar alimentos de bebé.',
        'agua_tipo4_uso'     => 'Para el cuidado de piel y cabello, y para regar plantas.',
        'agua_tipo5_uso'     => 'Para limpiar y sanitizar superficies, tablas de cocina y utensilios.',
        'agua_dato1_titulo'  => 'Japón',
        'agua_dato1_texto'   => 'Enagic® fabrica estas máquinas desde 1974',
        'agua_dato2_titulo'  => 'Platino y titanio',
        'agua_dato2_texto'   => 'Placas de electrólisis de alta durabilidad',
        'agua_dato3_titulo'  => '5 tipos de agua',
        'agua_dato3_texto'   => 'Desde pH 2.5 hasta 11.0 con un botón',
    ];

    public function todo(): array
    {
        $cfg = array_column($this->findAll(), 'valor', 'clave');
        foreach (self::TEXTOS_AGUA as $clave => $defecto) {
            if (trim((string) ($cfg[$clave] ?? '')) === '') {
                $cfg[$clave] = $defecto;
            }
        }

        return $cfg;
    }

    public function guardar(string $clave, ?string $valor): void
    {
        $this->db->query('REPLACE INTO configuracion (clave, valor) VALUES (?, ?)', [$clave, $valor]);
    }
}
