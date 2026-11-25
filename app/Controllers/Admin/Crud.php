<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Model;

/**
 * CRUD genérico del panel. Cada sección define su modelo, campos y columnas;
 * las vistas admin/crud/index y admin/crud/form se arman con esas definiciones.
 */
abstract class Crud extends BaseController
{
    protected string $slug;        // ruta: admin/{slug}
    protected string $titulo;      // "Videos"
    protected string $singular;    // "video"
    protected string $modelClass;
    protected string $carpetaImg = 'uploads';

    /** nombre => ['label', 'tipo' (text|textarea|url|number|date|check|image), 'req' => bool, 'ayuda' => ''] */
    abstract protected function campos(): array;

    /** Columnas de la tabla del listado: campo => etiqueta */
    abstract protected function columnas(): array;

    protected function modelo(): Model
    {
        return new $this->modelClass();
    }

    /** Validaciones extra por sección. */
    protected function reglasExtra(): array
    {
        return [];
    }

    protected function base(): array
    {
        return ['slug' => $this->slug, 'titulo' => $this->titulo, 'singular' => $this->singular, 'campos' => $this->campos()];
    }

    public function index()
    {
        return view('admin/crud/index', $this->base() + [
            'filas'    => $this->modelo()->orderBy('orden')->orderBy('id', 'DESC')->findAll(),
            'columnas' => $this->columnas(),
        ]);
    }

    public function nuevo()
    {
        return view('admin/crud/form', $this->base() + ['fila' => ['activo' => 1, 'orden' => 0]]);
    }

    public function editar(int $id)
    {
        $fila = $this->modelo()->find($id) ?? throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('admin/crud/form', $this->base() + ['fila' => $fila]);
    }

    public function guardar(?int $id = null)
    {
        $modelo = $this->modelo();
        $actual = $id ? ($modelo->find($id) ?? throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound()) : null;

        $reglas = $this->reglasExtra();
        $datos  = [];
        foreach ($this->campos() as $nombre => $c) {
            $tipo = $c['tipo'];
            if ($tipo === 'image') {
                $reglas[$nombre] = "permit_empty|is_image[{$nombre}]|max_size[{$nombre},5120]|ext_in[{$nombre},jpg,jpeg,png,webp,gif]";
                continue;
            }
            if ($tipo === 'check') {
                $datos[$nombre] = $this->request->getPost($nombre) ? 1 : 0;
                continue;
            }
            $valor = trim((string) $this->request->getPost($nombre));
            $datos[$nombre] = $valor === '' ? null : $valor;

            $r = [empty($c['req']) ? 'permit_empty' : 'required'];
            if ($tipo === 'url') {
                $r[] = 'valid_url_strict[https,http]';
            } elseif ($tipo === 'number') {
                $r[] = 'integer';
            } elseif ($tipo === 'date') {
                $r[] = 'valid_date[Y-m-d]';
            }
            $reglas[$nombre] = ($reglas[$nombre] ?? '') ? $reglas[$nombre] . '|' . implode('|', $r) : implode('|', $r);
        }

        if (! $this->validate($reglas)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        foreach ($this->campos() as $nombre => $c) {
            if ($c['tipo'] !== 'image') {
                continue;
            }
            $file = $this->request->getFile($nombre);
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $dir    = FCPATH . $this->carpetaImg;
                is_dir($dir) || mkdir($dir, 0775, true);
                $nuevo  = $file->getRandomName();
                $file->move($dir, $nuevo);
                $datos[$nombre] = $this->carpetaImg . '/' . $nuevo;
                $this->borrarImagen($actual[$nombre] ?? null);
            } elseif ($this->request->getPost("quitar_{$nombre}")) {
                $datos[$nombre] = null;
                $this->borrarImagen($actual[$nombre] ?? null);
            }
        }

        $datos['orden'] ??= 0;
        $id ? $modelo->update($id, $datos) : $modelo->insert($datos);

        return redirect()->to(site_url("admin/{$this->slug}"))->with('ok', ucfirst($this->singular) . ' guardado correctamente.');
    }

    public function eliminar(int $id)
    {
        $fila = $this->modelo()->find($id);
        if ($fila) {
            foreach ($this->campos() as $nombre => $c) {
                if ($c['tipo'] === 'image') {
                    $this->borrarImagen($fila[$nombre] ?? null);
                }
            }
            $this->modelo()->delete($id);
        }

        return redirect()->to(site_url("admin/{$this->slug}"))->with('ok', ucfirst($this->singular) . ' eliminado.');
    }

    public function activo(int $id)
    {
        $fila = $this->modelo()->find($id);
        if ($fila) {
            $this->modelo()->update($id, ['activo' => $fila['activo'] ? 0 : 1]);
        }

        return redirect()->to(site_url("admin/{$this->slug}"));
    }

    private function borrarImagen(?string $ruta): void
    {
        // Solo borra archivos subidos dentro de public/uploads
        if ($ruta && str_starts_with($ruta, 'uploads/') && ! str_contains($ruta, '..') && is_file(FCPATH . $ruta)) {
            @unlink(FCPATH . $ruta);
        }
    }
}
