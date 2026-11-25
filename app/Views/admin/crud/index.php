<?= $this->extend('admin/layout') ?>
<?= $this->section('titulo') ?><?= esc($titulo) ?><?= $this->endSection() ?>
<?= $this->section('contenido') ?>

<div class="head">
    <h1><?= esc($titulo) ?></h1>
    <a class="btn" href="<?= site_url("admin/{$slug}/nuevo") ?>">+ Agregar <?= esc($singular) ?></a>
</div>

<?php if (! $filas): ?>
    <div class="card empty">
        <p>Todavía no hay <?= esc(mb_strtolower($titulo)) ?>.</p>
        <a class="btn" href="<?= site_url("admin/{$slug}/nuevo") ?>">Agregar el primero</a>
    </div>
<?php else: ?>
<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <?php foreach ($columnas as $label): ?><th><?= esc($label) ?></th><?php endforeach ?>
                <th>Orden</th><th>Visible</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($filas as $f): ?>
            <tr class="<?= $f['activo'] ? '' : 'off' ?>">
                <?php foreach ($columnas as $campo => $label): $tipo = $campos[$campo]['tipo'] ?? 'text'; $v = $f[$campo] ?? null; ?>
                    <td>
                        <?php if ($tipo === 'image'): ?>
                            <?php if ($v): ?><img class="thumb" src="<?= esc(img_url($v)) ?>" alt=""><?php else: ?><span class="thumb vacio"></span><?php endif ?>
                        <?php elseif ($campo === 'url' && ($emb = video_embed((string) $v))): ?>
                            <?php if ($emb['thumb']): ?><img class="thumb" src="<?= esc($emb['thumb']) ?>" alt=""><?php endif ?>
                            <span class="badge"><?= $emb['tipo'] === 'youtube' ? 'YouTube' : 'Facebook' ?></span>
                        <?php elseif ($tipo === 'check'): ?>
                            <?= $v ? '★' : '' ?>
                        <?php elseif ($tipo === 'date'): ?>
                            <?= $v ? esc(date('d/m/Y', strtotime($v))) . (strtotime($v) < strtotime('today') ? ' <span class="badge red">vencida</span>' : '') : '<span class="muted">Sin fecha</span>' ?>
                        <?php else: ?>
                            <?= esc(mb_strimwidth((string) $v, 0, 60, '…')) ?>
                        <?php endif ?>
                    </td>
                <?php endforeach ?>
                <td><?= (int) $f['orden'] ?></td>
                <td>
                    <form method="post" action="<?= site_url("admin/{$slug}/activo/{$f['id']}") ?>">
                        <?= csrf_field() ?>
                        <button class="switch <?= $f['activo'] ? 'on' : '' ?>" title="Mostrar / ocultar"><span></span></button>
                    </form>
                </td>
                <td class="acciones">
                    <a class="btn btn-sm btn-sec" href="<?= site_url("admin/{$slug}/editar/{$f['id']}") ?>">Editar</a>
                    <form method="post" action="<?= site_url("admin/{$slug}/eliminar/{$f['id']}") ?>" data-confirm="¿Eliminar este registro? No se puede deshacer.">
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
