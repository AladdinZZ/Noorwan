<?php

declare(strict_types=1);

// Produits de la page Solutions, disposition A (décision de Marwan, 20/11/2026), l'un sous l'autre, une ligne chacun, même
// gabarit et même poids. Ordre du 15/12/2026 (demande de Marwan) : Connect, Reserva, Inteek, Zayn. Illustration puis texte dans
// le document : au-dessus du texte sur téléphone ; sur ordinateur, à gauche puis à droite en alternance (côté début puis côté fin,
// donc juste en arabe). Puis la ligne « Bientôt ». Chaînes : home.products (catégorie, nom, texte, confidentiel) et home.soon.
// Liste fermée : jamais le site de paiement (lanceur seulement, M-123) ni l'IA du groupe (15/12/2026 : plus sur le site), vérifié par tests/run.sh.
// Noorwan Édition n'y figure pas.
// Couleur de chaque produit (demande de Marwan du 20/12/2026) : chaque ligne est une carte à la couleur de son site, lue dans
// sa charte (classe product-row-<clé>, variables --card-<clé>* de site.css) : fond doux, trait en haut, catégorie, lien et bouton.
// Nom de chaque produit : son logo officiel, en texte (nom en minuscules, point à la couleur du site, .product-logo de site.css,
// comme le logo « noorwan. »), toujours en latin et de gauche à droite ; le nom affiché reste lisible par les lecteurs d'écran.
$contactSolutions = url('contact', '', ['universe' => 'solutions']);
// Zayn, école en ligne du collège : son site, avec la langue et l'origine comme les tuiles de la grille des sites.
$zaynUrl = with_origin(with_lang('https://zayn.noorwan.com'), 'launcher');
// Une ligne par produit, dans l'ordre de la page :
//   links : liens sous le texte : « En savoir plus » vers sa page ou son site, « Demander une présentation » vers le formulaire
//           (univers Solutions présélectionné, le formulaire n'a pas de champ sujet) ; [clé, adresse, autre site, bouton] :
//           Inteek porte un vrai bouton « Demander une présentation » (15/12/2026), les autres un lien « › » ;
//   text : clé du texte, reprise d'une autre page plutôt que recopiée (Inteek : son introduction ; Connect : celle de /connect) ;
//   visual : illustration décorative (assets/img/<nom>.svg, alt vide), abstraite pour les produits confidentiels ; aucune pour
//            Zayn (pas d'image inventée), sa ligne n'a alors qu'une colonne ;
//   mirror : retournée en arabe (Inteek, comme avant) ; Connect reprend le haut de sa page, sans miroir comme sur sa page.
$productRows = [
    'connect' => ['links' => [['common.learn_more', url('connect'), false, false]], 'text' => 'connect.lead', 'visual' => ['connect-hero', 640, 400], 'mirror' => false],
    'reserva' => ['links' => [['solutions.btn_demo', $contactSolutions, false, false]], 'text' => null, 'visual' => ['reserva', 360, 260], 'mirror' => false],
    'inteek' => ['links' => [['solutions.btn_demo', $contactSolutions, false, true]], 'text' => 'solutions.inteek_lead', 'visual' => ['inteek', 360, 260], 'mirror' => true],
    'zayn' => ['links' => [['common.learn_more', $zaynUrl, true, false]], 'text' => null, 'visual' => null, 'mirror' => false],
];
$products = tl('home.products');
?>
<div class="product-rows">
<?php foreach ($productRows as $productId => $row): ?>
<?php $product = $products[$productId]; ?>
    <article id="product-<?= e($productId) ?>" class="product-row product-row-<?= e($productId) ?><?= $row['visual'] === null ? ' product-row-text' : '' ?>" aria-labelledby="product-<?= e($productId) ?>-name">
<?php if ($row['visual'] !== null): ?>
<?php [$visual, $visualWidth, $visualHeight] = $row['visual']; ?>
        <div class="product-row-visual<?= $row['mirror'] ? ' mirror-rtl' : '' ?>"><?= illustration($visual, '', $visualWidth, $visualHeight, ['loading' => 'lazy', 'decoding' => 'async']) ?></div>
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
            <p class="inteek-text"><?= t('solutions.inteek_text') ?></p>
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
    </article>
<?php endforeach; ?>
</div>
<div class="soon-row">
    <p class="soon-label"><?= t('home.soon_label') ?></p>
    <ul>
<?php foreach (tl('home.soon') as $name): ?>
        <li><?= e($name) ?></li>
<?php endforeach; ?>
    </ul>
</div>
