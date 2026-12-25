<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

// Page Contact, maquette A épurée (M-56) : formulaire réel, enregistré en base, sur un panneau blanc.
// Aucun e-mail envoyé.
current_page('contact');
// Site réduit (page d'attente, 25/12/2026) : ni conseil, ni démonstration, ni livre dans les textes de la page.
$reduced = site_reduced();
$contactLead = $reduced ? 'contact.lead_reduced' : 'contact.lead';
$meta = ['title' => raw('meta.contact_title'), 'description' => raw($reduced ? $contactLead : 'meta.contact_description')];

$form = ContactForm::blank($_GET['universe'] ?? null);
$notice = null;
$sent = isset($_GET['sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = ContactForm::fromInput($_POST);
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $limit = new RateLimit('contact', 5, 3600);

    if (!Csrf::isValid('contact', $_POST['token'] ?? null)) {
        http_response_code(400);
        $notice = 'expired';
    } elseif ($limit->isExceeded($ip)) {
        http_response_code(429);
        header('Retry-After: 3600');
        $notice = 'rate_limited';
    } elseif (($_POST['website'] ?? '') !== '') {
        // Champ piège rempli : un robot. Réponse identique à un succès, rien n'est enregistré.
        $limit->hit($ip);
        header('Location: ' . url('contact', '', ['sent' => 1]), true, 303);
        exit;
    } elseif (!$form->validate()) {
        http_response_code(422);
    } else {
        try {
            $form->save(lang(), $ip, (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
            $limit->hit($ip);
            header('Location: ' . url('contact', '', ['sent' => 1]), true, 303);
            exit;
        } catch (Throwable $exception) {
            error_log('Formulaire de contact : ' . $exception->getMessage());
            http_response_code(500);
            $notice = 'server';
        }
    }
}

$errors = $form->errors;

// En-tête en photo comme Consulting (21/11/2026) : la photo de réunion en fond, titre en HTML par-dessus.
// Elle n'existe qu'en 1200 px : contact-hero-780.webp (recadrée sans redimensionnement) et contact-hero-1200.webp.
// Plus de photo dans le corps de l'en-tête, pour ne pas la montrer deux fois.
$heroPhoto = hero_photo('contact-hero', 'contact.photo_alt', [780, 1200]);

require ROOT_DIR . '/app/layout/header.php';
?>
<section class="page-hero<?= $heroPhoto !== '' ? ' has-photo' : '' ?>" aria-labelledby="page-title">
<?= $heroPhoto !== '' ? '    ' . $heroPhoto . "\n" : '' ?>
    <div class="wrap">
        <p class="eyebrow eyebrow-muted"><?= t('contact.tag') ?></p>
        <h1 id="page-title" class="h1 h1-page"><?= t($reduced ? 'soon.contact' : 'contact.title') ?></h1>
        <p class="lead"><?= t($contactLead) ?></p>
        <p class="cta-mail"><a href="mailto:<?= e(CONTACT_EMAIL) ?>" dir="ltr"><?= e(CONTACT_EMAIL) ?></a></p>
    </div>
</section>

<section class="section section-mist contact-section">
    <div class="wrap contact-wrap">
<?php if ($sent): ?>
        <div class="alert alert-success" role="status" tabindex="-1" data-autofocus>
            <p class="alert-title"><?= t('contact.success_title') ?></p>
            <p><?= t('contact.success_text') ?></p>
            <p><a href="<?= e(url('contact')) ?>"><?= t('contact.success_again') ?></a></p>
        </div>
<?php else: ?>
<?php if ($notice !== null || $errors !== []): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" data-autofocus>
            <p class="alert-title"><?= t('contact.errors_title') ?></p>
            <p><?= $notice !== null ? t('contact.errors.' . $notice) : t('contact.errors_summary') ?></p>
<?php if ($errors !== []): ?>
            <ul>
<?php foreach ($errors as $field => $error): ?>
                <li><a href="#field-<?= e($field) ?>"><?= t('contact.errors.' . $error) ?></a></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
        </div>
<?php endif; ?>
<?php require ROOT_DIR . '/app/layout/contact-form.php'; ?>
<?php endif; ?>
    </div>
</section>
<?php require ROOT_DIR . '/app/layout/footer.php';
