<?php

if (! function_exists('img_url')) {
    /**
     * Devolve o URL da imagem com um parâmetro de versão baseado na data de
     * modificação do ficheiro, para que o browser não mostre uma cópia em cache
     * depois de a imagem ser substituída.
     */
    function img_url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $clean = ltrim(parse_url($path, PHP_URL_PATH) ?: $path, '/');
        $file = public_path($clean);

        if (is_file($file)) {
            return '/'.$clean.'?v='.filemtime($file);
        }

        return $path;
    }
}
