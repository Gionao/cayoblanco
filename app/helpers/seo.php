<?php
declare(strict_types=1);

function page_seo(string $locale, string $page, array $data): array
{
    $path = localized_url($locale, $page);
    $alternates = [];

    if (app_config()['canonical_origin'] !== '') {
        foreach (supported_locales() as $alternateLocale) {
            $alternates[$alternateLocale] = absolute_site_url(localized_url($alternateLocale, $page));
        }
        $alternates['x-default'] = absolute_site_url(localized_url('it', $page));
    }

    return [
        'title' => (string) ($data['page_title'] ?? $data['site_name'] ?? 'Cayo Blanco'),
        'description' => (string) ($data['meta_description'] ?? ''),
        'canonical' => absolute_site_url($path),
        'alternates' => $alternates,
        'og_url' => absolute_site_url($path),
    ];
}
