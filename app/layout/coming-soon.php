<?php

declare(strict_types=1);

// Page d'attente « Bientôt » à la place de l'accueil (COMING_SOON, demande de Marwan du 01/12/2026), rendue par
// public/index.php. Au centre, le logo de la charte « noorwan. » ; son point passe doucement par les couleurs des sites
// publics du groupe (Noorwan, Connect, Zayn : les seuls montrés, VISIBLE_PRODUCTS), en CSS seulement.
// Dessous, les trois mots « Bientôt » du site ensemble (langue de la page d'abord), sur une ligne quand la largeur le
// permet, sinon un par ligne ; séparés par un trait fin (élément décoratif, quel que soit le sens du mot). Avec prefers-reduced-motion, le point garde la couleur du logo.
// Depuis le 22/12/2026 (demande de Marwan) : en-tête réduit à la langue, au thème et à la grille des sites, pied du groupe
// avec le seul lien « Contact », et sous les trois mots les deux produits publics, chacun avec son logo et sa phrase.
// Hors des moteurs (balise robots, et X-Robots-Tag posé par public/index.php en production).
$meta = ['title' => raw('soon.title'), 'description' => raw('meta.home_description'), 'noindex' => true];
$bare = true;
$bodyClass = 'page-soon';
$soonWords = coming_soon_words();
$soonProducts = coming_soon_products();

require ROOT_DIR . '/app/layout/header.php';
?>
<section class="soon" aria-labelledby="soon-title">
    <h1 id="soon-title" class="soon-logo" dir="ltr" translate="no">noorwan<span class="soon-dot">.</span></h1>
    <p class="soon-line">
<?php foreach ($soonWords as $i => $word): ?>
<?php if ($i > 0): ?>
        <span class="soon-sep" aria-hidden="true"></span>
<?php endif; ?>
        <span class="soon-word" lang="<?= e($word['lang']) ?>" dir="<?= e($word['dir']) ?>"><?= e($word['word']) ?></span>
<?php endforeach; ?>
    </p>
    <ul class="soon-products">
<?php foreach ($soonProducts as $product): ?>
        <li><a class="soon-product" href="<?= e($product['url']) ?>" rel="noopener"><span class="product-logo product-logo-<?= e($product['key']) ?>" dir="ltr" translate="no" aria-hidden="true"><?= e($product['name']) ?><span class="product-logo-dot">.</span></span><span class="visually-hidden"><?= e(ucfirst($product['name'])) ?></span><span class="soon-product-line"><?= t('soon.' . $product['key']) ?></span></a></li>
<?php endforeach; ?>
    </ul>
</section>
<?php
require ROOT_DIR . '/app/layout/footer.php';
