<?php

declare(strict_types=1);

// Formulaire de contact, seule source : page Contact et bas de l'accueil (22/12/2026). Attend $form (ContactForm).
// Il est toujours envoyé à la page Contact, qui contrôle, enregistre et affiche erreurs ou confirmation ; jeton signé, sans session.
$errors = $form->errors;
$v = $form->values;

// Attributs d'accessibilité d'un champ : lien vers son message d'erreur.
$invalid = static fn (string $field): string => isset($errors[$field])
    ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"'
    : '';
$errorText = static fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error" id="' . e($field) . '-error">' . t('contact.errors.' . $errors[$field]) . '</p>'
    : '';
?>
        <form class="contact-form" method="post" action="<?= e(url('contact')) ?>" aria-label="<?= t('contact.form_label') ?>" novalidate>
            <input type="hidden" name="token" value="<?= e(Csrf::token('contact')) ?>">
            <p class="form-note"><?= t('contact.required_note') ?></p>

            <div class="field">
                <label for="field-name"><?= t('contact.name') ?></label>
                <input id="field-name" name="name" type="text" autocomplete="name" maxlength="120" required value="<?= e($v['name']) ?>"<?= $invalid('name') ?>>
                <?= $errorText('name') ?>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="field-email"><?= t('contact.email') ?></label>
                    <input id="field-email" name="email" type="email" autocomplete="email" maxlength="190" required dir="ltr" value="<?= e($v['email']) ?>"<?= $invalid('email') ?>>
                    <?= $errorText('email') ?>
                </div>
                <div class="field">
                    <label for="field-phone"><?= t('contact.phone') ?> <span class="optional">(<?= t('contact.optional') ?>)</span></label>
                    <input id="field-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" dir="ltr" value="<?= e($v['phone']) ?>"<?= $invalid('phone') ?>>
                    <?= $errorText('phone') ?>
                </div>
            </div>

<?php if (site_reduced()): ?>
<?php // Site réduit (25/12/2026) : les univers du futur site ne sont pas montrés ; la demande est classée « Autre ». ?>
            <input type="hidden" name="universe" value="autre">
<?php else: ?>
            <div class="field">
                <label for="field-universe"><?= t('contact.universe') ?></label>
                <select id="field-universe" name="universe" required<?= $invalid('universe') ?>>
                    <option value=""><?= t('contact.universe_placeholder') ?></option>
<?php foreach (ContactForm::UNIVERSES as $universe): ?>
                    <option value="<?= e($universe) ?>"<?= $v['universe'] === $universe ? ' selected' : '' ?>><?= t('contact.universes.' . $universe) ?></option>
<?php endforeach; ?>
                </select>
                <?= $errorText('universe') ?>
            </div>
<?php endif; ?>

            <div class="field">
                <label for="field-message"><?= t('contact.message') ?></label>
                <textarea id="field-message" name="message" rows="6" maxlength="5000" required<?= $invalid('message') ?>><?= e($v['message']) ?></textarea>
                <?= $errorText('message') ?>
            </div>

            <!-- Champ piège : invisible pour les personnes, rempli par les robots. -->
            <div class="hp" aria-hidden="true">
                <label for="field-website"><?= t('contact.honeypot') ?></label>
                <input id="field-website" name="website" type="text" tabindex="-1" autocomplete="off" value="">
            </div>

            <fieldset class="consents">
                <legend><?= t('contact.consents_legend') ?></legend>
                <label class="check">
                    <input type="checkbox" name="consent_offers" value="1"<?= $v['consent_offers'] ? ' checked' : '' ?>>
                    <span><?= t('contact.consent_offers') ?></span>
                </label>
                <label class="check">
                    <input type="checkbox" name="consent_partners" value="1"<?= $v['consent_partners'] ? ' checked' : '' ?>>
                    <span><?= t('contact.consent_partners') ?></span>
                </label>
                <p class="form-note"><?= t('contact.consent_hint') ?></p>
            </fieldset>

            <div class="form-submit">
                <button class="btn btn-blue" type="submit"><?= t('contact.submit') ?> <span aria-hidden="true"><?= t('common.arrow') ?></span></button>
                <p class="form-note"><?= t('contact.privacy_note') ?> <a href="<?= e(url('confidentialite')) ?>"><?= t('contact.privacy_link') ?></a></p>
            </div>
        </form>
