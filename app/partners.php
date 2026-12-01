<?php

declare(strict_types=1);

// Espace « Partenaires » (demande de Marwan du 01/12/2026) : pages de partenaires du groupe, servies par noorwan.com
// sous /partenaires/<Nom>/ (casse du nom gardée, l'adresse en minuscules y renvoie : public/partenaires/.htaccess).
// Joignables même avec COMING_SOON vrai ; jamais liées depuis la page d'attente ni le plan du site ; la liste
// /partenaires/ est hors des moteurs (noindex).
// Une page de partenaire garde sa propre mise en page (fichiers fournis) : ni en-tête ni pied du site, mais le choix
// de cookies commun (M-129) et la mesure d'audience après accord quand Tag Manager est réglé, comme sur le site.
// Ses styles et scripts sont dans des fichiers de son dossier : la politique de sécurité du contenu du site s'applique
// telle quelle (aucun style ni script en ligne, sauf l'amorçage de Tag Manager porteur du nonce).

// Activité affichée dans la liste, reprise des textes fournis par le partenaire (carte de visite).
const PARTNERS = [
    'Abdoulkalek' => [
        'name' => 'Abdoulkalek',
        'activity' => ['fr' => 'Stores & Rideaux', 'en' => 'Blinds & Curtains', 'ar' => 'الستائر والستائر الدوّارة'],
    ],
];

/**
 * Adresses des pages des partenaires depuis la racine du site (retour accepté par public/consent.php).
 *
 * @return list<string>
 */
function partner_paths(): array
{
    $paths = ['partenaires/'];
    foreach (array_keys(PARTNERS) as $slug) {
        $paths[] = 'partenaires/' . $slug . '/';
    }

    return $paths;
}

/**
 * Fichier du site avec sa version (date du fichier), vu depuis une page en sous-dossier ($prefix : « ../../ »).
 */
function partner_asset(string $prefix, string $path): string
{
    return $prefix . $path . '?v=' . (string) @filemtime(ROOT_DIR . '/public/' . $path);
}

/**
 * Dans <head> d'une page de partenaire : amorçage de Tag Manager et feuille du choix de cookies, si GTM_ID est réglé.
 */
function partner_head(string $prefix): void
{
    if (GTM_ID === '') {
        return;
    }
    require ROOT_DIR . '/app/layout/gtm.php';
    echo '<link rel="stylesheet" href="' . e(partner_asset($prefix, 'partenaires/consent.css')) . "\">\n";
}

/**
 * Avant </body> : bandeau et volet du choix de cookies du site, et site.js qui les fait marcher, si GTM_ID est réglé.
 * $back : adresse de la page depuis la racine (retour après un choix fait sans JavaScript).
 */
function partner_foot(string $prefix, string $back): void
{
    if (GTM_ID === '') {
        return;
    }
    $consentPrefix = $prefix;
    $consentBack = $back;
    $closeIcon = '<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M5 5l10 10M15 5L5 15" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
    echo '<div class="nw-consent" lang="' . e(lang()) . '" dir="' . e(dir_attr()) . "\">\n";
    require ROOT_DIR . '/app/layout/consent.php';
    // « Gérer les cookies » rouvre le volet une fois le bandeau fermé : petit lien tout en bas, sans texte légal.
    echo '<p class="nw-consent-manage"><a href="#consent-panel" aria-controls="consent-panel" aria-expanded="false" data-panel-open>'
        . t('consent.manage') . "</a></p>\n";
    echo "</div>\n";
    echo '<script src="' . e(partner_asset($prefix, 'assets/js/site.js')) . "\" defer></script>\n";
}
