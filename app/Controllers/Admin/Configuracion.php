<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfigModel;
use App\Models\UsuarioModel;

class Configuracion extends BaseController
{
    private const CAMPOS = [
        'nombre_negocio', 'distribuidor', 'whatsapp', 'mensaje_whatsapp', 'ciudad',
        'direccion', 'horario', 'hero_titulo', 'hero_subtitulo', 'facebook', 'instagram',
    ];

    public function index()
    {
        return view('admin/configuracion', ['cfg' => (new ConfigModel())->todo()]);
    }

    public function guardar()
    {
        $reglas = [
            'nombre_negocio' => 'required|max_length[100]',
            'whatsapp'       => 'permit_empty|regex_match[/^[\d\s()+-]{10,20}$/]',
            'facebook'       => 'permit_empty|valid_url_strict[https,http]',
            'instagram'      => 'permit_empty|valid_url_strict[https,http]',
            'logo'           => 'permit_empty|is_image[logo]|max_size[logo,2048]|ext_in[logo,png,jpg,jpeg,webp,svg]',
            'agua_texto'     => 'permit_empty|max_length[2000]',
        ];
        foreach (array_keys(ConfigModel::TEXTOS_AGUA) as $c) {
            $reglas[$c] ??= 'permit_empty|max_length[300]';
        }
        $msgs = ['whatsapp' => ['regex_match' => 'Escribe el número a 10 dígitos, por ejemplo 311 123 4567.']];
        if (! $this->validate($reglas, $msgs)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $m = new ConfigModel();
        foreach ([...self::CAMPOS, ...array_keys(ConfigModel::TEXTOS_AGUA)] as $c) {
            $m->guardar($c, trim((string) $this->request->getPost($c)));
        }

        $actual = $m->todo()['logo'] ?? '';
        $logo   = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && ! $logo->hasMoved()) {
            $nombre = $logo->getRandomName();
            $logo->move(FCPATH . 'uploads', $nombre);
            $m->guardar('logo', 'uploads/' . $nombre);
            $this->borrar($actual);
        } elseif ($this->request->getPost('quitar_logo')) {
            $m->guardar('logo', '');
            $this->borrar($actual);
        }

        return redirect()->to(site_url('admin/configuracion'))->with('ok', 'Configuración guardada.');
    }

    public function password()
    {
        $reglas = [
            'actual'    => 'required',
            'nueva'     => 'required|min_length[8]',
            'confirmar' => 'required|matches[nueva]',
        ];
        $msgs = [
            'nueva'     => ['min_length' => 'La nueva contraseña debe tener al menos 8 caracteres.'],
            'confirmar' => ['matches' => 'La confirmación no coincide.'],
        ];
        if (! $this->validate($reglas, $msgs)) {
            return redirect()->back()->with('errores', $this->validator->getErrors());
        }

        $m    = new UsuarioModel();
        $user = $m->find(session('admin_id'));
        if (! $user || ! password_verify((string) $this->request->getPost('actual'), $user['password'])) {
            return redirect()->back()->with('errores', ['actual' => 'La contraseña actual no es correcta.']);
        }

        $m->update($user['id'], ['password' => password_hash((string) $this->request->getPost('nueva'), PASSWORD_DEFAULT)]);

        return redirect()->to(site_url('admin/configuracion'))->with('ok', 'Contraseña actualizada.');
    }

    private function borrar(?string $ruta): void
    {
        if ($ruta && str_starts_with($ruta, 'uploads/') && ! str_contains($ruta, '..') && is_file(FCPATH . $ruta)) {
            @unlink(FCPATH . $ruta);
        }
    }
}
