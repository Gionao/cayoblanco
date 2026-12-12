<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$locale = isset($routeLocale) && is_string($routeLocale) ? $routeLocale : 'it';
$page = isset($routePage) && is_string($routePage) ? $routePage : '';
if (!is_supported_locale($locale)) {
    $locale = 'it';
}
if ($page === '' || !array_key_exists($page, app_config()['pages'])) {
    render_not_found($locale);
    exit;
}
render_internal_page($locale, $page);
