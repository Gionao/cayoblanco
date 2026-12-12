<?php
declare(strict_types=1);

function localized_url(string $locale, string $page = 'home'): string
{
    if (!is_supported_locale($locale)) {
        throw new InvalidArgumentException('Lingua non supportata.');
    }

    if (!array_key_exists($page, app_config()['pages'])) {
        throw new InvalidArgumentException('Pagina non supportata.');
    }

    $route = app_config()['pages'][$page];
    $slug = is_array($route) ? $route[$locale] : $route;
    $path = app_config()['base_path'] . '/' . $locale;
    if ($slug !== '') {
        $path .= '/' . trim($slug, '/');
    }

    return rtrim($path, '/') . '/';
}

function asset_url(string $assetPath): string
{
    $assetPath = ltrim($assetPath, '/');
    if ($assetPath === '' || str_contains($assetPath, '\\') || preg_match('~(?:^|/)\.\.?(/|$)~', $assetPath) === 1) {
        throw new InvalidArgumentException('Percorso asset non valido.');
    }

    return app_config()['base_path'] . '/' . $assetPath;
}

function absolute_site_url(string $path): ?string
{
    $origin = app_config()['canonical_origin'];
    if ($origin === '') {
        return null;
    }

    if ($path === '' || $path[0] !== '/' || str_contains($path, "\n") || str_contains($path, "\r")) {
        throw new InvalidArgumentException('Il percorso URL deve essere relativo alla root e non contenere newline.');
    }

    return $origin . $path;
}
