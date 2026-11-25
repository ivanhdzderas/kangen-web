<?= $this->extend('admin/layout') ?>
<?= $this->section('titulo') ?>Configuración<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<?php
$errs = (array) session('errores');
$v    = static fn (string $c) => esc(old($c, $cfg[$c] ?? ''));
$campo = static function (string $nombre, string $label, string $ayuda = '', string $tipo = 'text') use ($v, $errs) {
    $err = $errs[$nombre] ?? null;
    $html = '<div class="field' . ($err ? ' has-err' : '') . '"><label for="c_' . $nombre . '">' . esc($label) . '</label>';
    $html .= $tipo === 'textarea'
        ? '<textarea id="c_' . $nombre . '" name="' . $nombre . '" rows="3">' . $v($nombre) . '</textarea>'
        : '<input id="c_' . $nombre . '" name="' . $nombre . '" type="' . $tipo . '" value="' . $v($nombre) . '">';
    if ($ayuda) $html .= '<small class="muted">' . esc($ayuda) . '</small>';
    if ($err) $html .= '<small class="err-txt">' . esc($err) . '</small>';
    return $html . '</div>';
};
?>

<div class="head"><h1>Configuración</h1></div>

<form class="card form" method="post" action="<?= site_url('admin/configuracion') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <h2>WhatsApp y contacto</h2>
    <div class="grid2">
        <?= $campo('whatsapp', 'Número de WhatsApp *', 'A 10 dígitos, ej.: 311 123 4567. Todos los botones de la página usan este número.', 'tel') ?>
        <?= $campo('distribuidor', 'Nombre del distribuidor') ?>
    </div>
    <?= $campo('mensaje_whatsapp', 'Mensaje que se escribe solo al dar clic en WhatsApp', '', 'textarea') ?>
    <div class="grid2">
        <?= $campo('ciudad', 'Ciudad') ?>
        <?= $campo('horario', 'Horario') ?>
    </div>
    <?= $campo('direccion', 'Dirección (opcional)') ?>
    <div class="grid2">
        <?= $campo('facebook', 'Facebook (link, opcional)', '', 'url') ?>
        <?= $campo('instagram', 'Instagram (link, opcional)', '', 'url') ?>
    </div>

    <h2>Textos de la portada</h2>
    <?= $campo('nombre_negocio', 'Nombre del negocio *') ?>
    <?= $campo('hero_titulo', 'Título principal') ?>
    <?= $campo('hero_subtitulo', 'Subtítulo', '', 'textarea') ?>

    <h2>Sección "¿Qué es el agua Kangen?"</h2>
    <p class="muted small">Si dejas un campo vacío se usa el texto original.</p>
    <div class="grid2">
        <?= $campo('agua_kicker', 'Encabezado pequeño') ?>
        <?= $campo('agua_titulo', 'Título') ?>
    </div>
    <?= $campo('agua_texto', 'Texto de explicación', 'Puedes usar saltos de línea.', 'textarea') ?>

    <h3>Uso de cada tipo de agua</h3>
    <?php foreach (['Strong Kangen (pH 11.0)', 'Kangen Water® (pH 8.5 – 9.5)', 'Agua Neutra (pH 7.0)', 'Beauty Water (pH 4.0 – 6.0)', 'Strong Acidic (pH 2.5)'] as $i => $tipo): ?>
        <?= $campo('agua_tipo' . ($i + 1) . '_uso', $tipo) ?>
    <?php endforeach ?>

    <h3>Datos destacados</h3>
    <?php for ($i = 1; $i <= 3; $i++): ?>
    <div class="grid2">
        <?= $campo("agua_dato{$i}_titulo", "Dato {$i}: título") ?>
        <?= $campo("agua_dato{$i}_texto", "Dato {$i}: texto") ?>
    </div>
    <?php endfor ?>

    <h2>Logo</h2>
    <div class="field">
        <?php if (! empty($cfg['logo'])): ?>
            <div class="img-actual"><img src="<?= esc(img_url($cfg['logo'])) ?>" alt="Logo"><label class="small"><input type="checkbox" name="quitar_logo" value="1"> Quitar logo</label></div>
        <?php endif ?>
        <input type="file" name="logo" accept="image/*">
        <small class="muted">Si no subes logo se muestra el texto "Kangen Water®". PNG con fondo transparente recomendado, máximo 2 MB.</small>
        <?php if (isset($errs['logo'])): ?><small class="err-txt"><?= esc($errs['logo']) ?></small><?php endif ?>
    </div>

    <div class="form-actions"><button class="btn" type="submit">Guardar configuración</button></div>
</form>

<form class="card form" method="post" action="<?= site_url('admin/configuracion/password') ?>">
    <?= csrf_field() ?>
    <h2>Cambiar contraseña</h2>
    <div class="grid3">
        <div class="field"><label>Contraseña actual<input type="password" name="actual" required autocomplete="current-password"></label></div>
        <div class="field"><label>Nueva contraseña<input type="password" name="nueva" required minlength="8" autocomplete="new-password"></label></div>
        <div class="field"><label>Confirmar nueva<input type="password" name="confirmar" required minlength="8" autocomplete="new-password"></label></div>
    </div>
    <div class="form-actions"><button class="btn btn-sec" type="submit">Cambiar contraseña</button></div>
</form>

<?= $this->endSection() ?>
