<?php

declare(strict_types=1);

// Pied de page commun (charte commune M-120) : logo et phrase du site, quatre colonnes (Consulting, Solutions, Édition,
// Noorwan ; deux par ligne au téléphone), ligne légale. Plus de ligne « Écosystème Noorwan » : le lanceur des sites de
// l'en-tête la remplace (M-121).
// La colonne Édition garde la page Édition, sortie du menu en v6 ; elle disparaît tant que la section est masquée
// (section_hidden('edition'), 15/12/2026). Connect (page /connect) est dans la colonne Noorwan.
// Pas de « Powered by Noorwan » : noorwan.com est le site du groupe, pas un produit.
// $bare = true (page d'attente, COMING_SOON, demande de Marwan du 22/12/2026) : la ligne légale seule. Depuis le
// 23/12/2026 (demande de Marwan) : ni logo, ni phrase du site, ni lien « Contact ». Depuis le 25/12/2026, sur toutes les
// pages tant que la page d'attente est en place (site_reduced()).
$bare ??= site_reduced();
$footerColumns = [
    'nav.consulting' => [
        ['label' => 'home.btn_explore', 'href' => url('consulting', 'expertises')],
        ['label' => 'home.btn_talk', 'href' => url('contact', '', ['universe' => 'consulting'])],
    ],
    'nav.solutions' => [
        ['label' => 'home.sol_btn', 'href' => url('solutions')],
        ['label' => 'solutions.btn_demo', 'href' => url('contact', '', ['universe' => 'solutions'])],
    ],
    'nav.edition' => [
        ['label' => 'home.ed_btn_catalogue', 'href' => url('edition', 'catalogue')],
        ['label' => 'home.ed_btn', 'href' => url('contact', '', ['universe' => 'edition'])],
    ],
    'common.brand' => [
        ['label' => 'nav.connect', 'href' => url('connect')],
        ['label' => 'nav.contact', 'href' => url('contact')],
    ],
];
if (section_hidden('edition')) {
    unset($footerColumns['nav.edition']);
}
?>
</main>
<footer class="site-footer">
    <div class="wrap">
<?php if (!$bare): ?>
        <div class="footer-brand">
            <a class="logo" href="<?= e(url('index')) ?>" aria-label="<?= t('nav.home_label') ?>" dir="ltr">noorwan<span class="logo-dot">.</span></a>
            <p class="footer-tagline"><?= t('common.foot_line') ?></p>
        </div>
        <nav class="footer-cols" data-cols="<?= count($footerColumns) ?>" aria-label="<?= t('nav.footer_label') ?>">
<?php foreach ($footerColumns as $heading => $links): ?>
            <div>
                <p class="footer-h"><?= t($heading) ?></p>
                <ul>
<?php foreach ($links as $link): ?>
                    <li><a href="<?= e($link['href']) ?>"><?= t($link['label']) ?></a></li>
<?php endforeach; ?>
                </ul>
            </div>
<?php endforeach; ?>
        </nav>
<?php endif; ?>
        <div class="footer-bottom">
            <p class="footer-copy" dir="ltr"><?= t('common.copy', [':year' => copyright_year()]) ?></p>
            <div class="footer-legal">
                <a href="<?= e(url('mentions-legales')) ?>"><?= t('legal_nav.mentions') ?></a>
                <a href="<?= e(url('confidentialite')) ?>"><?= t('legal_nav.privacy') ?></a>
                <a href="<?= e(url('cookies')) ?>"><?= t('legal_nav.cookies') ?></a>
<?php if (GTM_ID !== ''): ?>
                <a href="#consent-panel" aria-controls="consent-panel" aria-expanded="false" data-panel-open><?= t('consent.manage') ?></a>
<?php endif; ?>
            </div>
        </div>
    </div>
</footer>
<?php require ROOT_DIR . '/app/layout/consent.php'; ?>
<?php require ROOT_DIR . '/app/layout/install.php'; ?>
</body>
</html>
