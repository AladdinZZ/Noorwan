<?php

declare(strict_types=1);

// Page d'attente à la place de l'accueil (COMING_SOON, demande de Marwan du 01/12/2026), rendue par
// public/index.php. Au centre, le logo de la charte « noorwan. » ; son point passe doucement par les couleurs des sites
// publics du groupe (Noorwan, Connect, Zayn : les seuls montrés, VISIBLE_PRODUCTS), en CSS seulement.
// Dessous, la signature du groupe (soon.line, demande de Marwan du 23/12/2026) : la même phrase en anglais dans les trois
// langues, comme une marque ; remplace les trois mots « Bientôt ». Avec prefers-reduced-motion, le point garde la couleur
// du logo. Puis les deux produits publics, chacun avec son logo et sa phrase. En-tête réduit à la langue, au thème et à la
// grille des sites, pied réduit à la ligne légale (23/12/2026 : ni logo, ni phrase, ni « Contact »).
// 25/12/2026 (demandes de Marwan) : chaque produit est une capsule ; au survol ou au clavier elle se lève, prend la couleur du
// produit et « Ouvrir Zayn » arrive avec sa flèche (toujours montré sur un écran tactile) ; dessous, « Nous contacter ».
// 26/12/2026 (demande de Marwan) : une troisième capsule, le prochain service par sa seule lettre et son point (COMING_SOON_NEXT),
// sans nom ni lien ; Connect est ainsi au centre.
// Hors des moteurs (balise robots, et X-Robots-Tag posé par public/index.php en production).
$meta = ['title' => raw('soon.title'), 'description' => raw('meta.home_description'), 'noindex' => true];
$bare = true;
$bodyClass = 'page-soon';
$soonProducts = coming_soon_products();

require ROOT_DIR . '/app/layout/header.php';
?>
<section class="soon" aria-labelledby="soon-title">
    <h1 id="soon-title" class="soon-logo" dir="ltr" translate="no">noorwan<span class="soon-dot">.</span></h1>
    <p class="soon-line" lang="en" dir="ltr" translate="no"><?= t('soon.line') ?></p>
    <ul class="soon-products">
<?php foreach ($soonProducts as $product): ?>
        <li><a class="soon-product soon-product-<?= e($product['key']) ?>" href="<?= e($product['url']) ?>" rel="noopener"><span class="product-logo product-logo-<?= e($product['key']) ?>" dir="ltr" translate="no" aria-hidden="true"><?= e($product['name']) ?><span class="product-logo-dot">.</span></span><span class="visually-hidden"><?= e(ucfirst($product['name'])) ?></span><span class="soon-product-line"><?= t('soon.' . $product['key']) ?></span><span class="soon-product-go" aria-hidden="true"><span><?= t('soon.open') ?> <bdi><?= e(ucfirst($product['name'])) ?></bdi></span><svg width="18" height="18" viewBox="0 0 20 20" focusable="false"><path d="M4 10h12M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></li>
<?php endforeach; ?>
<?php if (COMING_SOON_NEXT !== ''): ?>
        <li><div class="soon-product soon-product-next"><span class="product-logo product-logo-next" dir="ltr" translate="no"><?= e(COMING_SOON_NEXT) ?><span class="product-logo-dot">.</span></span><span class="soon-product-line"><?= t('soon.next') ?></span></div></li>
<?php endif; ?>
    </ul>
    <p class="soon-contact"><a class="btn btn-outline" href="<?= e(url('contact')) ?>"><?= t('soon.contact') ?></a></p>
</section>
<?php
require ROOT_DIR . '/app/layout/footer.php';
