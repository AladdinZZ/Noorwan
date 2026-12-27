<?php

declare(strict_types=1);

// Mesure d'audience dans <head> (M-59, choix commun M-129), seulement si GA_ID est réglé dans Maestro : mode consentement
// tout refusé par défaut, puis Google Analytics, appelé directement (M-338, sans Tag Manager), chargé seulement après
// l'accord à la mesure (a1), publicité selon m1. nwMeasure() est la seule porte : appelée ici quand le choix est connu,
// par site.js quand la personne vient d'accepter. Réglages communs aux sites Noorwan : cookies de 13 mois, aucun signal de
// publicité, adresse de la page sans ses paramètres sauf la campagne d'un lien (utm_*), provenance réduite au nom du site
// d'avant. Scripts en ligne porteurs du nonce de la requête (csp_nonce()), jamais « unsafe-inline ». data-ga : lu par le
// contrôle de Maestro. Partagé par l'en-tête du site et les pages des partenaires (app/partners.php).
?>
<?php if (GA_ID !== ''): ?>
<script nonce="<?= e(csp_nonce()) ?>" id="ga-bootstrap" data-ga="<?= e(GA_ID) ?>">
window.dataLayer = window.dataLayer || [];
function gtag() { window.dataLayer.push(arguments); }
gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied' });
function nwMeasure(ads) {
    var tag = document.getElementById('ga-bootstrap'), id = tag.getAttribute('data-ga'), given = ads ? 'granted' : 'denied';
    gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: given, ad_user_data: given, ad_personalization: given });
    if (document.getElementById('ga-script')) { return; }
    var asked = new URLSearchParams(location.search), kept = new URLSearchParams();
    ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (key) { if (asked.get(key)) { kept.set(key, asked.get(key)); } });
    gtag('js', new Date());
    gtag('config', id, { page_location: location.origin + location.pathname + (kept.toString() ? '?' + kept : ''), page_referrer: document.referrer ? new URL(document.referrer).origin : '', cookie_expires: 33696000, allow_google_signals: false, allow_ad_personalization_signals: false });
    var script = document.createElement('script');
    script.id = 'ga-script';
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    script.setAttribute('nonce', tag.nonce);
    document.head.appendChild(script);
}
</script>
<?php if (consent_analytics()): ?>
<script nonce="<?= e(csp_nonce()) ?>">nwMeasure(<?= consent_ads() ? 'true' : 'false' ?>);</script>
<?php endif; ?>
<?php endif; ?>
