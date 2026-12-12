<?php
declare(strict_types=1);

function render_home_page(string $locale): void
{
    $data = load_page_data($locale, 'home');
    render_site_page($locale, 'home', $data);
}

function render_home_content(string $locale, array $data): void
{
    require APP_ROOT . '/app/pages/home_content.php';
}
