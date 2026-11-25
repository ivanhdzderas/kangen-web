<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Entrar · Panel Kangen</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>?v=1">
</head>
<body class="login-body">
    <form class="login card" method="post" action="<?= site_url('admin/login') ?>">
        <?= csrf_field() ?>
        <div class="login-logo">💧</div>
        <h1>Panel Kangen</h1>
        <p class="muted">Administra videos, promociones y máquinas.</p>
        <?php if (session('error')): ?><div class="alert err"><?= esc(session('error')) ?></div><?php endif ?>
        <label>Usuario<input name="usuario" required autofocus autocomplete="username" value="<?= esc(old('usuario')) ?>"></label>
        <label>Contraseña<input name="password" type="password" required autocomplete="current-password"></label>
        <button class="btn btn-block" type="submit">Entrar</button>
        <a class="muted small" href="<?= base_url('/') ?>">← Volver a la página</a>
    </form>
</body>
</html>
