<?php

namespace App\Controllers;

use App\Models\ConfigModel;
use App\Models\ContactoModel;
use App\Models\MaquinaModel;
use App\Models\PromocionModel;
use App\Models\VideoModel;

class Home extends BaseController
{
    public function index()
    {
        $videos = [];
        foreach ((new VideoModel())->where('activo', 1)->orderBy('destacado', 'DESC')->orderBy('orden')->orderBy('id', 'DESC')->findAll() as $v) {
            if ($emb = video_embed($v['url'])) {
                $videos[] = $v + ['embed' => $emb];
            }
        }

        return view('home', [
            'cfg'      => (new ConfigModel())->todo(),
            'maquinas' => (new MaquinaModel())->where('activo', 1)->orderBy('orden')->findAll(),
            'promos'   => (new PromocionModel())->vigentes(),
            'videos'   => $videos,
        ]);
    }

    /** Guarda el contacto y redirige a WhatsApp con el mensaje armado. */
    public function contacto()
    {
        $reglas = [
            'nombre'   => 'required|max_length[120]',
            'telefono' => 'permit_empty|max_length[30]',
            'interes'  => 'permit_empty|max_length[120]',
            'mensaje'  => 'permit_empty|max_length[1000]',
        ];
        if (! $this->validate($reglas)) {
            return redirect()->to(site_url('/') . '#contacto')->withInput()->with('error', 'Escribe tu nombre para poder contactarte.');
        }

        $d = $this->validator->getValidated();
        // Campo trampa anti-spam: si viene lleno, es un bot.
        if ($this->request->getPost('sitio_web')) {
            return redirect()->to(site_url('/'));
        }

        // A real visitor sends one or two; more than 5 in 10 minutes from one IP is a bot filling the table
        if (! service('throttler')->check('contacto-' . md5((string) $this->request->getIPAddress()), 5, MINUTE * 10)) {
            return redirect()->to(site_url('/') . '#contacto')->with('ok', '¡Gracias! Ya recibimos tus datos.');
        }

        (new ContactoModel())->insert($d);

        $cfg   = (new ConfigModel())->todo();
        $texto = "Hola, soy {$d['nombre']}.";
        if (! empty($d['interes'])) {
            $texto .= " Me interesa: {$d['interes']}.";
        }
        if (! empty($d['mensaje'])) {
            $texto .= "\n" . $d['mensaje'];
        }
        if (! empty($d['telefono'])) {
            $texto .= "\nMi teléfono: {$d['telefono']}";
        }

        if (empty($cfg['whatsapp'])) {
            return redirect()->to(site_url('/') . '#contacto')->with('ok', '¡Gracias! Recibimos tus datos y te contactaremos pronto.');
        }

        return redirect()->to(wa_link($cfg['whatsapp'], $texto));
    }
}
