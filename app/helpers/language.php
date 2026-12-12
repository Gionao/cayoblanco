<?php
declare(strict_types=1);

function app_config(): array
{
    return $GLOBALS['app_config'];
}

function supported_locales(): array
{
    return array_keys(app_config()['locales']);
}

function is_supported_locale(string $locale): bool
{
    return array_key_exists($locale, app_config()['locales']);
}

function locale_label(string $locale): string
{
    if (!is_supported_locale($locale)) {
        throw new InvalidArgumentException('Lingua non supportata.');
    }

    return app_config()['locales'][$locale];
}

function load_page_data(string $locale, string $page): array
{
    if (!is_supported_locale($locale)) {
        throw new InvalidArgumentException('Lingua non supportata.');
    }

    if (!array_key_exists($page, app_config()['pages'])) {
        throw new InvalidArgumentException('Pagina non supportata.');
    }

    $dataPath = APP_ROOT . '/app/data/' . $locale . '/' . $page . '.php';
    if (!is_file($dataPath)) {
        throw new RuntimeException('Dati della pagina non disponibili per la lingua richiesta.');
    }

    $data = require $dataPath;
    if (!is_array($data)) {
        throw new RuntimeException('Il file dati deve restituire un array.');
    }

    return $data;
}
