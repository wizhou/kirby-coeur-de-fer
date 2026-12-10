# Changelog

Toutes les modifications notables apportées au plugin **Kirby Cœur-de-fer** (`wizhou/kirby-coeur-de-fer`) sont consignées dans ce fichier.

Le format s'inspire de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet suit la gestion sémantique de version ([SemVer](https://semver.org/lang/fr/)).

## \[2.3.1\] — 2026-12-10

### Ajouté

* **Support de `ratio` et `crop` dans le bloc `figure` (`snippets/figure.php`)** :
  * Ajout des attributs `data-ratio` (`auto` par défaut) et `data-crop` sur la balise `<figure>`.
  * Application de `style="aspect-ratio: 4/3;"` sur `<img>` lorsque `crop` est activé.

## \[2.2.0\] — 2026-12-09

Simplification de l'architecture du plugin autour des aperçus natifs du Panel Kirby 6, renommage du bloc `lead` en `paragraph` et ajout des contrôles d'alignement Flexbox sur `fields/layout`.

### Ajouté

* **Utilitaires Flexbox sur `fields/layout` (`index.php`, `snippets/layout.php`)** : ajout des sélecteurs `alignItems` (`.align-items-start`, `.align-items-center`, `.align-items-end`, `.align-items-baseline`, `.align-items-stretch`) et `justifyContent` (`.justify-content-start`, `.justify-content-center`, `.justify-content-end`, `.justify-content-between`, `.justify-content-around`, `.justify-content-evenly`) sur le conteneur `.row`.

### Modifié

* **Renommage du bloc `lead` en `paragraph` (`index.php`, `blueprints/paragraph.yml`, `snippets/paragraph.php`)** : remplacement des clés `blocks/lead` par `blocks/paragraph` afin d'aligner le nom du bloc avec la classe `.paragraph` et l'échelle `@paragraph-sizes` de Cœur-de-fer.

* **Documentation (`README.md`, `docs/plugin.md`)** : mise à jour des références de blocs, ajout des options Flexbox du champ `fields/layout`, retrait des instructions de compilation Vue/Node et alignement sur la version `2.2.0`.

### Supprimé

* **Composants Vue personnalisés du Panel (`src/components/Lead.vue`, `src/components/Rule.vue`, `index.js`)** : retrait des composants Vue personnalisés au profit des aperçus natifs de Kirby (`preview: text`, `preview: list`, `preview: quote`), allégeant la maintenance et supprimant le besoin de build front pour le Panel.

## \[2.1.0\] — 2026-12-09

### Ajouté

* **Champ `fields/layout` dynamique (`index.php`, `snippets/layout.php`)** :

  * Génération dynamique des préréglages de colonnes (`layouts`) à partir de l'option `wizhou.coeur-de-fer.layout.columns` (`12` par défaut) et du préfixe `wizhou.coeur-de-fer.layout.prefix` (`col-` par défaut).

  * Ajout dans `settings.fields` des conteneurs séparés `.flow` et `.aperture`, de l'espacement `gap` (`none`, `xs`, `sm`, `md`, `lg`, `xl`), des contrôles de retour à la ligne responsive (`rowNowrapTablet` → `.row-nowrap-tablet`, `rowNowrapMobile` → `.row-nowrap-mobile`), ainsi que des sélecteurs explicites de disposition des colonnes sur tablette (`tabletLayout`) et mobile (`mobileLayout`) avec masquage automatique des colonnes d'espacement vides (`.hide-tablet`, `.hide-mobile`).

  * Enregistrement du snippet sous `'field/layout'` (`snippets/layout.php`).

* **Bloc `figure` (`blueprints/figure.yml`, `snippets/figure.php`)** : extension du bloc image avec rendu sémantique `<figure class="figure">` / `<figcaption class="figcaption">` et support des variantes `.figure-rounded`, `.figure-fixed` et `.figure-marged`.

* **Bloc `list` (`blueprints/list.yml`, `snippets/list.php`)** : bloc de liste avec aperçu natif du Panel (`preview: list`, `type: list`), choix de la balise (`ul` / `ol` via `listType`), variantes de style Cœur-de-fer (`default`, `.list-unstyled`, `.list-inline` avec `.list-inline-item`) et suppression du retrait latéral (`.list-no-padding`).

* **Bloc `quote` (`blueprints/quote.yml`, `snippets/quote.php`)** : bloc de citation avec aperçu natif du Panel (`preview: quote`), texte et source inline (`writer`), alignement (`textAlign`) et échelle typographique (`lead`, `cicero`, `headline`) associée à `<footer class="blockquote-footer">`.

* **Contrôle des marges sur le bloc `rule` (`blueprints/rule.yml`, `snippets/rule.php`)** : ajout des sélecteurs `marginDirection` (`my`, `mt`, `mb`) et `marginSize` (`default`, `none`, `xs`, `sm`, `md`, `lg`, `xl`) générant les classes utilitaires d'espacement de Cœur-de-fer sur `<hr class="rule">` et `<div class="interspace">`.

* **Documentation (`docs/plugin.md`)** : ajout d'un guide d'utilisation complet couvrant l'installation, la configuration, les blocs et le champ `fields/layout`.

## \[2.0.0\] — 2026-12-08

Mise à niveau majeure du plugin pour **Kirby 6** (Panel Vue 3) et alignement avec **Cœur-de-fer v2**.

### Ajouté

* **Champ `font_weight` (`blueprints/fields/font-weight.yml`)** : option de graisse typographique (`normal`, `bold`) sur le bloc de texte.

* **Échelle `parangon` (`blueprints/lead.yml`)** : ajout de la taille `parangon` entre `canon` et `headline`.

* **Aperçu WYSIWYG dans le Panel** : activation de `wysiwyg: true` et `preview: text`.

* **Journal des changements (`CHANGELOG.md`)** et mise à jour du `README.md`.

### Modifié

* **Snippets (`snippets/heading.php`, `snippets/lead.php`, `snippets/rule.php`)** :

  * Activation de `declare(strict_types=1);` et conversion sûre des champs via `->toString()`.

  * Rendu sémantique `<hr class="rule">` pour les lignes de séparation et `<div class="interspace" aria-hidden="true"></div>` pour les espaces blancs dans `rule.php`.

  * Ajout systématique de la classe `.paragraph` sur les paragraphes.

  * Nettoyage des attributs HTML générés via le helper `attr(...)` de Kirby.

### Corrigé

* Suppression de l'accès direct aux propriétés de texte sans `->toString()` pouvant provoquer des erreurs de typage en PHP 8+.

* Sécurisation des valeurs de balises et d'options dans les snippets contre les valeurs inattendues.