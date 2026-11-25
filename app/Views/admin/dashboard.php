<?= $this->extend('admin/layout') ?>
<?= $this->section('titulo') ?>Inicio<?= $this->endSection() ?>
<?= $this->section('contenido') ?>

<h1>Hola, <?= esc(explode(' ', (string) session('admin_nombre'))[0]) ?> 👋</h1>
<p class="muted">Desde aquí controlas lo que aparece en tu página.</p>

<?php if (empty($cfg['whatsapp'])): ?>
<div class="alert warn">
    <b>Falta tu número de WhatsApp.</b> Mientras no lo captures, los botones de WhatsApp no funcionarán.
    <a href="<?= site_url('admin/configuracion') ?>">Capturarlo ahora →</a>
</div>
<?php endif ?>

<div class="stats">
    <a class="stat" href="<?= site_url('admin/videos') ?>"><b><?= $nVideos ?></b><span>Videos publicados</span></a>
    <a class="stat" href="<?= site_url('admin/promociones') ?>"><b><?= $nPromos ?></b><span>Promociones vigentes</span></a>
    <a class="stat" href="<?= site_url('admin/maquinas') ?>"><b><?= $nMaquinas ?></b><span>Máquinas visibles</span></a>
    <a class="stat <?= $nPend ? 'hot' : '' ?>" href="<?= site_url('admin/contactos') ?>"><b><?= $nPend ?></b><span>Contactos por atender</span></a>
</div>

<div class="quick">
    <a class="btn" href="<?= site_url('admin/videos/nuevo') ?>">+ Agregar video</a>
    <a class="btn btn-sec" href="<?= site_url('admin/promociones/nuevo') ?>">+ Nueva promoción</a>
</div>

<?php if ($pendientes): ?>
<h2>Últimos contactos</h2>
<div class="card table-wrap">
    <table>
        <thead><tr><th>Nombre</th><th>Interés</th><th>Fecha</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($pendientes as $c): ?>
            <tr>
                <td><b><?= esc($c['nombre']) ?></b><br><span class="muted small"><?= esc($c['telefono']) ?></span></td>
                <td><?= esc($c['interes']) ?></td>
                <td class="small"><?= esc(date('d/m/Y H:i', strtotime($c['created_at']))) ?></td>
                <td><?php if ($c['telefono']): ?><a class="btn btn-sm btn-wa" target="_blank" href="<?= esc(wa_link($c['telefono'], "Hola {$c['nombre']}, te escribo de Kangen Water Tepic.")) ?>">WhatsApp</a><?php endif ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>

<?= $this->endSection() ?>
