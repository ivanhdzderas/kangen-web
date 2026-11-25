<?php $actual = service('uri')->getSegment(2) ?: 'inicio'; ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= esc($this->renderSection('titulo')) ?> · Panel Kangen</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><path d='M16 2C16 2 5 14 5 21a11 11 0 0 0 22 0C27 14 16 2 16 2z' fill='%230a7fd1'/></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>?v=1">
</head>
<body>
<div class="app">
    <aside class="side">
        <a class="side-brand" href="<?= site_url('admin') ?>">💧 <b>Panel Kangen</b></a>
        <nav>
            <?php foreach ([
                'inicio'        => ['admin', 'Inicio'],
                'videos'        => ['admin/videos', 'Videos'],
                'promociones'   => ['admin/promociones', 'Promociones'],
                'maquinas'      => ['admin/maquinas', 'Máquinas'],
                'contactos'     => ['admin/contactos', 'Contactos'],
                'configuracion' => ['admin/configuracion', 'Configuración'],
            ] as $k => [$url, $txt]): ?>
                <a href="<?= site_url($url) ?>" class="<?= $actual === $k ? 'on' : '' ?>"><?= $txt ?></a>
            <?php endforeach ?>
        </nav>
        <div class="side-foot">
            <a href="<?= base_url('/') ?>" target="_blank">Ver página ↗</a>
            <a href="<?= site_url('admin/salir') ?>">Cerrar sesión</a>
        </div>
    </aside>
    <main class="main">
        <?php if (session('ok')): ?><div class="alert ok"><?= esc(session('ok')) ?></div><?php endif ?>
        <?php if (session('error')): ?><div class="alert err"><?= esc(session('error')) ?></div><?php endif ?>
        <?php if (session('errores')): ?>
            <div class="alert err"><?php foreach ((array) session('errores') as $err): ?><div><?= esc($err) ?></div><?php endforeach ?></div>
        <?php endif ?>
        <?= $this->renderSection('contenido') ?>
    </main>
</div>
<script>
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirm)) e.preventDefault();
}));
</script>
</body>
</html>
