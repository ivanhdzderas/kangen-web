<?php

namespace App\Controllers\Admin;

use App\Models\VideoModel;

class Videos extends Crud
{
    protected string $slug       = 'videos';
    protected string $titulo     = 'Videos';
    protected string $singular   = 'video';
    protected string $modelClass = VideoModel::class;

    protected function campos(): array
    {
        return [
            'titulo'      => ['label' => 'Título', 'tipo' => 'text', 'req' => true],
            'url'         => ['label' => 'Link del video', 'tipo' => 'url', 'req' => true,
                'ayuda' => 'Copia el link desde YouTube (también Shorts) o Facebook (video o reel) y pégalo aquí.'],
            'descripcion' => ['label' => 'Descripción (opcional)', 'tipo' => 'textarea'],
            'destacado'   => ['label' => 'Destacado (aparece primero)', 'tipo' => 'check'],
            'orden'       => ['label' => 'Orden', 'tipo' => 'number', 'ayuda' => 'Número menor = aparece antes.'],
            'activo'      => ['label' => 'Visible en la página', 'tipo' => 'check'],
        ];
    }

    protected function columnas(): array
    {
        return ['titulo' => 'Título', 'url' => 'Link', 'destacado' => 'Destacado'];
    }

    public function guardar(?int $id = null)
    {
        $url = trim((string) $this->request->getPost('url'));
        if ($url !== '' && video_embed($url) === null) {
            return redirect()->back()->withInput()->with('errores', ['url' => 'Ese link no es de YouTube ni de Facebook. Copia el link directo del video.']);
        }

        return parent::guardar($id);
    }
}
