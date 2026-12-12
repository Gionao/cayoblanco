<?php
declare(strict_types=1);

putenv('APP_BASE_PATH=/preview');
putenv('APP_CANONICAL_ORIGIN=https://example.test');

require dirname(__DIR__) . '/app/bootstrap.php';

function config_check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

config_check(localized_url('de') === '/preview/de/', 'prefisso sottocartella applicato');
config_check(asset_url('assets/css/foundation.css') === '/preview/assets/css/foundation.css', 'asset con prefisso sottocartella');

$seo = page_seo('it', 'home', load_page_data('it', 'home'));
config_check($seo['canonical'] === 'https://example.test/preview/it/', 'canonical usa origine configurata');
config_check(isset($seo['alternates']['it'], $seo['alternates']['en'], $seo['alternates']['de'], $seo['alternates']['x-default']), 'alternate hreflang configurati');

echo "PASS: smoke configurazione (base path, canonical, hreflang)\n";
