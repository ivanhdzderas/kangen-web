<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/login');
    }

    public function intentar()
    {
        if (! service('throttler')->check('login-' . md5((string) $this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->back()->withInput()->with('error', 'Demasiados intentos. Espera un minuto.');
        }

        $usuario  = trim((string) $this->request->getPost('usuario'));
        $password = (string) $this->request->getPost('password');
        $user     = (new UsuarioModel())->where('usuario', $usuario)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Usuario o contraseña incorrectos.');
        }

        session()->regenerate(true);
        session()->set(['admin_id' => $user['id'], 'admin_nombre' => $user['nombre']]);

        return redirect()->to(site_url('admin'));
    }

    public function salir()
    {
        session()->destroy();

        return redirect()->to(site_url('admin/login'));
    }
}
