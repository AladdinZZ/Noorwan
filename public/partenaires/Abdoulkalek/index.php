<?php

declare(strict_types=1);

require __DIR__ . '/../../../app/bootstrap.php';

// Page du partenaire Abdoulkalek (stores et rideaux), fournie par Marwan le 01/12/2026 (kit « version corrigée pour
// Noorwan ») : contenu, mise en page et textes inchangés. Styles et script déplacés dans page.css et page.js (politique
// de sécurité du contenu du site : aucun style ni script en ligne). Joignable même avec COMING_SOON vrai, sans en-tête
// ni pied du site ; choix de cookies et mesure d'audience du site quand Google Analytics est réglé (app/partners.php).
$prefix = '../../';
$canonical = rtrim((string) env('APP_URL', ''), '/') . '/partenaires/Abdoulkalek/';
$version = static fn (string $file): string => $file . '?v=' . (string) @filemtime(__DIR__ . '/' . $file);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Abdoulkalek, Rideaux & Stores pour sublimer votre intérieur.">
<title>Abdoulkalek | Rideaux & Stores</title>
<link rel="stylesheet" href="<?= e($version('page.css')) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php partner_head($prefix); ?>
</head>
<body>
<header>
  <a class="brand" href="#accueil" aria-label="Abdoulkalek - Accueil">
    <img src="assets/logo-abdoulkalek-international.png" alt="Abdoulkalek">
  </a>
  <nav id="nav"><a href="#accueil" data-i18n="navHome">Accueil</a><a href="#modeles" data-i18n="navCollection">Collections</a><a href="#contact" data-i18n="navContact">Contact</a></nav>
  <div class="header-actions">
    <label class="language-picker" aria-label="Choisir la langue">
      <span aria-hidden="true">◎</span>
      <select id="languageSelect" aria-label="Choisir la langue">
        <option value="fr">FR</option>
        <option value="en">EN</option>
        <option value="ar">AR</option>
        <option value="so">SO</option>
        <option value="am">AM</option>
      </select>
    </label>
    <div class="share-wrap">
      <button class="share-btn" id="shareToggle" aria-label="Partager cette page" title="Partager" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><path d="M8.7 10.7 15.3 6.3M8.7 13.3l6.6 4.4"></path></svg>
      </button>
      <div class="share-menu" id="shareMenu">
        <a id="shareWhatsApp" target="_blank" rel="noopener">WhatsApp</a>
        <a id="shareFacebook" target="_blank" rel="noopener">Facebook</a>
        <a id="shareTelegram" target="_blank" rel="noopener">Telegram</a>
        <button id="copyLink" data-i18n="copyLink">Copier le lien</button>
        <button id="nativeShare" data-i18n="nativeShare">Partager…</button>
      </div>
    </div>
    <a class="phone phone-icon" href="https://wa.me/25377044385" target="_blank" rel="noopener" aria-label="WhatsApp +253 77 04 43 85" title="WhatsApp">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.1 3.5 10 7.2 8.2 9.4c1.1 2.3 3 4.2 5.3 5.3l2.2-1.8 3.7 2.9-.8 3.1c-.2.8-1 1.3-1.8 1.2C9.7 19 5 14.3 3.9 7.2c-.1-.8.4-1.6 1.2-1.8l2-.6Z"></path></svg>
    </a>
    <a class="header-save-contact" href="carte-contact.vcf" download="carte-contact.vcf" data-i18n="saveContact">Ajouter à mes contacts</a>
    <button class="menu" id="mobileMenuButton" aria-label="Ouvrir le menu" aria-controls="nav" aria-expanded="false">☰</button>
  </div>
</header>

<section class="hero" id="accueil">
  <div class="hero-copy">
    <div class="eyebrow" id="heroEyebrow">Stores & rideaux · Salon</div>
    <h1 id="heroTitle">Le détail qui transforme votre intérieur</h1>
    <p id="heroText">Une collection élégante de stores et rideaux pour plus de confort, d'intimité et de style.</p>
    <a class="gold-btn" href="#modeles"><span data-i18n="heroButton">Découvrir nos modèles</span> <span>⟶</span></a>
    <div class="dots" id="sliderDots" aria-label="Navigation du slider">
      <button class="active" aria-label="Visuel 1"></button><button aria-label="Visuel 2"></button><button aria-label="Visuel 3"></button>
    </div>
  </div>
  <div class="slider-controls"><button id="prevSlide" aria-label="Visuel précédent">‹</button><button id="nextSlide" aria-label="Visuel suivant">›</button></div>
</section>

<main>
  <section class="services" id="services" aria-label="Les atouts de nos stores">
    <div class="service"><span class="service-icon">▱</span><strong data-i18n="feature1">Structure compartimentée<br>et reliefs distinctifs</strong></div>
    <div class="service"><span class="service-icon">☼</span><strong data-i18n="feature2">Une présence élégante<br>à la fenêtre</strong></div>
    <div class="service"><span class="service-icon">◉</span><strong data-i18n="feature3">Plusieurs coloris<br>à découvrir</strong></div>
    <div class="service"><span class="service-icon">⌁</span><strong data-i18n="feature4">Demande de dimensions<br>et devis personnalisé</strong></div>
  </section>

  <section class="video-feature" id="video-modele">
    <div class="video-frame">
      <video controls playsinline preload="metadata" poster="assets/store-compartimente-poster.jpg">
        <source src="assets/store-compartimente-demo.mp4" type="video/mp4">
        <span id="videoFallback">Votre navigateur ne prend pas en charge la lecture vidéo.</span>
      </video>
    </div>
    <div class="video-copy">
      <div class="eyebrow" id="videoEyebrow">Notre modèle en détail</div>
      <h2 id="videoTitle">Store à structure compartimentée</h2>
      <div class="video-rule"></div>
      <p id="videoText">Découvrez le relief géométrique du store, ses compartiments réguliers et ses séparations horizontales et verticales. La vidéo présente le produit réel.</p>
      <a class="gold-btn" href="#contact"><span data-i18n="quoteButton">Demander un devis</span> <span>→</span></a>
    </div>
  </section>
  <section id="modeles" class="color-section">
    <div class="section-head color-heading"><h2 id="colorsTitle">Autres coloris de la collection</h2><span id="colorsSubtitle">Une palette pour chaque intérieur</span></div>
    <div class="catalog-toggle-wrap">
      <button type="button" class="catalog-toggle" id="catalogToggle" aria-expanded="false" aria-controls="catalogGallery" data-i18n="showMoreSamples">Voir les 66 autres échantillons</button>
    </div>
    <div class="products pdf-swatch-grid catalog-gallery" id="catalogGallery">
      <article class="product-card color-card catalog-card">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-01.jpg" alt="Catalogue stores, page 01"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 01</small></div>
      </article>
      <article class="product-card color-card catalog-card">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-02.jpg" alt="Catalogue stores, page 02"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 02</small></div>
      </article>
      <article class="product-card color-card catalog-card">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-03.jpg" alt="Catalogue stores, page 03"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 03</small></div>
      </article>
      <article class="product-card color-card catalog-card">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-04.jpg" alt="Catalogue stores, page 04"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 04</small></div>
      </article>
      <article class="product-card color-card catalog-card">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-05.jpg" alt="Catalogue stores, page 05"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 05</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-06.jpg" alt="Catalogue stores, page 06"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 06</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-07.jpg" alt="Catalogue stores, page 07"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 07</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-08.jpg" alt="Catalogue stores, page 08"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 08</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-09.jpg" alt="Catalogue stores, page 09"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 09</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-10.jpg" alt="Catalogue stores, page 10"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 10</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-11.jpg" alt="Catalogue stores, page 11"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 11</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-12.jpg" alt="Catalogue stores, page 12"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 12</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-13.jpg" alt="Catalogue stores, page 13"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 13</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-14.jpg" alt="Catalogue stores, page 14"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 14</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-15.jpg" alt="Catalogue stores, page 15"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 15</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-16.jpg" alt="Catalogue stores, page 16"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 16</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-17.jpg" alt="Catalogue stores, page 17"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 17</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-stores-18.jpg" alt="Catalogue stores, page 18"></div>
        <div class="color-caption"><strong>Catalogue stores</strong><small>Page 18</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-01.jpg" alt="Catalogue textile, page 01"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 01</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-02.jpg" alt="Catalogue textile, page 02"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 02</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-03.jpg" alt="Catalogue textile, page 03"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 03</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-04.jpg" alt="Catalogue textile, page 04"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 04</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-05.jpg" alt="Catalogue textile, page 05"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 05</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-06.jpg" alt="Catalogue textile, page 06"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 06</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-07.jpg" alt="Catalogue textile, page 07"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 07</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-08.jpg" alt="Catalogue textile, page 08"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 08</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-09.jpg" alt="Catalogue textile, page 09"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 09</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-10.jpg" alt="Catalogue textile, page 10"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 10</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-11.jpg" alt="Catalogue textile, page 11"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 11</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-12.jpg" alt="Catalogue textile, page 12"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 12</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-13.jpg" alt="Catalogue textile, page 13"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 13</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-14.jpg" alt="Catalogue textile, page 14"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 14</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-15.jpg" alt="Catalogue textile, page 15"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 15</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-16.jpg" alt="Catalogue textile, page 16"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 16</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-17.jpg" alt="Catalogue textile, page 17"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 17</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-18.jpg" alt="Catalogue textile, page 18"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 18</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-19.jpg" alt="Catalogue textile, page 19"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 19</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-20.jpg" alt="Catalogue textile, page 20"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 20</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-21.jpg" alt="Catalogue textile, page 21"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 21</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-22.jpg" alt="Catalogue textile, page 22"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 22</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-23.jpg" alt="Catalogue textile, page 23"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 23</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-24.jpg" alt="Catalogue textile, page 24"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 24</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-25.jpg" alt="Catalogue textile, page 25"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 25</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-26.jpg" alt="Catalogue textile, page 26"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 26</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-27.jpg" alt="Catalogue textile, page 27"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 27</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-28.jpg" alt="Catalogue textile, page 28"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 28</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-29.jpg" alt="Catalogue textile, page 29"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 29</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-30.jpg" alt="Catalogue textile, page 30"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 30</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-31.jpg" alt="Catalogue textile, page 31"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 31</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-32.jpg" alt="Catalogue textile, page 32"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 32</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-33.jpg" alt="Catalogue textile, page 33"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 33</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-34.jpg" alt="Catalogue textile, page 34"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 34</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-35.jpg" alt="Catalogue textile, page 35"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 35</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-36.jpg" alt="Catalogue textile, page 36"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 36</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-37.jpg" alt="Catalogue textile, page 37"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 37</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-38.jpg" alt="Catalogue textile, page 38"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 38</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-39.jpg" alt="Catalogue textile, page 39"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 39</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-40.jpg" alt="Catalogue textile, page 40"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 40</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-41.jpg" alt="Catalogue textile, page 41"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 41</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-42.jpg" alt="Catalogue textile, page 42"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 42</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-43.jpg" alt="Catalogue textile, page 43"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 43</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-44.jpg" alt="Catalogue textile, page 44"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 44</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-45.jpg" alt="Catalogue textile, page 45"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 45</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-46.jpg" alt="Catalogue textile, page 46"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 46</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-47.jpg" alt="Catalogue textile, page 47"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 47</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-48.jpg" alt="Catalogue textile, page 48"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 48</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-49.jpg" alt="Catalogue textile, page 49"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 49</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-50.jpg" alt="Catalogue textile, page 50"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 50</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-51.jpg" alt="Catalogue textile, page 51"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 51</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-52.jpg" alt="Catalogue textile, page 52"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 52</small></div>
      </article>
      <article class="product-card color-card catalog-card swatch-extra">
        <div class="swatch-image"><img loading="lazy" src="assets/catalog-textile-53.jpg" alt="Catalogue textile, page 53"></div>
        <div class="color-caption"><strong>Catalogue textile</strong><small>Page 53</small></div>
      </article>
    </div>
    <p class="pdf-swatch-note" data-i18n="swatchNote">Échantillons photographiés à partir des catalogues fournis. Les mises en situation illustrent les teintes ; les références sont à confirmer sur les échantillons physiques.</p>
    <div class="more-colors">
      <div class="more-icon">i</div>
      <p><strong id="moreColorLead">Pour plus de coloris et d’informations,</strong><br><span id="moreColorSub">merci de nous contacter.</span></p>
      <a class="gold-btn" href="https://wa.me/25377044385" target="_blank" rel="noopener"><span class="whatsapp-mini">◉</span> <span data-i18n="contactUs">Nous contacter</span> <span>→</span></a>
    </div>
  </section>

  <section class="contact" id="contact">
    <div><h2 id="contactTitle">Un projet de stores ou rideaux ?</h2><p id="contactText">Contactez-nous pour choisir votre modèle, vérifier les coloris disponibles et demander un devis personnalisé.</p></div>
    <div class="contact-actions">
      <a class="gold-btn" href="https://wa.me/25377044385" target="_blank" rel="noopener"><span data-i18n="whatsappContact">WhatsApp</span> &nbsp;+253 77 04 43 85</a>
      <a class="save-contact-btn" href="carte-contact.vcf" download="carte-contact.vcf" id="saveContactMain">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></svg>
        <span data-i18n="saveContact">Ajouter à mes contacts</span>
      </a>
    </div>
  </section>
</main>
<footer class="site-footer">
  <div class="powered">Powered by <a class="nw-logo" href="/" dir="ltr" lang="en" aria-label="Noorwan">noorwan<span class="nw-logo-dot">.</span></a></div>
</footer>
<?php partner_foot($prefix, 'partenaires/Abdoulkalek/'); ?>
<script src="<?= e($version('page.js')) ?>"></script>
</body>
</html>
