<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfigModel;
use App\Models\ContactoModel;
use App\Models\MaquinaModel;
use App\Models\PromocionModel;
use App\Models\VideoModel;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('admin/dashboard', [
            'cfg'        => (new ConfigModel())->todo(),
            'nVideos'    => (new VideoModel())->where('activo', 1)->countAllResults(),
            'nPromos'    => count((new PromocionModel())->vigentes()),
            'nMaquinas'  => (new MaquinaModel())->where('activo', 1)->countAllResults(),
            'pendientes' => (new ContactoModel())->where('atendido', 0)->orderBy('id', 'DESC')->findAll(5),
            'nPend'      => (new ContactoModel())->where('atendido', 0)->countAllResults(),
        ]);
    }
}
