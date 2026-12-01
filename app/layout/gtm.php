<?php

declare(strict_types=1);

// Amorçage de Google Tag Manager dans <head> (M-59, choix commun M-129), seulement si GTM_ID est réglé : mode
// consentement tout refusé par défaut, puis Tag Manager chargé seulement après l'accord à la mesure (a1), publicité
// selon m1. Scripts en ligne porteurs du nonce de la requête (csp_nonce()), jamais « unsafe-inline ».
// Partagé par l'en-tête du site et les pages des partenaires (app/partners.php).
?>
<?php if (GTM_ID !== ''): ?>
<script nonce="<?= e(csp_nonce()) ?>" id="gtm-bootstrap" data-gtm-id="<?= e(GTM_ID) ?>">
window.dataLayer = window.dataLayer || [];
function gtag() { window.dataLayer.push(arguments); }
gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied' });
</script>
<?php if (consent_analytics()): $adsState = consent_ads() ? 'granted' : 'denied'; ?>
<script nonce="<?= e(csp_nonce()) ?>">
gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: '<?= $adsState ?>', ad_user_data: '<?= $adsState ?>', ad_personalization: '<?= $adsState ?>' });
(function (w, d, s, l, i) {
    w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
    var f = d.getElementsByTagName(s)[0], j = d.createElement(s);
    j.async = true;
    j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i;
    j.setAttribute('nonce', d.getElementById('gtm-bootstrap').nonce);
    f.parentNode.insertBefore(j, f);
})(window, document, 'script', 'dataLayer', '<?= e(GTM_ID) ?>');
</script>
<?php endif; ?>
<?php endif; ?>
