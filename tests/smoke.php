<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$expectedLocales = ['it', 'en', 'de'];
check(supported_locales() === $expectedLocales, 'sono configurate le tre lingue previste');

foreach ($expectedLocales as $locale) {
    $data = load_page_data($locale, 'home');
    check(($data['site_name'] ?? '') === 'Cayo Blanco', 'nome sito presente per ' . $locale);
    check(($data['hero_heading'] ?? '') === 'Cayo Blanco', 'hero presente per ' . $locale);
    check(count($data['experiences'] ?? []) === 4, 'aree verificate presenti per ' . $locale);
    check(count($data['gallery'] ?? []) === 6, 'gallery home presente per ' . $locale);
    check(($data['menu_open'] ?? '') !== '' && ($data['menu_close'] ?? '') !== '', 'etichette menu presenti per ' . $locale);
    check(localized_url($locale) === '/' . $locale . '/', 'URL home localizzato per ' . $locale);

    ob_start();
    render_home_page($locale);
    $html = (string) ob_get_clean();
    check(str_contains($html, '<html lang="' . $locale . '">'), 'attributo lang corretto per ' . $locale);
    check(str_contains($html, 'noindex, nofollow'), 'pagina tecnica esclusa dall’indicizzazione per ' . $locale);
    check(str_contains($html, '<dialog class="site-menu"') && str_contains($html, 'aria-expanded="false"'), 'shell menu accessibile presente per ' . $locale);
    check(str_contains($html, 'assets/js/menu.js'), 'script locale menu presente per ' . $locale);
    check(str_contains($html, 'assets/videos/hero.mp4') && str_contains($html, ' muted loop playsinline'), 'video hero locale silenziato per ' . $locale);
    check(str_contains($html, 'id="esperienze"') && str_contains($html, 'id="location"'), 'sezioni interne e anchor presenti per ' . $locale);
    check(str_contains($html, 'class="home-gallery__grid"') && str_contains($html, 'loading="lazy"'), 'gallery e lazy loading presenti per ' . $locale);
    check(str_contains($html, 'https://biglietteria.my-ticket.it/?store=cayoblanco'), 'destinazione booking inventariata presente per ' . $locale);
    check(str_contains($html, 'mailto:info@cayoblanco.it') && str_contains($html, 'tel:+393920167040'), 'contatti pubblici presenti per ' . $locale);

    $internal = require APP_ROOT . '/app/data/internal.php';
    foreach (['beach', 'pool', 'restaurant', 'dogs', 'events', 'contact', 'faq'] as $page) {
        check(isset($internal[$locale][$page]['content_title'], $internal[$locale][$page]['content_intro']), 'pagina interna tradotta ' . $locale . '/' . $page);
        $route = localized_url($locale, $page);
        check(str_starts_with($route, '/' . $locale . '/') && !str_contains($route, '//'), 'URL interna localizzata ' . $locale . '/' . $page);
        ob_start();
        render_internal_page($locale, $page);
        $pageHtml = (string) ob_get_clean();
        check(str_contains($pageHtml, '<html lang="' . $locale . '">'), 'lang della pagina interna ' . $locale . '/' . $page);
        check(str_contains($pageHtml, '<h1>' . e($internal[$locale][$page]['content_title']) . '</h1>'), 'titolo renderizzato ' . $locale . '/' . $page);
        check(str_contains($pageHtml, 'robots" content="noindex, nofollow"'), 'noindex mantenuto ' . $locale . '/' . $page);
    }
}

check(is_file(APP_ROOT . '/assets/videos/hero.mp4') && filesize(APP_ROOT . '/assets/videos/hero.mp4') > 0, 'file video hero presente e non vuoto');
foreach (load_page_data('it', 'home')['gallery'] as $photo) {
    check(is_file(APP_ROOT . '/' . $photo['image']), 'immagine gallery presente: ' . $photo['image']);
}

check(e('<script>') === '&lt;script&gt;', 'escaping HTML');
check(asset_url('assets/css/foundation.css') === '/assets/css/foundation.css', 'URL asset dalla root');
check(page_seo('it', 'home', load_page_data('it', 'home'))['canonical'] === null, 'canonical assoluto omesso se il dominio non è configurato');

try {
    localized_url('../outside');
    check(false, 'route non configurate rifiutate');
} catch (InvalidArgumentException) {
    // Il rifiuto delle route fuori allowlist è il comportamento previsto.
}

echo "PASS: smoke PHP MPA (IT/EN/DE, escaping, URL, SEO base)\n";
