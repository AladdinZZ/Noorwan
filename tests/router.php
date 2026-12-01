<?php

declare(strict_types=1);

// Routeur du serveur intégré de PHP pour les tests en intégration continue :
// php -S 127.0.0.1:8000 -t public tests/router.php
// Reproduit ce que fait public/.htaccess sous Apache (réécritures, fichiers cachés refusés).

$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

$rewrites = ['/robots.txt' => 'robots.php', '/sitemap.xml' => 'sitemap.php', '/consulting' => 'consulting.php', '/connect' => 'connect.php'];
if (isset($rewrites[$path])) {
    require __DIR__ . '/../public/' . $rewrites[$path];

    return true;
}

// Espace « Partenaires » (public/partenaires/.htaccess et Abdoulkalek/.htaccess) : adresse en minuscules renvoyée vers
// la casse du nom, dossier sans barre finale complété (comme mod_dir), fiche de contact et carte de visite avec leurs en-têtes.
if (preg_match('#^/partenaires/abdoulkalek(?:/(.*))?$#', $path, $m) === 1) {
    $query = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    header('Location: /partenaires/Abdoulkalek/' . ($m[1] ?? '') . ($query !== '' ? '?' . $query : ''), true, 301);

    return true;
}
if (preg_match('#^/partenaires(/[A-Za-z]+)?$#', $path) === 1 && is_dir(__DIR__ . '/../public' . $path)) {
    header('Location: ' . $path . '/', true, 301);

    return true;
}
if ($path === '/partenaires/Abdoulkalek/carte-contact.vcf') {
    header('Content-Type: text/vcard; charset=utf-8');
    header('Content-Disposition: attachment; filename="carte-contact.vcf"');
    header('X-Content-Type-Options: nosniff');
    readfile(__DIR__ . '/../public' . $path);

    return true;
}
if ($path === '/partenaires/Abdoulkalek/carte-contact.html') {
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; script-src 'none'; font-src 'self'; connect-src 'none'; form-action 'none'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    readfile(__DIR__ . '/../public' . $path);

    return true;
}

if (str_contains($path, '/.')) {
    http_response_code(404);

    return true;
}

return false;
