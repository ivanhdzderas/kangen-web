<?php
/** @var array $cfg @var array $maquinas @var array $promos @var array $videos */
$e        = static fn ($s) => esc((string) $s);
$negocio  = $cfg['nombre_negocio'] ?? 'Kangen Water® Tepic';
$tieneWa  = ! empty($cfg['whatsapp']);
$wa       = $tieneWa ? wa_link($cfg['whatsapp'], $cfg['mensaje_whatsapp'] ?? '') : '#contacto';
$waAttrs  = $tieneWa ? 'target="_blank" rel="noopener"' : '';
$waModelo = static fn (string $modelo) => $tieneWa
    ? wa_link($cfg['whatsapp'], "Hola, me interesa información y precio de la {$modelo}.")
    : '#contacto';
$logo     = img_url($cfg['logo'] ?? '');
$tipos    = [
    ['Strong Kangen', '11.0', 'alc3', $cfg['agua_tipo1_uso']],
    ['Kangen Water®', '8.5 – 9.5', 'alc2', $cfg['agua_tipo2_uso']],
    ['Agua Neutra', '7.0', 'neu', $cfg['agua_tipo3_uso']],
    ['Beauty Water', '4.0 – 6.0', 'aci1', $cfg['agua_tipo4_uso']],
    ['Strong Acidic', '2.5', 'aci2', $cfg['agua_tipo5_uso']],
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($negocio) ?> · Máquinas Kangen en <?= $e($cfg['ciudad'] ?? 'Tepic, Nayarit') ?></title>
    <meta name="description" content="<?= $e($cfg['hero_subtitulo'] ?? '') ?>">
    <meta property="og:title" content="<?= $e($negocio) ?>">
    <meta property="og:description" content="<?= $e($cfg['hero_subtitulo'] ?? '') ?>">
    <?php if ($maquinas): ?><meta property="og:image" content="<?= $e(img_url($maquinas[0]['imagen'])) ?>"><?php endif ?>
    <meta name="theme-color" content="#0a4d8c">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><path d='M16 2C16 2 5 14 5 21a11 11 0 0 0 22 0C27 14 16 2 16 2z' fill='%230a7fd1'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/site.css') ?>?v=1">
</head>
<body>

<header class="nav" id="top">
    <div class="wrap nav-in">
        <a href="#top" class="brand">
            <?php if ($logo): ?>
                <img src="<?= $e($logo) ?>" alt="<?= $e($negocio) ?>">
            <?php else: ?>
                <span class="brand-drop" aria-hidden="true"></span>
                <span class="brand-txt"><b>Kangen Water®</b><small><?= $e($cfg['ciudad'] ?? 'Tepic, Nayarit') ?></small></span>
            <?php endif ?>
        </a>
        <button class="nav-toggle" aria-label="Abrir menú" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav class="nav-links">
            <a href="#agua">El agua</a>
            <a href="#maquinas">Máquinas</a>
            <?php if ($videos): ?><a href="#videos">Videos</a><?php endif ?>
            <?php if ($promos): ?><a href="#promociones">Promociones</a><?php endif ?>
            <a href="#contacto">Contacto</a>
            <a href="<?= $e($wa) ?>" <?= $waAttrs ?> class="btn btn-wa btn-sm"><?= view('partials/icono_wa') ?> WhatsApp</a>
        </nav>
    </div>
</header>

<main>
    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <span class="bubble b1"></span><span class="bubble b2"></span><span class="bubble b3"></span><span class="bubble b4"></span><span class="bubble b5"></span>
        </div>
        <div class="wrap hero-in">
            <div class="hero-txt">
                <span class="pill">Distribuidor independiente Enagic® · <?= $e($cfg['ciudad'] ?? 'Tepic, Nayarit') ?></span>
                <h1><?= $e($cfg['hero_titulo'] ?? '') ?></h1>
                <p><?= $e($cfg['hero_subtitulo'] ?? '') ?></p>
                <div class="hero-cta">
                    <a href="<?= $e($wa) ?>" <?= $waAttrs ?> class="btn btn-wa"><?= view('partials/icono_wa') ?> Escríbeme por WhatsApp</a>
                    <a href="#maquinas" class="btn btn-ghost">Ver máquinas</a>
                </div>
                <ul class="hero-points">
                    <li>Demostración en tu casa</li>
                    <li>Asesoría personalizada</li>
                    <li>Seguimiento después de la compra</li>
                </ul>
            </div>
            <?php if ($maquinas): ?>
            <div class="hero-img">
                <div class="hero-ring"></div>
                <img src="<?= $e(img_url($maquinas[0]['imagen'])) ?>" alt="<?= $e($maquinas[0]['nombre']) ?>">
            </div>
            <?php endif ?>
        </div>
        <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,40 C240,90 480,0 720,30 C960,60 1200,10 1440,45 L1440,90 L0,90 Z"/></svg>
    </section>

    <!-- QUÉ ES -->
    <section class="sec" id="agua">
        <div class="wrap">
            <div class="sec-head">
                <span class="kicker"><?= $e($cfg['agua_kicker']) ?></span>
                <h2><?= $e($cfg['agua_titulo']) ?></h2>
                <p><?= nl2br($e($cfg['agua_texto'])) ?></p>
            </div>

            <div class="tipos">
                <?php foreach ($tipos as [$nombre, $ph, $cls, $uso]): ?>
                <article class="tipo <?= $cls ?>">
                    <div class="tipo-ph"><small>pH</small><?= $ph ?></div>
                    <h3><?= $nombre ?></h3>
                    <p><?= $e($uso) ?></p>
                </article>
                <?php endforeach ?>
            </div>

            <div class="facts">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                <div><b><?= $e($cfg["agua_dato{$i}_titulo"]) ?></b><span><?= $e($cfg["agua_dato{$i}_texto"]) ?></span></div>
                <?php endfor ?>
            </div>
        </div>
    </section>

    <!-- MÁQUINAS -->
    <section class="sec sec-alt" id="maquinas">
        <div class="wrap">
            <div class="sec-head">
                <span class="kicker">Modelos</span>
                <h2>Encuentra la máquina ideal para tu familia</h2>
                <p>Te ayudo a elegir el modelo según cuántas personas son en casa y para qué quieres usar el agua. Pregunta por precios y planes de pago.</p>
            </div>
            <div class="maquinas">
                <?php foreach ($maquinas as $m): ?>
                <article class="maq">
                    <div class="maq-img">
                        <?php if ($m['etiqueta']): ?><span class="tag"><?= $e($m['etiqueta']) ?></span><?php endif ?>
                        <?php if ($m['imagen']): ?><img src="<?= $e(img_url($m['imagen'])) ?>" alt="<?= $e($m['nombre']) ?>" loading="lazy"><?php endif ?>
                    </div>
                    <div class="maq-body">
                        <div class="maq-top">
                            <h3><?= $e($m['nombre']) ?></h3>
                            <?php if ($m['placas']): ?><span class="placas"><?= $e($m['placas']) ?></span><?php endif ?>
                        </div>
                        <?php if ($m['resumen']): ?><p><?= $e($m['resumen']) ?></p><?php endif ?>
                        <?php $lineas = array_filter(array_map('trim', explode("\n", (string) $m['descripcion']))); ?>
                        <?php if ($lineas): ?>
                        <ul class="check">
                            <?php foreach ($lineas as $l): ?><li><?= $e($l) ?></li><?php endforeach ?>
                        </ul>
                        <?php endif ?>
                        <a href="<?= $e($waModelo($m['nombre'])) ?>" <?= $waAttrs ?> class="btn btn-primary btn-block">Pedir precio e información</a>
                    </div>
                </article>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <!-- VIDEOS -->
    <?php if ($videos): ?>
    <section class="sec" id="videos">
        <div class="wrap">
            <div class="sec-head">
                <span class="kicker">Videos</span>
                <h2>Mira cómo funciona</h2>
                <p>Demostraciones, pruebas de pH y testimonios.</p>
            </div>
            <div class="videos">
                <?php foreach ($videos as $v): $emb = $v['embed']; ?>
                <article class="video<?= $v['destacado'] ? ' destacado' : '' ?>">
                    <div class="video-frame<?= $emb['vertical'] ? ' vertical' : '' ?>">
                        <?php if ($emb['tipo'] === 'youtube'): ?>
                            <button class="yt-lite" data-src="<?= $e($emb['src']) ?>&autoplay=1" aria-label="Reproducir: <?= $e($v['titulo']) ?>">
                                <img src="<?= $e($emb['thumb']) ?>" alt="" loading="lazy">
                                <span class="play" aria-hidden="true"></span>
                            </button>
                        <?php else: ?>
                            <iframe src="<?= $e($emb['src']) ?>" title="<?= $e($v['titulo']) ?>" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>
                        <?php endif ?>
                    </div>
                    <div class="video-body">
                        <h3><?= $e($v['titulo']) ?></h3>
                        <?php if ($v['descripcion']): ?><p><?= nl2br($e($v['descripcion'])) ?></p><?php endif ?>
                    </div>
                </article>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <?php endif ?>

    <!-- PROMOCIONES -->
    <?php if ($promos): ?>
    <section class="sec sec-promo" id="promociones">
        <div class="wrap">
            <div class="sec-head light">
                <span class="kicker">Promociones</span>
                <h2>Aprovecha las promociones vigentes</h2>
            </div>
            <div class="promos">
                <?php foreach ($promos as $p): ?>
                <article class="promo">
                    <?php if ($p['imagen']): ?><img src="<?= $e(img_url($p['imagen'])) ?>" alt="<?= $e($p['titulo']) ?>" loading="lazy"><?php endif ?>
                    <div class="promo-body">
                        <?php if ($p['precio_texto']): ?><span class="promo-precio"><?= $e($p['precio_texto']) ?></span><?php endif ?>
                        <h3><?= $e($p['titulo']) ?></h3>
                        <?php if ($p['descripcion']): ?><p><?= nl2br($e($p['descripcion'])) ?></p><?php endif ?>
                        <?php if ($p['vigencia']): ?><small class="vig">Válida hasta el <?= $e(date('d/m/Y', strtotime($p['vigencia']))) ?></small><?php endif ?>
                        <a href="<?= $e($tieneWa ? wa_link($cfg['whatsapp'], "Hola, me interesa la promoción: {$p['titulo']}") : '#contacto') ?>" <?= $waAttrs ?> class="btn btn-wa btn-sm"><?= view('partials/icono_wa') ?> La quiero</a>
                    </div>
                </article>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <?php endif ?>

    <!-- CONTACTO -->
    <section class="sec" id="contacto">
        <div class="wrap contacto">
            <div class="contacto-info">
                <span class="kicker">Contacto</span>
                <h2>¿Quieres una demostración?</h2>
                <p>Déjame tus datos y te contesto por WhatsApp. Atiendo personalmente en <?= $e($cfg['ciudad'] ?? 'Tepic, Nayarit') ?>.</p>
                <div class="persona">
                    <div class="avatar" aria-hidden="true"><?= $e(mb_substr($cfg['distribuidor'] ?? 'C', 0, 1)) ?></div>
                    <div>
                        <b><?= $e($cfg['distribuidor'] ?? '') ?></b>
                        <span>Distribuidor independiente Kangen®</span>
                    </div>
                </div>
                <ul class="datos">
                    <?php if ($tieneWa): ?><li><span>WhatsApp</span><a href="<?= $e($wa) ?>" target="_blank" rel="noopener"><?= $e(tel_bonito($cfg['whatsapp'])) ?></a></li><?php endif ?>
                    <?php if (! empty($cfg['direccion'])): ?><li><span>Dirección</span><?= $e($cfg['direccion']) ?></li><?php endif ?>
                    <?php if (! empty($cfg['horario'])): ?><li><span>Horario</span><?= $e($cfg['horario']) ?></li><?php endif ?>
                </ul>
                <div class="redes">
                    <?php if (! empty($cfg['facebook'])): ?><a href="<?= $e($cfg['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif ?>
                    <?php if (! empty($cfg['instagram'])): ?><a href="<?= $e($cfg['instagram']) ?>" target="_blank" rel="noopener">Instagram</a><?php endif ?>
                </div>
            </div>

            <form class="form card" method="post" action="<?= site_url('contacto') ?>">
                <?= csrf_field() ?>
                <?php if (session('ok')): ?><div class="alert ok"><?= $e(session('ok')) ?></div><?php endif ?>
                <?php if (session('error')): ?><div class="alert err"><?= $e(session('error')) ?></div><?php endif ?>
                <label>Tu nombre *<input name="nombre" required maxlength="120" value="<?= $e(old('nombre')) ?>" autocomplete="name"></label>
                <label>Tu teléfono<input name="telefono" type="tel" maxlength="30" value="<?= $e(old('telefono')) ?>" autocomplete="tel" placeholder="311 000 0000"></label>
                <label>¿Qué te interesa?
                    <select name="interes">
                        <option value="">Selecciona una opción</option>
                        <option>Una demostración en mi casa</option>
                        <?php foreach ($maquinas as $m): ?><option><?= $e($m['nombre']) ?></option><?php endforeach ?>
                        <?php foreach ($promos as $p): ?><option>Promoción: <?= $e($p['titulo']) ?></option><?php endforeach ?>
                        <option>Ser distribuidor</option>
                        <option>Otra cosa</option>
                    </select>
                </label>
                <label>Mensaje<textarea name="mensaje" rows="3" maxlength="1000"><?= $e(old('mensaje')) ?></textarea></label>
                <input type="text" name="sitio_web" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <button class="btn btn-wa btn-block" type="submit"><?= view('partials/icono_wa') ?> <?= $tieneWa ? 'Enviar por WhatsApp' : 'Enviar' ?></button>
                <small class="nota">Al enviar se abrirá WhatsApp con tu mensaje listo.</small>
            </form>
        </div>
    </section>
</main>

<footer class="foot">
    <div class="wrap foot-in">
        <div>
            <b><?= $e($negocio) ?></b>
            <p><?= $e($cfg['distribuidor'] ?? '') ?> · <?= $e($cfg['ciudad'] ?? '') ?></p>
        </div>
        <p class="legal">Kangen Water®, Kangen®, Leveluk®, Anespa® y Enagic® son marcas registradas de Enagic Co., Ltd. Este sitio es operado por un distribuidor independiente. La información es de carácter general y no sustituye la opinión de un profesional de la salud.</p>
        <p class="copy">© <?= date('Y') ?> <?= $e($negocio) ?></p>
    </div>
</footer>

<a href="<?= $e($wa) ?>" <?= $waAttrs ?> class="wa-float" aria-label="Escríbeme por WhatsApp"><?= view('partials/icono_wa') ?></a>

<script src="<?= base_url('js/site.js') ?>?v=1" defer></script>
</body>
</html>
