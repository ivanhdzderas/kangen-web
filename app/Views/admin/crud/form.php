<?= $this->extend('admin/layout') ?>
<?= $this->section('titulo') ?><?= esc($titulo) ?><?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<?php
$id     = $fila['id'] ?? null;
$action = site_url("admin/{$slug}/guardar" . ($id ? "/{$id}" : ''));
$errs   = (array) session('errores');
// Con errores, se recuperan los valores escritos; sin errores, los guardados.
$val = static fn (string $c) => session('errores') ? old($c, $fila[$c] ?? '') : ($fila[$c] ?? '');
?>

<div class="head">
    <h1><?= $id ? 'Editar' : 'Agregar' ?> <?= esc($singular) ?></h1>
    <a class="btn btn-sec" href="<?= site_url("admin/{$slug}") ?>">← Volver</a>
</div>

<form class="card form" method="post" action="<?= $action ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php foreach ($campos as $nombre => $c): $v = $val($nombre); $err = $errs[$nombre] ?? null; ?>
        <div class="field <?= $err ? 'has-err' : '' ?> <?= $c['tipo'] === 'check' ? 'field-check' : '' ?>">
            <?php if ($c['tipo'] === 'check'): ?>
                <label><input type="checkbox" name="<?= $nombre ?>" value="1" <?= $v ? 'checked' : '' ?>> <?= esc($c['label']) ?></label>
            <?php elseif ($c['tipo'] === 'image'): ?>
                <label><?= esc($c['label']) ?></label>
                <?php if (! empty($fila[$nombre])): ?>
                    <div class="img-actual">
                        <img src="<?= esc(img_url($fila[$nombre])) ?>" alt="">
                        <label class="small"><input type="checkbox" name="quitar_<?= $nombre ?>" value="1"> Quitar imagen</label>
                    </div>
                <?php endif ?>
                <input type="file" name="<?= $nombre ?>" accept="image/*">
                <small class="muted">JPG, PNG o WEBP, máximo 5 MB.</small>
            <?php else: ?>
                <label for="f_<?= $nombre ?>"><?= esc($c['label']) ?><?= ! empty($c['req']) ? ' *' : '' ?></label>
                <?php if ($c['tipo'] === 'textarea'): ?>
                    <textarea id="f_<?= $nombre ?>" name="<?= $nombre ?>" rows="5"><?= esc($v) ?></textarea>
                <?php else: ?>
                    <input id="f_<?= $nombre ?>" name="<?= $nombre ?>" value="<?= esc($v) ?>"
                        type="<?= ['url' => 'url', 'number' => 'number', 'date' => 'date'][$c['tipo']] ?? 'text' ?>"
                        <?= ! empty($c['req']) ? 'required' : '' ?>>
                <?php endif ?>
            <?php endif ?>
            <?php if (! empty($c['ayuda'])): ?><small class="muted"><?= esc($c['ayuda']) ?></small><?php endif ?>
            <?php if ($err): ?><small class="err-txt"><?= esc($err) ?></small><?php endif ?>
        </div>
    <?php endforeach ?>

    <?php if ($slug === 'videos'): ?>
        <div id="preview" class="preview" hidden><small class="muted">Vista previa</small><div class="video-frame"></div></div>
        <script>
        (() => {
            const input = document.getElementById('f_url'), box = document.getElementById('preview'), frame = box.querySelector('.video-frame');
            const show = () => {
                const u = input.value.trim();
                const yt = u.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
                let src = null;
                if (yt) src = 'https://www.youtube-nocookie.com/embed/' + yt[1];
                else if (/^https?:\/\/(www\.|m\.|web\.)?(facebook\.com|fb\.watch)\//i.test(u)) src = 'https://www.facebook.com/plugins/video.php?show_text=false&href=' + encodeURIComponent(u);
                box.hidden = !src;
                if (src && frame.dataset.src !== src) { frame.dataset.src = src; frame.innerHTML = '<iframe src="' + src + '" allowfullscreen></iframe>'; }
            };
            input.addEventListener('input', show); show();
        })();
        </script>
    <?php endif ?>

    <div class="form-actions">
        <button class="btn" type="submit">Guardar</button>
        <a class="btn btn-sec" href="<?= site_url("admin/{$slug}") ?>">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
