<?php
declare(strict_types=1);

$rawBasePath = getenv('APP_BASE_PATH');
$rawBasePath = is_string($rawBasePath) ? trim($rawBasePath) : '';
$basePath = '';

if ($rawBasePath !== '' && $rawBasePath !== '/') {
    if ($rawBasePath[0] !== '/' || str_contains($rawBasePath, '\\') || strpbrk($rawBasePath, "?#\r\n\t ") !== false || preg_match('~(?:^|/)\.\.?(/|$)~', $rawBasePath) === 1) {
        throw new RuntimeException('APP_BASE_PATH deve essere un percorso assoluto URL senza segmenti relativi.');
    }

    $basePath = '/' . trim($rawBasePath, '/');
}

$rawOrigin = getenv('APP_CANONICAL_ORIGIN');
$rawOrigin = is_string($rawOrigin) ? rtrim(trim($rawOrigin), '/') : '';
$canonicalOrigin = '';

if ($rawOrigin !== '') {
    $parts = parse_url($rawOrigin);
    $validScheme = is_array($parts) && isset($parts['scheme']) && in_array(strtolower($parts['scheme']), ['http', 'https'], true);
    $validHost = is_array($parts) && isset($parts['host']) && filter_var($parts['host'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
    $validPath = is_array($parts) && (!isset($parts['path']) || $parts['path'] === '' || $parts['path'] === '/');
    $hasCredentialsOrSuffix = is_array($parts) && (isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment']));

    if (!$validScheme || !$validHost || !$validPath || $hasCredentialsOrSuffix) {
        throw new RuntimeException('APP_CANONICAL_ORIGIN deve essere una sola origine HTTP(S), senza credenziali o percorso.');
    }

    $port = isset($parts['port']) ? ':' . $parts['port'] : '';
    $canonicalOrigin = strtolower($parts['scheme']) . '://' . strtolower($parts['host']) . $port;
}

return [
    'base_path' => $basePath,
    'canonical_origin' => $canonicalOrigin,
    'locales' => [
        'it' => 'Italiano',
        'en' => 'English',
        'de' => 'Deutsch',
    ],
    'pages' => [
        'home' => '',
        'beach' => ['it' => 'spiaggia', 'en' => 'beach', 'de' => 'strand'],
        'pool' => ['it' => 'piscina', 'en' => 'pool', 'de' => 'pool'],
        'restaurant' => ['it' => 'ristorante', 'en' => 'restaurant', 'de' => 'restaurant'],
        'dogs' => ['it' => 'amici-a-4-zampe', 'en' => 'four-legged-friends', 'de' => 'vierbeiner'],
        'events' => ['it' => 'eventi', 'en' => 'events', 'de' => 'veranstaltungen'],
        'contact' => ['it' => 'contatti', 'en' => 'contact', 'de' => 'kontakt'],
        'faq' => ['it' => 'faq', 'en' => 'faq', 'de' => 'faq'],
    ],
];
