<?php
declare(strict_types=1);

function render_internal_page(string $locale, string $page): void
{
    $all = require APP_ROOT . '/app/data/internal.php';
    if (!isset($all[$locale][$page])) {
        render_not_found($locale);
        return;
    }
    render_site_page($locale, $page, array_merge($all[$locale][$page], [
        'site_name' => 'Cayo Blanco',
        'skip_link' => $all[$locale]['shared']['skip_link'],
        'language_nav_label' => $all[$locale]['shared']['language_nav_label'],
        'menu_open' => $all[$locale]['shared']['menu_open'],
        'menu_close' => $all[$locale]['shared']['menu_close'],
        'menu_title' => $all[$locale]['shared']['menu_title'],
        'menu_nav_label' => $all[$locale]['shared']['menu_nav_label'],
        'home_nav' => $all[$locale]['shared']['home_nav'],
        'footer_notice' => $all[$locale]['shared']['footer_notice'],
        'nav_labels' => $all[$locale]['shared']['nav_labels'],
        'privacy_label' => $all[$locale]['shared']['privacy_label'],
        'cookie_label' => $all[$locale]['shared']['cookie_label'],
    ]));
}

function render_not_found(string $locale): void
{
    http_response_code(404);
    $labels = [
        'it' => ['title' => 'Pagina non trovata', 'description' => 'La pagina richiesta non è disponibile.', 'home' => 'Torna alla home', 'nav' => 'Navigazione'],
        'en' => ['title' => 'Page not found', 'description' => 'The requested page is unavailable.', 'home' => 'Back to home', 'nav' => 'Navigation'],
        'de' => ['title' => 'Seite nicht gefunden', 'description' => 'Die angeforderte Seite ist nicht verfügbar.', 'home' => 'Zur Startseite', 'nav' => 'Navigation'],
    ][$locale] ?? ['title' => 'Page not found', 'description' => 'The requested page is unavailable.', 'home' => 'Back to home', 'nav' => 'Navigation'];
    render_site_page($locale, 'home', [
        'site_name' => 'Cayo Blanco', 'page_title' => $labels['title'] . ' — Cayo Blanco',
        'meta_description' => $labels['description'], 'skip_link' => $labels['home'],
        'language_nav_label' => $labels['nav'], 'menu_open' => 'Menu', 'menu_close' => 'Close',
        'menu_title' => $labels['title'], 'menu_nav_label' => $labels['nav'], 'home_nav' => $labels['home'],
        'footer_notice' => 'Cayo Blanco', 'nav_labels' => [], 'content_title' => $labels['title'],
        'content_intro' => $labels['description'], 'content_eyebrow' => '404', 'facts' => [],
        'cta' => ['label' => $labels['home'], 'url' => localized_url($locale)], 'robots' => 'noindex, nofollow', 'is_not_found' => true,
    ]);
}
