<?php

if (! function_exists('video_embed')) {
    /**
     * Convierte un link de YouTube o Facebook en datos para incrustarlo.
     * Devuelve ['tipo', 'src', 'thumb', 'vertical'] o null si el link no es reconocido.
     */
    function video_embed(string $url): ?array
    {
        $url = trim($url);

        // YouTube: watch?v=, youtu.be/, shorts/, embed/, live/
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return [
                'tipo'     => 'youtube',
                'src'      => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0',
                'thumb'    => 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg',
                'vertical' => str_contains($url, '/shorts/'),
            ];
        }

        // Facebook: videos, reels, watch, fb.watch
        if (preg_match('~^https?://(?:www\.|m\.|web\.)?(?:facebook\.com|fb\.watch)/~i', $url)) {
            return [
                'tipo'     => 'facebook',
                'src'      => 'https://www.facebook.com/plugins/video.php?show_text=false&href=' . rawurlencode($url),
                'thumb'    => null,
                'vertical' => str_contains($url, '/reel'),
            ];
        }

        return null;
    }
}

if (! function_exists('wa_link')) {
    /** Link de WhatsApp (wa.me) con mensaje. Agrega lada 52 si el número es de 10 dígitos. */
    function wa_link(?string $numero, string $mensaje = ''): string
    {
        $num = preg_replace('/\D/', '', (string) $numero);
        if (strlen($num) === 10) {
            $num = '52' . $num;
        }

        return 'https://wa.me/' . $num . ($mensaje !== '' ? '?text=' . rawurlencode($mensaje) : '');
    }
}

if (! function_exists('tel_bonito')) {
    /** 3111234567 -> 311 123 4567 */
    function tel_bonito(?string $numero): string
    {
        $num = preg_replace('/\D/', '', (string) $numero);
        if (strlen($num) === 12 && str_starts_with($num, '52')) {
            $num = substr($num, 2);
        }

        return strlen($num) === 10
            ? substr($num, 0, 3) . ' ' . substr($num, 3, 3) . ' ' . substr($num, 6)
            : (string) $numero;
    }
}

if (! function_exists('img_url')) {
    /** URL pública de una imagen guardada en public/ (o URL externa tal cual). */
    function img_url(?string $ruta): ?string
    {
        if (! $ruta) {
            return null;
        }

        return preg_match('~^https?://~', $ruta) ? $ruta : base_url($ruta);
    }
}
