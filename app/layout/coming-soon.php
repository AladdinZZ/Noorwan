<?php

declare(strict_types=1);

// Page d'attente « Bientôt » à la place de l'accueil (COMING_SOON, demande de Marwan du 01/12/2026), rendue par
// public/index.php. Au centre, le logo de la charte « noorwan. » ; son point passe doucement par les couleurs des sites
// publics du groupe (Noorwan, Connect, Reserva, Inteek ; jamais le site de paiement ni rien de l'IA du groupe), en CSS seulement.
// Dessous, sur une ligne, « Bientôt » tourne entre les langues du site (site.js) ; sans JavaScript ou avec
// prefers-reduced-motion, le mot de la langue de la page reste seul et le point garde la couleur du logo.
// En-tête réduit (langue, thème, lanceur), pied discret (ligne légale), bandeau des cookies et barre d'installation
// inchangés. Hors des moteurs (balise robots, et X-Robots-Tag posé par public/index.php en production).
$meta = ['title' => raw('soon.title'), 'description' => raw('meta.home_description'), 'noindex' => true];
$bare = true;
$bodyClass = 'page-soon';
$soonWords = coming_soon_words();

require ROOT_DIR . '/app/layout/header.php';
?>
<section class="soon" aria-labelledby="soon-title">
    <h1 id="soon-title" class="soon-logo" dir="ltr" translate="no">noorwan<span class="soon-dot">.</span></h1>
    <p class="soon-line" data-soon-words>
<?php foreach ($soonWords as $i => $word): ?>
        <span class="soon-word" lang="<?= e($word['lang']) ?>" dir="<?= e($word['dir']) ?>"<?= $i > 0 ? ' hidden' : '' ?>><?= e($word['word']) ?></span>
<?php endforeach; ?>
    </p>
</section>
<?php
require ROOT_DIR . '/app/layout/footer.php';
