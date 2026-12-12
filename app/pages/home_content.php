<?php
declare(strict_types=1);
?>
<section class="home-hero" aria-labelledby="home-title" data-home-hero>
    <video class="home-hero__video" aria-hidden="true" muted loop playsinline preload="metadata" data-home-video>
        <source src="<?= e(asset_url('assets/videos/hero.mp4')) ?>" type="video/mp4">
    </video>
    <div class="home-hero__veil" aria-hidden="true"></div>
    <div class="home-hero__content">
        <p class="home-hero__eyebrow"><?= e($data['hero_eyebrow']) ?></p>
        <h1 id="home-title" class="home-hero__title"><?= e($data['hero_heading']) ?></h1>
        <p class="home-hero__description"><?= e($data['hero_description']) ?></p>
        <div class="home-hero__actions">
            <a class="button button--light" href="#esperienze"><?= e($data['hero_primary_cta']) ?></a>
            <a class="home-hero__booking" href="<?= e($data['booking_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($data['hero_booking_cta']) ?></a>
        </div>
    </div>
    <button class="home-video-toggle" type="button" data-video-toggle data-pause-label="<?= e($data['video_pause']) ?>" data-play-label="<?= e($data['video_play']) ?>" hidden><?= e($data['video_pause']) ?></button>
    <a class="home-hero__scroll" href="#introduzione" aria-label="<?= e($data['hero_primary_cta']) ?>"><span aria-hidden="true"></span></a>
</section>

<section class="home-intro section-wrap" id="introduzione" aria-labelledby="intro-title">
    <p class="eyebrow"><?= e($data['intro_eyebrow']) ?></p>
    <h2 id="intro-title"><?= e($data['intro_heading']) ?></h2>
    <p class="home-intro__body"><?= e($data['intro_body']) ?></p>
</section>

<section class="home-experiences" id="esperienze" aria-labelledby="experiences-title">
    <div class="home-experiences__heading section-wrap">
        <p class="eyebrow"><?= e($data['experiences_eyebrow']) ?></p>
        <h2 id="experiences-title"><?= e($data['experiences_heading']) ?></h2>
    </div>
    <div class="experience-list">
        <?php foreach ($data['experiences'] as $index => $experience): ?>
        <article class="experience-item">
            <span class="experience-item__index" aria-hidden="true"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
            <div>
                <h3><?= e($experience['title']) ?></h3>
                <p><?= e($experience['description']) ?></p>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-gallery" aria-labelledby="gallery-title">
    <div class="home-gallery__heading section-wrap">
        <p class="eyebrow"><?= e($data['experiences_eyebrow']) ?></p>
        <h2 id="gallery-title"><?= e($data['gallery_heading']) ?></h2>
    </div>
    <div class="home-gallery__grid">
        <?php foreach ($data['gallery'] as $photo): ?>
        <figure class="home-gallery__item">
            <img src="<?= e(asset_url($photo['image'])) ?>" alt="<?= e($photo['alt']) ?>" loading="lazy" decoding="async" width="<?= e((string) $photo['width']) ?>" height="<?= e((string) $photo['height']) ?>">
        </figure>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-location" id="location" aria-labelledby="location-title">
    <div class="home-location__copy">
        <p class="eyebrow"><?= e($data['location_eyebrow']) ?></p>
        <h2 id="location-title"><?= e($data['location_heading']) ?></h2>
        <p><?= e($data['location_body']) ?></p>
    </div>
    <div class="home-contact" aria-labelledby="contact-title">
        <h2 id="contact-title" class="eyebrow"><?= e($data['contact_heading']) ?></h2>
        <a href="mailto:info@cayoblanco.it"><?= e($data['email_label']) ?><span>info@cayoblanco.it</span></a>
        <a href="tel:+393920167040"><?= e($data['phone_label']) ?><span>+39 392 0167040</span></a>
    </div>
</section>
