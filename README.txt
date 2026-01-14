=== Hidalgo Academy Core ===
Contributors: Hidalgo Academy
Tags: custom-post-types, acf, academy, football, registration
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Plugin centralisé pour toutes les fonctionnalités custom de Hidalgo Academy.

== Description ==

Hidalgo Academy Core centralise toutes les fonctionnalités personnalisées de Hidalgo Academy dans un seul plugin professionnel et maintenable.

= Fonctionnalités =

**Custom Post Types:**
* Player of the Month - Gestion des joueurs du mois
* Inscriptions - Gestion des inscriptions via formulaire
* Registrations - Pages de tarification et inscription
* Staff - Membres de l'équipe
* Success Stories - Histoires de réussite
* Testimonials - Témoignages
* Événements - Gestion des événements (matchs, stages, tournois)

**Champs ACF:**
* Champs personnalisés pour tous les CPT
* Validation des données
* Interface utilisateur intuitive

**Intégrations:**
* Handler personnalisé pour Bricks Builder
* Enregistrement automatique des formulaires d'inscription
* Gestion des permissions pour les éditeurs

**Fonctionnalités Admin:**
* Restrictions de menus pour le rôle Éditeur
* Interface simplifiée pour les éditeurs

= Prérequis =

* Advanced Custom Fields Pro (ACF)
* Bricks Builder (pour les formulaires)

== Installation ==

1. Téléchargez le plugin
2. Uploadez le dossier `hidalgo-academy-core` dans `/wp-content/plugins/`
3. Activez le plugin via le menu 'Plugins' dans WordPress
4. Assurez-vous qu'ACF Pro est installé et activé

== Configuration ==

= Formulaire Bricks d'inscription =

Dans le fichier `/includes/forms/class-bricks-inscription-handler.php`, ligne 31:
Remplacez 'sbfggm' par l'ID de votre formulaire Bricks:

```php
if ( $form_id !== 'VOTRE_FORM_ID' ) {
```

= IDs des champs de formulaire =

Si vous utilisez des champs de formulaire différents, mettez à jour les IDs dans la méthode `handle_inscription()`:
* form-field-db6bc9 → Nom du parent
* form-field-6ad85d → Email du parent
* form-field-ikjrym → Téléphone
* form-field-orjemv → Nom de l'enfant
* form-field-uqbpka → Date de naissance
* form-field-oqviap → Pays
* form-field-aiysfc → Besoin visa
* form-field-somihi → Confirmation parent

= Permissions des éditeurs =

Les menus autorisés pour les éditeurs peuvent être modifiés via le filtre:

```php
add_filter( 'hidalgo_academy_editor_allowed_menus', function( $menus ) {
    $menus[] = 'edit.php?post_type=mon_cpt';
    return $menus;
});
```

== Frequently Asked Questions ==

= Le plugin nécessite-t-il ACF ? =

Oui, Advanced Custom Fields Pro est requis pour les groupes de champs personnalisés.

= Comment modifier les champs ACF ? =

Les champs ACF sont définis dans `/includes/acf-fields/`. Modifiez les fichiers correspondants pour personnaliser.

= Le formulaire d'inscription ne fonctionne pas ? =

Vérifiez que:
1. L'ID du formulaire Bricks est correct (ligne 31 de class-bricks-inscription-handler.php)
2. Les IDs des champs correspondent à votre formulaire
3. Le CPT 'inscription' est bien enregistré

== Changelog ==

= 1.0.0 =
* Version initiale
* 7 Custom Post Types
* 5 groupes de champs ACF
* Handler de formulaire Bricks
* Restrictions admin pour éditeurs
* Code organisé selon les standards WordPress

== Upgrade Notice ==

= 1.0.0 =
Version initiale du plugin.

== Custom Post Types ==

= Player of the Month =
* Slug: player_of_the_month
* Supporte: title, editor, thumbnail
* Public: Oui

= Inscriptions =
* Slug: inscription
* Supporte: title, custom-fields
* Public: Non (admin uniquement)
* Rempli automatiquement via formulaire Bricks

= Registrations =
* Slug: registrations
* Supporte: title
* Public: Oui
* Usage: Pages de tarifs et programmes

= Staff =
* Slug: staff
* Supporte: title, editor, thumbnail
* Public: Oui

= Success Stories =
* Slug: success_story
* Supporte: title, editor, thumbnail
* Public: Oui

= Testimonials =
* Slug: testimonial
* Supporte: title, editor, thumbnail
* Public: Oui

= Événements =
* Slug: evenement
* Supporte: title, editor, excerpt, thumbnail, revisions
* Public: Oui
* Taxonomie: type_evenement

== Développement ==

= Structure du plugin =

```
hidalgo-academy-core/
├── hidalgo-academy-core.php (fichier principal)
├── README.txt
├── includes/
│   ├── post-types/ (Custom Post Types)
│   ├── acf-fields/ (Groupes de champs ACF)
│   ├── forms/ (Handlers de formulaires)
│   └── admin/ (Fonctionnalités admin)
└── languages/ (Traductions)
```

= Hooks et filtres =

**Filtres:**
* `hidalgo_academy_editor_allowed_menus` - Modifier les menus autorisés pour les éditeurs

= Support =

Pour toute question ou problème, contactez l'équipe Hidalgo Academy.
