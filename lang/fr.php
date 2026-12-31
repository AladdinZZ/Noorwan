<?php

declare(strict_types=1);

// Chaînes françaises (langue de référence). Pas de tiret cadratin.

return [
    'meta' => [
        'home_title' => 'Noorwan : conseil, solutions et édition',
        'home_description' => 'Partir d\'un besoin réel, livrer vite, améliorer ensuite.',
        'edition_title' => 'Édition | Noorwan',
        'edition_description' => 'Noorwan Édition accompagne les auteurs jusqu\'à la publication sur Amazon et publie ses collections {méta}Physique et Chemins de l\'Âme.',
        'solutions_title' => 'Solutions | Noorwan',
        'solutions_description' => 'Des logiciels pour les entreprises, conçus pour le téléphone d\'abord et disponibles en trois langues.',
        'contact_title' => 'Contact | Noorwan',
        'contact_description' => 'Conseil, démonstration d\'une solution ou publication d\'un livre : écrivez à Noorwan.',
        'mentions_title' => 'Mentions légales | Noorwan',
        'mentions_description' => 'Mentions légales du site noorwan.com.',
        'privacy_title' => 'Confidentialité | Noorwan',
        'privacy_description' => 'Comment Noorwan traite les données transmises par le formulaire de contact.',
        'cookies_title' => 'Cookies | Noorwan',
        'cookies_description' => 'Cookies de noorwan.com : mesure d\'audience seulement avec votre accord, choix gardé six mois.',
        'consulting_title' => 'Consulting | Noorwan',
        'connect_title' => 'Connect | Noorwan',
        'connect_description' => 'Connect : un seul compte, avec votre numéro de téléphone, pour tous les sites du groupe Noorwan, pour vous comme pour votre entreprise.',
    ],
    'nav' => [
        'consulting' => 'Consulting',
        'solutions' => 'Solutions',
        'edition' => 'Édition',
        'contact' => 'Contact',
        'connect' => 'Connect',
        'skip' => 'Aller au contenu',
        'home_label' => 'Noorwan, accueil',
        'main_label' => 'Navigation principale',
        'mobile_label' => 'Navigation mobile',
        'footer_label' => 'Pied de page',
        'lang_label' => 'Langue',
        'menu' => 'Menu',
        'theme_to_dark' => 'Passer en sombre',
        'theme_to_light' => 'Passer en clair',
        // Charte commune (M-118, M-120) : volet du menu, volet de connexion, bouton « Connexion » de l'en-tête.
        'home' => 'Accueil',
        'close' => 'Fermer',
        'sign_in' => 'Connexion',
        'menu_panel_label' => 'Menu du site',
    ],
    'common' => [
        'foot_line' => 'Des idées pour des solutions concrètes.',
        'copy' => '© :year Noorwan SARL',
        'arrow' => '→',
        'arrow_up' => '↗',
        'list_sep' => ', ',
        'colon' => ' : ',
        'learn_more' => 'En savoir plus',
        'brand' => 'Noorwan',
    ],
    // Lanceur des sites (M-121), mêmes libellés que sur Reserva.
    'launcher' => [
        'title' => 'Sites Noorwan',
        'account' => 'Mon compte Connect',
        'noorwan' => 'Noorwan',
        'connect' => 'Connect',
        'reserva' => 'Reserva',
        'inteek' => 'Inteek',
        'onepay' => 'OnePay',
        'zayn' => 'Zayn',
    ],
    // Installer le site sans magasin (M-132), textes repris de Reserva.
    'install' => [
        'title' => 'Installer l\'application Noorwan',
        'text' => 'Elle s\'ouvre comme une application, sans passer par un magasin, et se met à jour toute seule.',
        'ios_share' => 'Touchez le bouton Partager',
        'ios_home' => 'puis « Sur l\'écran d\'accueil »',
        'now' => 'Installer',
        'later' => 'Plus tard',
        'menu' => 'Installer l\'application',
    ],
    // Page hors ligne du service worker (public/offline.html, recopiée telle quelle : test 7).
    'offline' => [
        'title' => 'Pas de connexion',
        'text' => 'Impossible d\'afficher Noorwan pour le moment. Vérifiez votre connexion Internet, puis réessayez.',
        'retry' => 'Réessayer',
    ],
    'legal_nav' => [
        'mentions' => 'Mentions légales',
        'privacy' => 'Confidentialité',
        'cookies' => 'Cookies',
    ],
    // Page d'attente à la place de l'accueil (COMING_SOON, demande de Marwan du 01/12/2026). La signature du
    // groupe (« line ») est la même dans les trois langues (demande de Marwan du 23/12/2026).
    'soon' => [
        'title' => 'Noorwan | Connecting Solutions',
        'line' => 'Connecting Solutions',
        'zayn' => 'Votre prof en poche',
        'connect' => 'Chez Noorwan, avec le même compte',
        'next' => 'Bientôt',
        'open' => 'Ouvrir',
        'contact' => 'Nous contacter',
    ],
    // Bandeau de l'aperçu du site (PREVIEW_TOKEN, demande de Marwan du 01/12/2026).
    // Liste des partenaires (/partenaires/, hors des moteurs, demande de Marwan du 01/12/2026).
    'partners' => [
        'title' => 'Partenaires | Noorwan',
        'h1' => 'Partenaires',
    ],
    'preview' => [
        'label' => 'Aperçu',
        'leave' => 'Quitter l\'aperçu',
    ],
    'home' => [
        'lead' => 'Partir d\'un besoin réel, livrer vite, améliorer ensuite.',
        'btn_explore' => 'Découvrir nos expertises',
        'btn_talk' => 'Parlons de votre projet',
        'motto' => 'Une vision claire. Des étapes concrètes.',
        'univers' => [
            'consulting' => ['title' => 'Consulting', 'text' => 'Clarifier votre positionnement, choisir vos priorités et mener vos projets numériques jusqu\'au résultat : stratégie, marketing digital, eCommerce, formation.'],
            'solutions' => ['title' => 'Solutions', 'text' => 'Des logiciels pour les tâches qui reviennent chaque jour. Sur téléphone d\'abord, en trois langues.'],
            'edition' => ['title' => 'Édition', 'text' => 'De la relecture du manuscrit à la mise en ligne sur Amazon, nous accompagnons les auteurs. Et nous publions nos propres collections.'],
        ],
        // A VALIDER PAR MARWAN : phrase d'auteur (d'après les présentations d'Harmonie et de Lumière) et « Pourquoi Noorwan » (v3 ; v7 : plus de « trois métiers » ni « trois univers » ; v8 : point 2 « Nos savoir-faire », phrases qui nommaient conseil, logiciel et édition retirées).
        'author_line' => 'Une trilogie entre science et spiritualité : de l\'origine du monde à la conscience humaine, elle cherche le fil qui relie la raison, la foi et le mystère.',
        'why_h' => 'Une même exigence, quel que soit le projet',
        'why_eyebrow' => 'Pourquoi Noorwan',
        'why_text' => 'Partir du besoin réel et livrer ce qui sert.',
        'why_points' => [
            ['title' => 'Né à Djibouti, ouvert sur le monde', 'text' => 'Noorwan est né à Djibouti et se construit avec une vocation internationale.'],
            ['title' => 'Nos savoir-faire', 'text' => 'Ce que nous apprenons dans un domaine sert les autres.'],
            ['title' => 'Des outils pensés pour l\'Afrique', 'text' => 'Nos solutions sont conçues pour le téléphone d\'abord, en français, en anglais et en arabe.'],
        ],
        'app_h' => 'De l\'idée à l\'action',
        'steps' => [
            ['title' => 'Partir du terrain', 'text' => 'Nous regardons d\'abord comment vous travaillez aujourd\'hui et ce qui vous fait perdre du temps. Le besoin réel passe avant l\'idée.'],
            ['title' => 'Construire vite', 'text' => 'Une première version simple, mise rapidement entre les mains des personnes qui s\'en serviront. On apprend plus en l\'utilisant qu\'en la décrivant.'],
            ['title' => 'Faire tourner, puis améliorer', 'text' => 'Une fois en service, nous écoutons les retours, corrigeons et ajoutons ce qui manque, une étape après l\'autre.'],
        ],
        'cons_lead' => 'Vingt ans de digital, de marketing et d\'eCommerce au service d\'une question simple : quelle est la prochaine étape utile pour votre projet ?',
        'expertises' => [
            ['title' => 'Stratégie et structuration de projet', 'text' => 'Fixer l\'objectif, choisir les priorités et découper le projet en étapes tenables.'],
            ['title' => 'Marketing digital et présence en ligne', 'text' => 'Un positionnement clair, des contenus réguliers, des campagnes suivies.'],
            ['title' => 'E-commerce et parcours client', 'text' => 'Une boutique en ligne simple à utiliser, du choix du produit au paiement.'],
            ['title' => 'Développement web et outils numériques', 'text' => 'Sites, applications et outils internes, construits pour être entretenus.'],
            ['title' => 'Formation', 'text' => 'Des séances pratiques pour que vos équipes se servent elles-mêmes des outils, sur site ou à distance.'],
        ],
        'cons_app_h' => 'Clarifier avant d\'accélérer.',
        'cons_app' => 'Une étape utile livrée vaut mieux qu\'un grand plan sur le papier.',
        'sol_h' => 'Des logiciels pour tous',
        'sol_btn' => 'Découvrir nos solutions',
        'products_label' => 'Nos solutions',
        // Grille des produits (maquette A, M-56 ; 15/12/2026 : Connect, Reserva, Inteek, Zayn). Liste fermée : jamais le site de paiement (lanceur seulement) ni l'IA du groupe.
        'products' => [
            'reserva' => ['cat' => 'eBusiness', 'name' => 'Reserva', 'text' => '', 'confidential' => true],
            'connect' => ['cat' => 'Numérique', 'name' => 'Connect', 'text' => '', 'confidential' => false],
            'inteek' => ['cat' => 'Ressources humaines', 'name' => 'Inteek', 'text' => 'Du recrutement à la gestion des équipes, les RH simplifiées.', 'confidential' => false],
            'zayn' => ['cat' => 'Éducation', 'name' => 'Zayn', 'text' => 'L\'école en ligne, de la 4e année à la 3e, pour les élèves de Djibouti.', 'confidential' => false],
        ],
        'soon_label' => 'Bientôt',
        'soon' => ['Immobilier', 'Shopping'],
        'confidential' => 'Confidentiel',
        'ed_h' => 'Des livres, du manuscrit à Amazon',
        'ed_btn' => 'Publier votre livre',
        'ed_btn_catalogue' => 'Voir le catalogue',
        'cta_h' => 'Un projet en tête ?',
        'cta_text' => 'Un conseil, une démonstration ou un livre à publier : dites-nous où vous en êtes, nous vous répondons.',
        'cta_btn' => 'Parlons de votre projet',
    ],
    'books' => [
        'soon' => 'À paraître',
        'cover_alt' => 'Couverture : :title',
        'items' => [
            'harmonie' => [
                'sub' => '{méta}Physique · Tome 1',
                'lead' => 'Ce livre explore l\'ordre de la création, de l\'univers à l\'homme.',
                'summary' => 'Il met en regard les découvertes scientifiques (cosmos, vie, conscience) et les enseignements révélés à travers les prophètes. Il montre comment l\'homme retrouve sa juste place lorsqu\'il vit en accord avec l\'ordre voulu par le Créateur.',
            ],
            'lumiere' => [
                'sub' => '{méta}Physique · Tome 2',
                'lead' => 'La lumière comme réalité centrale de la création et de la révélation.',
                'summary' => 'Il aborde la lumière physique, la perception humaine et la Lumière divine évoquée dans les Écritures, en montrant comment les prophètes ont été des récepteurs et des transmetteurs de cette clarté.',
            ],
            'vibration' => ['sub' => '{méta}Physique · Tome 3, à paraître'],
            'le-mal' => [
                'sub' => 'Les 7 degrés de l\'Ombre',
                'lead' => 'Analyse des 7 degrés de l\'Ombre et de la conscience obscurcie.',
                'summary' => 'Ce livre analyse comment la conscience s\'obscurcit par la peur, le manque et l\'oubli de Dieu. Il détaille les mécanismes intérieurs qui éloignent l\'homme de sa nature lumineuse.',
            ],
            'le-bien' => [
                'sub' => 'Les 7 degrés de la Lumière',
                'lead' => 'L\'éveil progressif du cœur et les 7 degrés de la Lumière.',
                'summary' => 'Cet ouvrage décrit le chemin inverse du Mal : l\'éveil progressif du cœur, la clarté de l\'intention et le retour à la droiture. Il guide le lecteur vers une spiritualité incarnée et positive.',
            ],
            'etre-pour-avoir' => [
                'sub' => 'Essai philosophique',
                'lead' => 'Essai philosophique sur la possession et l\'existence.',
                'summary' => 'Ce livre interroge le rapport à la possession et rappelle que l\'équilibre ne se trouve que lorsque l\'Avoir reste au service de l\'Être, conformément à l\'éthique enseignée par les prophètes.',
            ],
            // A VALIDER PAR MARWAN : annonce de la collection Ikra.M (le titre reste en français dans les trois langues).
            'belles-manieres' => [
                'sub' => 'Collection Ikra.M · Volume 1',
                'lead' => 'Un livre de coloriage pour les enfants de 6 à 8 ans.',
                'summary' => '15 morales autour de la bienveillance, du respect et de la gratitude, un guide pour les parents et 3 niveaux de difficulté.',
            ],
        ],
    ],
    'edition' => [
        // Texte alternatif de la photo d'en-tête (edition-hero), à écrire quand Marwan dépose l'image.
        'hero_alt' => '[À FOURNIR : description de la photo d\'en-tête de la page Édition]',
        'tag' => 'Noorwan Édition',
        'title' => 'De votre manuscrit à votre livre sur Amazon',
        'lead' => 'Noorwan Édition accompagne les auteurs à chaque étape, jusqu\'à la publication de leur livre sur Amazon. Nos propres collections, {méta}Physique et Chemins de l\'Âme, en sont la preuve.',
        'btn_publish' => 'Publier votre livre',
        'btn_catalogue' => 'Voir le catalogue',
        // A VALIDER PAR MARWAN : contenu des quatre étapes de la prestation.
        'service_eyebrow' => 'La prestation',
        'service_title' => 'Quatre étapes jusqu\'à la publication',
        'service_lead' => 'Votre manuscrit est terminé ou encore en chantier : nous reprenons là où vous en êtes.',
        'service_steps' => [
            ['title' => 'Manuscrit', 'text' => 'Relecture de votre texte, conseils de structure et corrections, pour un manuscrit prêt à publier.'],
            ['title' => 'Mise en forme', 'text' => 'Mise en page de l\'intérieur du livre, en version imprimée et en version numérique.'],
            ['title' => 'Couverture', 'text' => 'Une couverture à l\'image de votre livre, aux formats demandés par Amazon.'],
            ['title' => 'Mise en ligne', 'text' => 'Création de la fiche du livre sur Amazon, choix des catégories et du prix, publication.'],
        ],
        'catalogue_eyebrow' => 'Catalogue',
        'catalogue_title' => 'Nos collections',
        'collections' => [
            'metaphysique' => [
                'name' => '{méta}Physique',
                'text' => 'Cette collection propose une lecture croisée entre science et révélation, en montrant que les lois de la création et les messages transmis par les prophètes procèdent d\'une même source. L\'approche s\'inscrit dans la continuité des révélations, depuis les premiers prophètes jusqu\'au Sceau de la prophétie, sans jamais les opposer au savoir rationnel.',
            ],
            'chemins' => [
                'name' => 'Chemins de l\'Âme',
                'text' => 'Cette collection est plus intérieure et éthique. Elle s\'intéresse au cheminement du cœur humain, à ses égarements et à son redressement, à la lumière des enseignements révélés.',
            ],
        ],
        'buy' => 'Acheter sur Amazon',
        'buy_label' => 'Acheter :title sur Amazon',
        'writing' => 'En cours de rédaction',
        'also_in_english' => 'Disponible aussi en anglais',
        // Texte à fournir par Marwan (laissé en français, surligné).
        'upcoming' => 'Prochainement',
    ],
    // Page Noorwan Connect (v5) : TEXTES PROPOSÉS PAR MAESTRO, À VALIDER PAR MARWAN. Aucune promesse de date pour les partenaires.
    'connect' => [
        'tag' => 'Connect',
        'title' => 'Un seul compte pour tous les services Noorwan',
        'lead' => 'Un compte par personne, avec votre numéro de téléphone. Il vous ouvre les sites du groupe, pour vous comme pour votre entreprise.',
        'btn_create' => 'Créer mon compte',
        'already' => 'J\'ai déjà un compte',
        'personal_tag' => 'Pour les particuliers',
        'personal_h' => 'Entrez partout avec le même compte',
        'personal_text' => 'Suivre les cours de votre enfant, suivre une demande : sur chaque site du groupe, « Continuer avec Noorwan » vous fait entrer sans créer de nouveau compte.',
        'personal_points' => [
            ['title' => 'Un geste pour entrer', 'text' => 'Déjà connecté sur votre téléphone ? Vous entrez dans un autre site du groupe sans ressaisir de code.'],
            ['title' => 'Vos informations à un seul endroit', 'text' => 'Votre nom, votre numéro et votre langue se changent une fois, dans votre compte, pour tous les sites.'],
            ['title' => 'Un numéro, un compte', 'text' => 'Le même numéro ne peut pas ouvrir deux comptes : votre compte reste le vôtre.'],
        ],
        'pro_tag' => 'Pour les professionnels',
        'pro_h' => 'Gérez votre entreprise avec la même entrée',
        'pro_text' => 'Vous représentez une entreprise, une association ou une administration ? Ajoutez un compte professionnel à votre compte. Un particulier n\'en a pas besoin.',
        'pro_points' => [
            ['title' => 'Le compte professionnel', 'text' => 'Il porte votre entreprise et vos droits dans chaque service : propriétaire ou administrateur.'],
            ['title' => 'Les établissements', 'text' => 'Chaque lieu de votre entreprise a sa place : une boutique, une agence, un cabinet.'],
            ['title' => 'L\'équipe', 'text' => 'Invitez vos collaborateurs par leur numéro. Chacun entre avec son propre compte et le rôle que vous lui donnez.'],
        ],
        'pro_note' => 'En entrant dans un service, vous choisissez à quel titre : pour vous, ou pour l\'une de vos entreprises.',
        'phone_tag' => 'Sans mot de passe',
        'phone_h' => 'Votre numéro suffit',
        'phone_text' => 'Pas de mot de passe à retenir. Vous recevez un code sur votre téléphone, vous le saisissez, et vous êtes entré.',
        'phone_steps' => [
            ['title' => 'Votre numéro', 'text' => 'Choisissez votre pays, puis saisissez votre numéro de téléphone.'],
            ['title' => 'Le code', 'text' => 'Saisissez le code reçu par SMS. Il ne sert qu\'une fois.'],
            ['title' => 'C\'est fait', 'text' => 'Sur un appareil de confiance, votre session reste ouverte : la fois suivante, un geste suffit.'],
        ],
        'data_tag' => 'Vos données',
        'data_h' => 'Vos données restent à vous',
        'data_text' => 'Votre compte ne sert qu\'à vous faire entrer. Vous voyez ce que chaque site reçoit, et vous pouvez tout arrêter.',
        'data_points' => [
            ['title' => 'Ce que les sites reçoivent', 'text' => 'Un site du groupe reçoit votre nom. Votre numéro, seulement si vous l\'acceptez.'],
            ['title' => 'Vous gardez la main', 'text' => 'Vos informations, vos appareils connectés et les services que vous utilisez se consultent dans votre compte Connect.'],
            ['title' => 'Supprimer votre compte', 'text' => 'Depuis votre compte Connect, quand vous le souhaitez. Vous avez 30 jours pour changer d\'avis ; ensuite, vos données personnelles sont effacées.'],
        ],
        'partner_tag' => 'Bientôt',
        'partner_h' => 'Pour les entreprises partenaires',
        'partner_text' => 'Une entreprise hors du groupe pourra proposer « Se connecter avec Noorwan » sur son site. Ses clients entreront avec leur numéro, sans nouveau compte, et autoriseront une seule fois ce site à connaître leur nom.',
        'partner_btn' => 'Être tenu informé',
        'final_h' => 'Créez votre compte Connect',
        'final_text' => 'Votre numéro de téléphone suffit.',
        // Bouton commun à tous les sites (M-116), toujours bleu.
        'continue' => 'Continuer avec Noorwan',
    ],
    // Page Consulting (v6) : TEXTES A VALIDER PAR MARWAN. Le titre, l'introduction et les expertises sont ceux de l'accueil (home.cons_*).
    'consulting' => [
        // Texte alternatif de la photo d'en-tête (consulting-hero, image Canva sans texte, 20/11/2026).
        'hero_alt' => 'Illustration : des fils emmêlés passent par une lentille et deviennent une flèche dorée vers des colonnes qui montent, à côté d\'un plan annoté et d\'une boussole.',
        'tag' => 'Noorwan Consulting',
        'expertises_title' => 'Nos expertises',
        'accomp_tag' => 'Accompagnement et édition',
        // Accompagnement à l'écriture : texte validé par Marwan (v8, 18/11/2026), traduit dans le même ton.
        'writing' => 'Vous avez un livre en tête, ou un manuscrit en cours. Nous vous aidons à le mener au bout : clarifier l\'idée et le plan, relire chapitre après chapitre, corriger, puis préparer la mise en page et la publication. Vous restez l\'auteur ; nous tenons le cap et le calendrier avec vous.',
    ],
    // Page Solutions : TEXTES A VALIDER PAR MARWAN. Le titre est celui de l'accueil (home.sol_h).
    'solutions' => [
        // Texte alternatif de la photo d'en-tête (solutions-hero), à écrire quand Marwan dépose l'image.
        'hero_alt' => 'Illustration : des cubes bleus et transparents assemblés autour d\'un cube lumineux, reliés à trois pictogrammes.',
        // Textes alternatifs des captures d'écran des applications (assets/img/ecrans, 20/12/2026).
        'screen_alt' => [
            'connect' => 'Capture d\'écran de Connect sur un téléphone : sa page de présentation.',
            'reserva' => 'Capture d\'écran de Reserva sur un téléphone : la page publique d\'un établissement.',
            'inteek' => 'Capture d\'écran d\'Inteek sur un téléphone : son accueil.',
            'zayn' => 'Capture d\'écran de Zayn sur un téléphone : son accueil.',
        ],
        'tag' => 'Noorwan Solutions',
        'connect_text' => 'Un seul compte pour tous les services Noorwan.',
        'connect_link' => 'Découvrir Connect',
        // Catégorie de la carte Noorwan Connect (comme « eBusiness » pour Reserva) : à fournir par Marwan.
        'btn_demo' => 'Demander une présentation',
        'approach_title' => 'Notre façon de faire',
        'principles' => [
            ['title' => 'Simples à prendre en main', 'text' => 'Des outils clairs, utilisables dès le premier jour, sans longue formation.'],
            ['title' => 'Conçus avec le terrain', 'text' => 'Chaque outil part des besoins réels des entreprises et de leur façon de travailler.'],
            ['title' => 'Un accompagnement dans la durée', 'text' => 'Une équipe qui vous suit, de la mise en place aux améliorations.'],
        ],
        'inteek_lead' => 'Les ressources humaines en modules, à activer selon les besoins de votre entreprise.',
        'inteek_text' => 'Vous commencez par les modules qui comptent pour vous et ajoutez les autres quand le besoin se présente.',
        'modules_title' => 'Les modules',
        'modules' => ['Recrutement et base de CV', 'Enquêtes auprès des équipes', 'Congés', 'Pointage', 'Dossiers du personnel'],
        'on_request' => 'Présentation sur rendez-vous.',
    ],
    'contact' => [
        'tag' => 'Contact',
        'title' => 'Parlons de votre projet',
        'photo_alt' => 'Trois personnes en réunion autour d\'une table, un ordinateur portable ouvert devant elles.',
        'lead' => 'Conseil, démonstration d\'une solution ou publication d\'un livre : écrivez-nous, votre message est transmis à l\'équipe concernée.',
        'lead_reduced' => 'Une question sur Zayn ou Connect, un projet : écrivez-nous, nous vous répondrons à l\'adresse que vous donnez.',
        'form_label' => 'Formulaire de contact',
        'required_note' => 'Tous les champs sont obligatoires, sauf mention contraire.',
        'name' => 'Nom',
        'email' => 'Adresse e-mail',
        'phone' => 'Téléphone',
        'optional' => 'facultatif',
        'universe' => 'Votre demande concerne',
        'universe_placeholder' => 'Choisir',
        'universes' => [
            'consulting' => 'Consulting',
            'solutions' => 'Solutions',
            'edition' => 'Édition',
            'autre' => 'Autre',
        ],
        'message' => 'Message',
        'consents_legend' => 'Vos préférences (facultatif)',
        'consent_offers' => 'Recevoir les offres de Noorwan',
        'consent_partners' => 'Recevoir les offres de partenaires de Noorwan',
        'consent_hint' => 'Vous pouvez retirer votre accord à tout moment.',
        'honeypot' => 'Ne pas remplir ce champ',
        'submit' => 'Envoyer le message',
        'privacy_note' => 'Vos données servent à traiter votre demande et, si vous l\'acceptez, à vous adresser des offres.',
        'privacy_link' => 'Voir la politique de confidentialité',
        'success_title' => 'Merci, votre message a bien été envoyé.',
        'success_text' => 'L\'équipe concernée vous répondra à l\'adresse indiquée.',
        'success_again' => 'Envoyer un autre message',
        'errors_title' => 'Le message n\'a pas été envoyé.',
        'errors_summary' => 'Merci de corriger les champs signalés.',
        'errors' => [
            'name_required' => 'Indiquez votre nom.',
            'name_length' => 'Le nom doit compter entre 2 et 120 caractères.',
            'email_required' => 'Indiquez votre adresse e-mail.',
            'email_invalid' => 'Cette adresse e-mail n\'est pas valide.',
            'phone_invalid' => 'Ce numéro n\'est pas valide (chiffres, espaces et + uniquement).',
            'universe_required' => 'Choisissez l\'objet de votre demande.',
            'message_required' => 'Écrivez votre message.',
            'message_length' => 'Le message doit compter entre 10 et 5 000 caractères.',
            'expired' => 'Le formulaire a expiré. Vérifiez vos informations et envoyez à nouveau.',
            'rate_limited' => 'Trop d\'envois depuis votre connexion. Réessayez dans une heure.',
            'server' => 'Une erreur technique empêche l\'envoi. Réessayez dans quelques minutes.',
        ],
    ],
    // Choix de cookies commun à tous les sites Noorwan (M-129, texte commun de la charte).
    'consent' => [
        'title' => 'Cookies',
        'text' => 'Noorwan utilise des cookies pour mesurer l\'audience de ses sites et, si vous l\'acceptez, pour la publicité. Votre choix vaut pour tous les sites Noorwan.',
        'more' => 'En savoir plus',
        'accept_all' => 'Tout accepter',
        'refuse_all' => 'Tout refuser',
        'choose' => 'Choisir',
        'panel_title' => 'Cookies',
        'panel_lead' => 'Votre choix vaut pour tous les sites Noorwan. Vous pouvez le changer à tout moment avec « Gérer les cookies ».',
        'analytics' => 'Mesure d\'audience',
        'analytics_hint' => 'Les pages visitées, pour améliorer les sites, sans votre nom, votre numéro ni votre e-mail.',
        'ads' => 'Publicité',
        'ads_hint' => 'Mesurer et montrer les publicités de Noorwan.',
        'save' => 'Enregistrer',
        'manage' => 'Gérer les cookies',
        'manage_title' => 'Gérer vos choix',
        'state_line' => ':name : :state',
        'state_on' => 'acceptée',
        'state_off' => 'refusée',
        'state_none' => 'Vous n\'avez pas encore fait de choix : ni mesure d\'audience ni publicité.',
    ],
    // Pages légales : A FAIRE RELIRE PAR UN JURISTE.
    'legal' => [
        'eyebrow' => 'Informations légales',
        'updated' => 'Dernière mise à jour : 31 décembre 2026',
        'mentions' => [
            'title' => 'Mentions légales',
            'intro' => 'Informations sur l\'éditeur et l\'hébergeur du site noorwan.com.',
            'sections' => [
                [
                    'title' => 'Éditeur',
                    'body' => [
                        'Ce site est édité par :',
                        [
                            'list' => [
                                'Noorwan SARL, société à responsabilité limitée soumise au droit de Djibouti, en cours de création ;',
                                'Siège : Plateau du Marabout, Djibouti ;',
                                'Contact : contact@noorwan.com',
                            ],
                        ],
                        'Le capital, le numéro au registre du commerce et le numéro d\'identification fiscale seront écrits ici dès l\'immatriculation de la société.',
                    ],
                ],
                [
                    'title' => 'Directeur de la publication',
                    'body' => [
                        'Le gérant de Noorwan SARL, joignable à contact@noorwan.com.',
                    ],
                ],
                [
                    'title' => 'Hébergement',
                    'body' => [
                        'IONOS SARL, 7 place de la Gare, 57200 Sarreguemines, France. Téléphone : +33 9 70 80 89 11.',
                    ],
                ],
                [
                    'title' => 'Propriété intellectuelle',
                    'body' => [
                        'L\'ensemble des contenus du site (textes, logo, images) est protégé par le droit d\'auteur et le droit des marques. Toute reproduction ou réutilisation, totale ou partielle, sans l\'autorisation écrite préalable de Noorwan est interdite.',
                    ],
                ],
                [
                    'title' => 'Liens vers d\'autres sites',
                    'body' => [
                        'Le site contient des liens vers d\'autres sites. Noorwan n\'est pas responsable du contenu de ces sites ni de la manière dont ils traitent vos données.',
                    ],
                ],
                [
                    'title' => 'Données personnelles et cookies',
                    'body' => [
                        'Le traitement des données envoyées par le formulaire de contact est décrit dans la page Confidentialité. La mesure d\'audience, soumise à votre accord, est décrite dans la page Cookies.',
                    ],
                ],
            ],
        ],
        'privacy' => [
            'title' => 'Politique de confidentialité',
            'intro' => 'Quelles données Noorwan collecte sur noorwan.com, pourquoi, combien de temps elles sont conservées et comment exercer vos droits. Cette politique s\'appuie sur le Règlement général sur la protection des données (RGPD).',
            'sections' => [
                [
                    'title' => 'Responsable du traitement',
                    'body' => [
                        'Le responsable du traitement est Noorwan SARL, société en cours de création, Plateau du Marabout, Djibouti, éditeur du site noorwan.com.',
                        'Pour toute question sur vos données : contact@noorwan.com, ou le formulaire de la page Contact.',
                    ],
                ],
                [
                    'title' => 'Données collectées',
                    'body' => [
                        'Le site collecte des données dans deux cas seulement. Lorsque vous envoyez le formulaire de contact :',
                        [
                            'list' => [
                                'votre nom et votre adresse e-mail ;',
                                'votre numéro de téléphone, seulement si vous le donnez ;',
                                'l\'objet de votre demande et votre message ;',
                                'vos choix concernant les offres de Noorwan et celles de ses partenaires, avec la version du texte de consentement affiché ;',
                                'la langue du site, la date et l\'heure de l\'envoi, et le type de navigateur utilisé ;',
                                'une empreinte chiffrée et irréversible de votre adresse IP, calculée avec une clé secrète. L\'adresse IP elle-même n\'est jamais enregistrée.',
                            ],
                        ],
                        'Lorsque vous acceptez la mesure d\'audience : Google Analytics enregistre, de façon statistique, les pages vues, la durée de la visite, le type d\'appareil et de navigateur, le pays approximatif et le site d\'où vous venez. Google Analytics 4 n\'enregistre pas votre adresse IP.',
                        'Sans votre accord, aucune de ces données n\'est collectée et aucun script de Google n\'est chargé. Aucun profilage ; la publicité seulement si vous l\'acceptez aussi. Les pages, les images et les polices de caractères sont servies par le site lui-même.',
                    ],
                ],
                [
                    'title' => 'Pourquoi ces données sont utilisées',
                    'body' => [
                        [
                            'list' => [
                                'Répondre à votre demande. Base légale : les mesures précontractuelles prises à votre demande, ou l\'intérêt légitime de Noorwan à répondre aux messages reçus.',
                                'Vous adresser les offres de Noorwan, seulement si vous avez coché la case correspondante. Base légale : votre consentement.',
                                'Vous adresser les offres des partenaires de Noorwan, seulement si vous avez coché la case correspondante. Base légale : votre consentement. Aucune donnée n\'est transmise à un partenaire à ce jour. La liste des partenaires sera publiée ici avant toute transmission.',
                                'Mesurer la fréquentation du site pour l\'améliorer, seulement si vous l\'acceptez. Base légale : votre consentement.',
                                'Mesurer et montrer les publicités de Noorwan, seulement si vous l\'acceptez aussi. Base légale : votre consentement.',
                                'Protéger le formulaire contre les abus (limite d\'envois, empreinte de l\'adresse IP). Base légale : l\'intérêt légitime de Noorwan à la sécurité du site.',
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'Qui reçoit vos données',
                    'body' => [
                        'Vos données sont réservées aux équipes de Noorwan chargées de traiter votre demande. Elles sont stockées sur un serveur IONOS et pourront être reprises dans l\'outil interne de gestion de la relation client de Noorwan. Elles ne sont ni vendues ni louées.',
                        'Les données de mesure d\'audience sont traitées par Google Ireland Limited (Google Analytics), sous-traitant de Noorwan. Elles peuvent être transférées aux États-Unis, dans le cadre du Data Privacy Framework entre l\'Union européenne et les États-Unis.',
                    ],
                ],
                [
                    'title' => 'Durée de conservation',
                    'body' => [
                        [
                            'list' => [
                                'Demandes de contact et données associées : 3 ans après votre dernière demande envoyée par ce formulaire, puis suppression.',
                                'Accord pour recevoir des offres : jusqu\'à ce que vous le retiriez, et au plus 3 ans après votre dernière demande envoyée par ce formulaire.',
                                'Données de limitation des envois (empreinte de l\'adresse IP) : 2 heures au plus.',
                                'Votre choix de cookies (cookie nw_consent, commun à tous les sites Noorwan) : six mois, puis la question vous est posée à nouveau. Ce choix vaut pour tous les sites Noorwan.',
                                'Cookies de Google Analytics : 13 mois au plus ; données de mesure d\'audience dans Google Analytics : 14 mois au plus.',
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'Retirer votre accord',
                    'body' => [
                        'Vous pouvez retirer à tout moment votre accord pour recevoir les offres de Noorwan ou de ses partenaires : écrivez-nous par le formulaire de la page Contact ou à contact@noorwan.com. Chaque offre envoyée par e-mail contiendra aussi un lien de désinscription. Le retrait vaut pour l\'avenir et ne remet pas en cause les envois passés.',
                        'Votre accord à la mesure d\'audience et à la publicité se retire aussi simplement qu\'il se donne : lien « Gérer les cookies » en bas de chaque page des sites Noorwan, ou page Cookies.',
                    ],
                ],
                [
                    'title' => 'Vos droits',
                    'body' => [
                        'Vous disposez d\'un droit d\'accès, de rectification, d\'effacement, de limitation, d\'opposition et de portabilité sur vos données. Pour les exercer, utilisez les moyens de contact indiqués plus haut ; une preuve d\'identité pourra vous être demandée en cas de doute.',
                        'Si vous estimez que vos droits ne sont pas respectés, vous pouvez saisir la Commission nationale de protection des données personnelles, créée par le Code du numérique de Djibouti, dès qu\'elle est installée (en France, la CNIL), et à tout moment la justice.',
                    ],
                ],
                [
                    'title' => 'Sécurité',
                    'body' => [
                        'Les échanges avec le site sont chiffrés (HTTPS). Les données sont enregistrées dans une base protégée, accessible aux seules personnes habilitées.',
                    ],
                ],
                [
                    'title' => 'Modifications',
                    'body' => [
                        'Cette politique peut évoluer. La date de dernière mise à jour figure en haut de la page.',
                    ],
                ],
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'intro' => 'Le site noorwan.com mesure son audience, et sert à la publicité, seulement avec votre accord. Votre choix est gardé six mois dans nw_consent, un cookie commun à tous les sites Noorwan : il vaut pour tous ces sites.',
            'sections' => [
                [
                    'title' => 'Le cookie de votre choix',
                    'body' => [
                        'Quand vous cliquez sur « Tout accepter », « Tout refuser » ou « Enregistrer », Noorwan SARL dépose le cookie nw_consent, commun à tous les sites Noorwan (noorwan.com et ses sous-domaines), qui garde votre réponse six mois : mesure d\'audience acceptée ou non, publicité acceptée ou non. Il sert seulement à ne pas vous reposer la question à chaque page ni sur chaque site. Votre choix vaut pour tous les sites Noorwan : un nouveau choix remplace l\'ancien partout. Au bout de six mois, la question vous est posée à nouveau.',
                    ],
                ],
                [
                    'title' => 'Le cookie du thème',
                    'body' => [
                        'Si vous choisissez le thème clair ou sombre, le cookie nw_theme garde ce choix six mois sur votre appareil. Il ne contient aucune donnée personnelle et ne sert à rien d\'autre.',
                    ],
                ],
                [
                    'title' => 'Mesure d\'audience et publicité, seulement avec votre accord',
                    'body' => [
                        'Si vous acceptez, le site charge Google Analytics, qui dépose les cookies _ga et _ga_ suivi d\'un identifiant (13 mois au plus) pour compter les visites de façon statistique. Ils ne servent pas au profilage.',
                        'Si vous acceptez aussi la publicité, Google peut s\'en servir pour mesurer et montrer les publicités de Noorwan. Sans cet accord, la publicité reste refusée.',
                        'Si vous refusez, ou tant que vous n\'avez pas répondu, aucun script de Google n\'est chargé et aucun de ces cookies n\'est déposé.',
                    ],
                ],
                [
                    'title' => 'Changer d\'avis',
                    'body' => [
                        'Le lien « Gérer les cookies », en bas de chaque page, rouvre le volet de vos choix ; le bouton de la section « Gérer vos choix », plus bas, fait de même. Un refus de la mesure d\'audience après un accord efface les cookies de Google Analytics.',
                    ],
                ],
                [
                    'title' => 'Formulaire de contact',
                    'body' => [
                        'Le formulaire est protégé par un jeton inscrit dans la page elle-même, sans cookie ni session.',
                    ],
                ],
                [
                    'title' => 'Polices de caractères',
                    'body' => [
                        'Les polices de caractères, y compris la police arabe, sont hébergées sur le site lui-même : leur affichage ne fait appel à aucun service tiers.',
                    ],
                ],
                [
                    'title' => 'Sites tiers',
                    'body' => [
                        'En suivant un lien vers un autre site, vous êtes soumis à la politique de cookies de ce site.',
                    ],
                ],
            ],
        ],
    ],
];
