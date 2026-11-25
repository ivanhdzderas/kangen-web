<?= $this->extend('admin/layout') ?>
<?= $this->section('titulo') ?>Contactos<?= $this->endSection() ?>
<?= $this->section('contenido') ?>

<div class="head"><h1>Contactos</h1></div>
<p class="muted">Personas que llenaron el formulario de la página. Además de abrirles WhatsApp, sus datos quedan guardados aquí.</p>

<?php if (! $contactos): ?>
    <div class="card empty"><p>Aún no hay contactos.</p></div>
<?php else: ?>
<div class="card table-wrap">
    <table>
        <thead><tr><th>Nombre</th><th>Interés</th><th>Mensaje</th><th>Fecha</th><th>Atendido</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($contactos as $c): ?>
            <tr class="<?= $c['atendido'] ? 'off' : '' ?>">
                <td><b><?= esc($c['nombre']) ?></b><br><span class="muted small"><?= esc($c['telefono']) ?></span></td>
                <td><?= esc($c['interes']) ?></td>
                <td class="small"><?= nl2br(esc($c['mensaje'])) ?></td>
                <td class="small"><?= esc(date('d/m/Y H:i', strtotime($c['created_at']))) ?></td>
                <td>
                    <form method="post" action="<?= site_url("admin/contactos/atendido/{$c['id']}") ?>">
                        <?= csrf_field() ?>
                        <button class="switch <?= $c['atendido'] ? 'on' : '' ?>" title="Marcar como atendido"><span></span></button>
                    </form>
                </td>
                <td class="acciones">
                    <?php if ($c['telefono']): ?>
                        <a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="<?= esc(wa_link($c['telefono'], "Hola {$c['nombre']}, te escribo de Kangen Water Tepic.")) ?>">WhatsApp</a>
                    <?php endif ?>
                    <form method="post" action="<?= site_url("admin/contactos/eliminar/{$c['id']}") ?>" data-confirm="¿Eliminar este contacto?">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif ?>

<?= $this->endSection() ?>
