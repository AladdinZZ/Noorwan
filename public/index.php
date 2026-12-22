<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

// Accueil en une seule page qui défile (demande de Marwan du 20/12/2026 ; produits montrés : décision du 22/12/2026).
// Ordre : haut de page, Consulting, Solutions, une bande par produit montré (app/layout/products.php), méthode, Pourquoi
// Noorwan, contact. Toutes les sections suivent le même gabarit (.band, site.css) : texte d'un côté, visuel de l'autre, côtés
// en alternance (.band-flip) dès 900 px, l'un sous l'autre au téléphone ; sans visuel, texte centré (.band-text).
// Illustrations dessinées dans assets/img, décoratives (alt vide). Anciennes ancres #edition-univers et #edition : vers la page
// Consulting (data-hash-redirect, site.js).
current_page('index');

// Aperçu (PREVIEW_TOKEN) : ?apercu= pose ou retire le cookie d'aperçu, puis revient ici sans le paramètre.
preview_handle();

// Page d'attente (COMING_SOON vrai par défaut, demande de Marwan du 01/12/2026) : rien d'autre de l'accueil n'est rendu,
// sauf pour un aperçu (accueil complet, hors des moteurs). Jamais gardée en cache : l'aperçu change la réponse.
if (COMING_SOON && !headers_sent()) {
    header('Cache-Control: private, no-store');
    if (preview_active()) {
        header('X-Robots-Tag: noindex');
    }
}
if (COMING_SOON && !preview_active()) {
    if (is_indexable() && !headers_sent()) {
        header('X-Robots-Tag: noindex');
    }
    require ROOT_DIR . '/app/layout/coming-soon.php';

    return;
}

// Aperçu pendant la page d'attente : l'accueil complet reste hors des moteurs.
$meta = ['title' => raw('meta.home_title'), 'description' => raw('meta.home_description'), 'noindex' => COMING_SOON];

$universes = tl('home.univers');
// « Une vision claire. Des étapes concrètes. » : la seconde phrase passe en gris sur sa propre ligne.
[$mottoFirst, $mottoSecond] = preg_split('/(?<=\.)\s+/u', raw('home.motto'), 2) + [1 => ''];
// Section « Accompagnement et édition » masquée (section_hidden('edition')) : les anciennes ancres mènent au haut de la page Consulting.
$accompaniment = section_hidden('edition') ? url('consulting') : url('consulting', 'accompagnement');

require ROOT_DIR . '/app/layout/header.php';
?>
<section id="top" class="band hero" aria-labelledby="hero-title">
    <div class="band-inner">
        <div class="band-body">
            <h1 id="hero-title" class="h1"><?= e($mottoFirst) ?><?php if ($mottoSecond !== ''): ?> <span class="h1-soft"><?= e($mottoSecond) ?></span><?php endif; ?></h1>
            <p class="lead"><?= t('home.lead') ?></p>
            <p class="links">
                <a class="more" href="#consulting"><?= t('home.btn_explore') ?></a>
                <a class="more" href="#contact"><?= t('home.btn_talk') ?></a>
            </p>
        </div>
        <div class="band-visual"><div class="band-figure"><?= illustration('hero', 'illus', 1600, 1000, ['fetchpriority' => 'high', 'decoding' => 'async']) ?></div></div>
    </div>
</section>

<section id="consulting" class="band band-flip screen-mist tone-consulting" aria-labelledby="consulting-title">
    <span id="edition-univers" data-hash-redirect="<?= e($accompaniment) ?>"></span><span id="edition" data-hash-redirect="<?= e($accompaniment) ?>"></span>
    <div class="band-inner">
        <div class="band-body">
            <p class="num" aria-hidden="true">01</p>
            <p class="eyebrow"><?= e($universes['consulting']['title']) ?></p>
            <h2 id="consulting-title" class="h2"><?= t('home.cons_app_h') ?></h2>
            <p class="lead"><?= e($universes['consulting']['text']) ?></p>
            <p class="links"><a class="more" href="<?= e(url('consulting')) ?>"><?= t('common.learn_more') ?></a></p>
        </div>
        <div class="band-visual"><div class="band-figure band-figure-wide"><?= illustration('universe-consulting', 'illus', 760, 380, ['loading' => 'lazy', 'decoding' => 'async']) ?></div></div>
    </div>
</section>

<section id="solutions" class="band screen-dark tone-solutions" aria-labelledby="solutions-title">
    <div class="band-inner">
        <div class="band-body">
            <p class="num" aria-hidden="true">02</p>
            <p class="eyebrow"><?= e($universes['solutions']['title']) ?></p>
            <h2 id="solutions-title" class="h2"><?= t('home.sol_h') ?></h2>
            <p class="lead"><?= e($universes['solutions']['text']) ?></p>
            <p class="links"><a class="more" href="<?= e(url('solutions')) ?>"><?= t('common.learn_more') ?></a></p>
        </div>
        <div class="band-visual"><div class="band-figure band-figure-wide"><?= illustration('universe-solutions', 'illus', 760, 380, ['loading' => 'lazy', 'decoding' => 'async']) ?></div></div>
    </div>
</section>

<section id="connect" aria-label="<?= t('home.products_label') ?>">
<?php require ROOT_DIR . '/app/layout/products.php'; ?>
</section>

<section id="methode" class="band band-flip method" aria-labelledby="method-title">
    <div class="band-inner">
        <div class="band-body">
            <h2 id="method-title" class="h2"><?= t('home.app_h') ?></h2>
            <ol class="method-steps">
<?php foreach (tl('home.steps') as $i => $step): ?>
                <li>
                    <span class="method-num" aria-hidden="true"><?= $i + 1 ?></span>
                    <strong><?= e($step['title']) ?></strong>
                    <span class="step-text"><?= e($step['text']) ?></span>
                </li>
<?php endforeach; ?>
            </ol>
        </div>
        <div class="band-visual"><div class="method-visuals">
<?php foreach (['field', 'build', 'improve'] as $visual): ?>
            <div class="step-visual"><?= illustration('step-' . $visual, 'illus', 320, 220, ['loading' => 'lazy', 'decoding' => 'async']) ?></div>
<?php endforeach; ?>
        </div></div>
    </div>
</section>

<section id="pourquoi" class="band band-text screen-dark" aria-labelledby="why-title">
    <div class="band-inner">
        <div class="band-body">
            <p class="eyebrow eyebrow-gold"><?= t('home.why_eyebrow') ?></p>
            <h2 id="why-title" class="h2"><?= t('home.why_h') ?></h2>
            <p class="lead"><?= t('home.why_text') ?></p>
            <ul class="why-points">
<?php foreach (tl('home.why_points') as $point): ?>
                <li><strong><?= e($point['title']) ?></strong> <span><?= e($point['text']) ?></span></li>
<?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section id="contact" class="band band-top screen-mist" aria-labelledby="contact-title">
    <div class="band-inner">
        <div class="band-body">
            <p class="eyebrow eyebrow-muted"><?= t('contact.tag') ?></p>
            <h2 id="contact-title" class="h2"><?= t('home.cta_h') ?></h2>
            <p class="lead"><?= t('home.cta_text') ?></p>
            <p class="cta-mail"><a href="mailto:<?= e(CONTACT_EMAIL) ?>" dir="ltr"><?= e(CONTACT_EMAIL) ?></a></p>
<?php require ROOT_DIR . '/app/layout/contact-photo.php'; ?>
        </div>
        <div class="band-visual">
<?php $form = ContactForm::blank(null); ?>
<?php require ROOT_DIR . '/app/layout/contact-form.php'; ?>
        </div>
    </div>
</section>
<?php
require ROOT_DIR . '/app/layout/footer.php';
