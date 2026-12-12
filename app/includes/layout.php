<?php
declare(strict_types=1);

function render_site_page(string $locale, string $page, array $data): void
{
    $seo = page_seo($locale, $page, $data);
    $siteName = (string) ($data['site_name'] ?? 'Cayo Blanco');
    ?>
<!doctype html>
<html lang="<?= e($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="<?= e($data['robots'] ?? 'noindex, nofollow') ?>">
    <meta name="description" content="<?= e($seo['description']) ?>">
    <meta property="og:title" content="<?= e($seo['title']) ?>">
    <meta property="og:description" content="<?= e($seo['description']) ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
    <title><?= e($seo['title']) ?></title>
    <?php if ($seo['canonical'] !== null): ?>
    <link rel="canonical" href="<?= e($seo['canonical']) ?>">
    <?php endif; ?>
    <?php foreach ($seo['alternates'] as $alternateLocale => $alternateUrl): ?>
    <link rel="alternate" hreflang="<?= e($alternateLocale) ?>" href="<?= e($alternateUrl) ?>">
    <?php endforeach; ?>
    <?php if ($seo['og_url'] !== null): ?>
    <meta property="og:url" content="<?= e($seo['og_url']) ?>">
    <?php endif; ?>
    <link rel="preload" href="<?= e(asset_url('assets/fonts/DMSans-Latin-VF.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/foundation.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/home.css')) ?>">
    <script src="<?= e(asset_url('assets/js/menu.js')) ?>" defer></script>
    <script src="<?= e(asset_url('assets/js/home-video.js')) ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content"><?= e($data['skip_link']) ?></a>
    <header class="site-header">
        <a class="site-name" href="<?= e(localized_url($locale)) ?>" aria-label="<?= e($siteName) ?> — <?= e($data['home_nav']) ?>">
            <span class="site-name__wordmark"><?= e($siteName) ?></span>
            <span class="site-name__descriptor" aria-hidden="true">BEACH CLUB</span>
        </a>
        <div class="header-controls">
            <nav class="language-nav" aria-label="<?= e($data['language_nav_label']) ?>">
                <ul class="language-list">
                    <?php foreach (supported_locales() as $availableLocale): ?>
                    <li>
                        <a href="<?= e(localized_url($availableLocale, $page)) ?>" hreflang="<?= e($availableLocale) ?>" lang="<?= e($availableLocale) ?>"<?php if ($availableLocale === $locale): ?> aria-current="page"<?php endif; ?>><?= e(strtoupper($availableLocale)) ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <button class="menu-trigger" type="button" aria-haspopup="dialog" aria-controls="site-menu" aria-expanded="false" data-menu-open hidden>
                <span class="menu-trigger__icon" aria-hidden="true"><span></span><span></span></span>
                <span><?= e($data['menu_open']) ?></span>
            </button>
        </div>
    </header>

    <dialog class="site-menu" id="site-menu" aria-labelledby="menu-title" data-site-menu>
        <div class="site-menu__inner">
            <div class="site-menu__topline">
                <span class="site-menu__brand"><?= e($siteName) ?></span>
                <button class="menu-close" type="button" data-menu-close>
                    <span class="menu-close__icon" aria-hidden="true">×</span>
                    <span><?= e($data['menu_close']) ?></span>
                </button>
            </div>
            <p class="eyebrow"><?= e($data['menu_nav_label']) ?></p>
            <h2 id="menu-title" class="site-menu__title"><?= e($data['menu_title']) ?></h2>
            <nav aria-label="<?= e($data['menu_nav_label']) ?>">
                <ul class="site-menu__links">
                    <li><a href="<?= e(localized_url($locale)) ?>"<?php if ($page === 'home' && empty($data['is_not_found'])): ?> aria-current="page"<?php endif; ?>><span>01</span><?= e($data['home_nav']) ?></a></li>
                    <?php foreach (($data['nav_labels'] ?? []) as $navPage => $navLabel): ?>
                    <li><a href="<?= e(localized_url($locale, $navPage)) ?>"<?php if ($navPage === $page): ?> aria-current="page"<?php endif; ?>><span><?= e(str_pad((string) (array_search($navPage, array_keys($data['nav_labels']), true) + 2), 2, '0', STR_PAD_LEFT)) ?></span><?= e($navLabel) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </dialog>

    <main id="main-content" class="main-content">
        <?php if ($page === 'home' && empty($data['is_not_found'])): render_home_content($locale, $data); else: ?>
        <article class="internal-page">
            <p class="eyebrow"><?= e($data['content_eyebrow']) ?></p>
            <h1><?= e($data['content_title']) ?></h1>
            <p class="internal-page__lead"><?= e($data['content_intro']) ?></p>
            <?php if (!empty($data['image'])): ?><img class="internal-page__image" src="<?= e(asset_url($data['image'])) ?>" alt="<?= e($data['image_alt']) ?>" width="1400" height="934"><?php endif; ?>
            <?php if (!empty($data['facts'])): ?><ul class="internal-page__facts">
                <?php foreach ($data['facts'] as $fact): ?><li><h2><?= e($fact['title']) ?></h2><p><?= e($fact['body']) ?></p></li><?php endforeach; ?>
            </ul><?php endif; ?>
            <?php if (!empty($data['cta']) || !empty($data['secondary_cta'])): ?><p class="internal-page__cta"><?php foreach (array_filter([$data['cta'] ?? null, $data['secondary_cta'] ?? null]) as $action): ?><a class="button" href="<?= e($action['url']) ?>"<?php if (!empty($action['external'])): ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?= e($action['label']) ?></a> <?php endforeach; ?></p><?php endif; ?>
        </article>
        <?php endif; ?>
    </main>
    <footer class="site-footer">
        <a class="site-footer__wordmark" href="<?= e(localized_url($locale)) ?>"><?= e($siteName) ?></a>
        <nav class="footer-links" aria-label="<?= e($data['menu_nav_label']) ?>"><a href="<?= e(localized_url($locale, 'contact')) ?>"><?= e($data['nav_labels']['contact'] ?? $data['home_nav']) ?></a><a href="https://www.iubenda.com/privacy-policy/55453565" target="_blank" rel="noopener noreferrer"><?= e($data['privacy_label'] ?? 'Privacy') ?></a><a href="https://www.iubenda.com/privacy-policy/55453565/cookie-policy" target="_blank" rel="noopener noreferrer"><?= e($data['cookie_label'] ?? 'Cookie') ?></a></nav>
        <p><?= e($data['footer_notice']) ?></p>
    </footer>
</body>
</html>
    <?php
}
