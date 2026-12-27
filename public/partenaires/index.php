<?php

declare(strict_types=1);

require __DIR__ . '/../../app/bootstrap.php';

// Liste des partenaires (demande de Marwan du 01/12/2026) : page simple, hors des moteurs, liée de nulle part (ni la
// page d'attente, ni le plan du site). Une ligne par partenaire de app/partners.php, vers sa page. Joignable même avec
// COMING_SOON vrai. Feuille et thème du site (servis depuis la racine : « ../ »), choix de cookies commun si Google Analytics
// est réglé.
if (!headers_sent()) {
    header('X-Robots-Tag: noindex');
}
$prefix = '../';
$asset = static fn (string $path): string => partner_asset($prefix, $path);
$consentPrefix = $prefix;
$consentBack = 'partenaires/';
$closeIcon = '<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M5 5l10 10M15 5L5 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
?>
<!doctype html>
<html lang="<?= e(lang()) ?>" dir="<?= e(dir_attr()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light dark">
<meta name="robots" content="noindex">
<script src="<?= e($asset('assets/js/theme-init.js')) ?>"></script>
<title><?= t('partners.title') ?></title>
<link rel="icon" href="<?= e($asset('favicon.svg')) ?>" type="image/svg+xml">
<link rel="icon" href="<?= e($asset('favicon.ico')) ?>" sizes="48x48">
<link rel="stylesheet" href="<?= e($asset('assets/css/site.css')) ?>">
<?php require ROOT_DIR . '/app/layout/analytics.php'; ?>
<?php if (GA_ID !== ''): ?>
<script src="<?= e($asset('assets/js/site.js')) ?>" defer></script>
<?php endif; ?>
</head>
<body class="page-partners">
<main id="main" class="partners">
    <p class="partners-logo" dir="ltr" translate="no">noorwan<span class="logo-dot">.</span></p>
    <h1 class="partners-title"><?= t('partners.h1') ?></h1>
    <ul class="partners-list">
<?php foreach (PARTNERS as $slug => $partner): ?>
        <li><a href="<?= e($slug) ?>/"><span class="partners-name" dir="ltr"><?= e($partner['name']) ?></span><span class="partners-activity"><?= e($partner['activity'][lang()] ?? $partner['activity']['fr']) ?></span></a></li>
<?php endforeach; ?>
    </ul>
</main>
<?php if (GA_ID !== ''): ?>
<footer class="soon-foot">
    <a class="soon-foot-link" href="#consent-panel" aria-controls="consent-panel" aria-expanded="false" data-panel-open><?= t('consent.manage') ?></a>
</footer>
<?php endif; ?>
<?php require ROOT_DIR . '/app/layout/consent.php'; ?>
</body>
</html>
