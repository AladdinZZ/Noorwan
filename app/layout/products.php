<?php

declare(strict_types=1);

// Produits de la page Solutions, l'un sous l'autre, même gabarit et même poids. Ordre du 15/12/2026 (demande de Marwan) :
// Connect, Reserva, Inteek, Zayn. Seuls ceux de VISIBLE_PRODUCTS sont rendus (22/12/2026 : Connect et Zayn) et la ligne
// « Bientôt » est masquée (section_hidden('soon')). Chaînes : home.products (catégorie, nom, texte, confidentiel) et home.soon.
// Liste fermée : jamais le site de paiement (lanceur seulement, M-123) ni l'IA du groupe (15/12/2026 : plus sur le site), vérifié par tests/run.sh.
// Noorwan Édition n'y figure pas.
// Pleine largeur (demande de Marwan du 20/12/2026) : chaque produit est une bande sur toute la largeur de l'écran, à la couleur
// de son site (classe product-row-<clé>, variables --card-<clé>* de site.css, Conv-035) : fond doux, trait en haut, catégorie,
// lien et bouton ; le contenu reste dans .product-row-inner (largeur de lecture). Visuel : une vraie capture d'écran de
// l'application dans un cadre de téléphone (app_screen, jamais une illustration) ; au téléphone au-dessus du texte, dès 900 px
// côté début puis côté fin en alternance (ordre de la grille, donc juste en arabe). Sans capture déposée, la bande n'a que le texte.
// Nom de chaque produit : son logo officiel, en texte (nom en minuscules, point à la couleur du site, .product-logo de site.css,
// comme le logo « noorwan. »), toujours en latin et de gauche à droite ; le nom affiché reste lisible par les lecteurs d'écran.
$contactSolutions = url('contact', '', ['universe' => 'solutions']);
// Zayn, école en ligne du collège : son site, avec la langue et l'origine comme les tuiles de la grille des sites.
$zaynUrl = with_origin(with_lang('https://zayn.noorwan.com'), 'launcher');
// Une ligne par produit, dans l'ordre de la page :
//   links : liens sous le texte : « En savoir plus » vers sa page ou son site, « Demander une présentation » vers le formulaire
//           (univers Solutions présélectionné, le formulaire n'a pas de champ sujet) ; [clé, adresse, autre site, bouton] :
//           Inteek porte un vrai bouton « Demander une présentation » (15/12/2026), les autres un lien « › » ;
//   text : clé du texte, reprise d'une autre page plutôt que recopiée (Inteek : son introduction ; Connect : celle de /connect).
$productRows = [
    'connect' => ['links' => [['common.learn_more', url('connect'), false, false]], 'text' => 'connect.lead'],
    'reserva' => ['links' => [['solutions.btn_demo', $contactSolutions, false, false]], 'text' => null],
    'inteek' => ['links' => [['solutions.btn_demo', $contactSolutions, false, true]], 'text' => 'solutions.inteek_lead'],
    'zayn' => ['links' => [['common.learn_more', $zaynUrl, true, false]], 'text' => null],
];
$productRows = array_filter($productRows, 'product_visible', ARRAY_FILTER_USE_KEY);
$products = tl('home.products');
?>
<div class="product-rows">
<?php foreach ($productRows as $productId => $row): ?>
<?php $product = $products[$productId]; ?>
<?php $screen = app_screen($productId); ?>
    <article id="product-<?= e($productId) ?>" class="product-row product-row-<?= e($productId) ?><?= $screen === '' ? ' product-row-text' : '' ?>" aria-labelledby="product-<?= e($productId) ?>-name">
        <div class="product-row-inner">
<?php if ($screen !== ''): ?>
        <div class="product-row-visual"><?= $screen ?></div>
<?php endif; ?>
        <div class="product-row-body">
            <p class="eyebrow eyebrow-sol product-cat"><?= e($product['cat']) ?></p>
            <h2 id="product-<?= e($productId) ?>-name" class="h2 product-name"><span class="product-logo product-logo-<?= e($productId) ?>" dir="ltr" aria-hidden="true"><?= e(mb_strtolower($product['name'])) ?><span class="product-logo-dot">.</span></span><span class="visually-hidden"><?= e($product['name']) ?></span></h2>
<?php if ($product['confidential']): ?>
            <p class="badge-confidential"><svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><rect x="2" y="5.5" width="8" height="5.5" rx="1.2" fill="none" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5V4a2 2 0 0 1 4 0v1.5" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><?= t('home.confidential') ?></p>
            <p class="product-text"><?= t('solutions.on_request') ?></p>
<?php else: ?>
            <p class="product-text"><?= $row['text'] !== null ? t($row['text']) : e($product['text']) ?></p>
<?php endif; ?>
<?php if ($productId === 'inteek'): ?>
            <p class="product-detail"><?= t('solutions.inteek_text') ?></p>
            <h3 class="modules-title"><?= t('solutions.modules_title') ?></h3>
            <ul class="modules">
<?php foreach (tl('solutions.modules') as $module): ?>
                <li><?= e($module) ?></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
<?php if ($row['links'] !== []): ?>
            <p class="links"><?php foreach ($row['links'] as [$label, $href, $external, $button]): ?><?php if ($button): ?><a class="btn btn-dark" href="<?= e($href) ?>"><?= t($label) ?> <span aria-hidden="true"><?= t('common.arrow') ?></span></a><?php else: ?><a class="more" href="<?= e($href) ?>"<?= $external ? ' rel="noopener"' : '' ?>><?= t($label) ?></a><?php endif; ?><?php endforeach; ?></p>
<?php endif; ?>
        </div>
        </div>
    </article>
<?php endforeach; ?>
</div>
<?php if (!section_hidden('soon')): ?>
<div class="soon-row">
    <p class="soon-label"><?= t('home.soon_label') ?></p>
    <ul>
<?php foreach (tl('home.soon') as $name): ?>
        <li><?= e($name) ?></li>
<?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>
