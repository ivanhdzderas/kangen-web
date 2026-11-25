<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactoModel;

class Contactos extends BaseController
{
    public function index()
    {
        return view('admin/contactos', [
            'contactos' => (new ContactoModel())->orderBy('atendido')->orderBy('id', 'DESC')->findAll(200),
        ]);
    }

    public function atendido(int $id)
    {
        $m = new ContactoModel();
        if ($c = $m->find($id)) {
            $m->update($id, ['atendido' => $c['atendido'] ? 0 : 1]);
        }

        return redirect()->back();
    }

    public function eliminar(int $id)
    {
        (new ContactoModel())->delete($id);

        return redirect()->to(site_url('admin/contactos'))->with('ok', 'Contacto eliminado.');
    }
}
