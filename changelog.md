# Changelog

Toutes les modifications notables apportées au plugin **Kirby Cœur-de-fer** (`wizhou/kirby-coeur-de-fer`) sont consignées dans ce fichier.

Le format s'inspire de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet suit la gestion sémantique de version ([SemVer](https://semver.org/lang/fr/)).

---

## [2.1.0] — 2026-12-09

### Ajouté
- **Marges utilitaires Cœur-de-fer sur le bloc d'espacement (`blueprints/rule.yml`, `snippets/rule.php`, `src/components/Rule.vue`)** :
  - Ajout des sélecteurs `marginDirection` (`my`, `mt`, `mb`) et `marginSize` (`default`, `none`, `xs`, `sm`, `md`, `lg`, `xl`) pour appliquer directement les classes d'espacement de Cœur-de-fer sur `<hr class="rule">` et `<div class="interspace">`.
  - Mise à jour de l'aperçu du bloc `Rule.vue` dans le Panel pour indiquer la classe de marge active (ex. `interspace (my-xl)`).

---

## [2.0.0] — 2026-12-09

Mise à jour majeure pour la compatibilité avec **Kirby 6** (Panel Vue 3) et l'alignement avec **Cœur-de-fer** (nouvelles variantes typographiques et épurations d'architecture).

### Ajouté
- **Option de graisse typographique (`blueprints/fields/font-weight.yml`, `blueprints/lead.yml`, `snippets/lead.php`)** : ajout du champ `font_weight` (`select` avec les valeurs CSS `normal`, `bold`, `bolder`, `lighter`, `100` à `900`, `initial` et `inherit` au format `value` / `text` multilingue), déclaré dans `index.php` et appliqué dans le snippet `lead.php`.
- **Variante typographique `parangon` (`blueprints/lead.yml`)** : ajout de l'option `parangon` dans la liste des tailles de texte du bloc `lead`.
- **Typage strict et helpers Kirby 6 (`index.php`, `snippets/heading.php`, `snippets/lead.php`, `snippets/rule.php`)** : ajout de `declare(strict_types=1);` dans `index.php`, sécurisation des objets `Field` via `->toString()`, validation des niveaux de titre (`h1`–`h6`) et utilisation de `attr(...)` pour les attributs HTML.

### Modifié
- **Compilation Panel Vue 3 (`package.json`, `src/components/Lead.vue`, `src/components/Rule.vue`)** : mise à jour de `kirbyup` pour compiler les composants Panel vers Vue 3, ajout de `wysiwyg: true` et `preview: text` sur le bloc `lead` afin d'afficher le contenu dans `<k-writer>`, et normalisation de l'accès à `selectType` dans `Rule.vue`.
- **Alignement avec Cœur-de-fer (`snippets/heading.php`, `snippets/lead.php`, `snippets/rule.php`, `blueprints/rule.yml`)** :
  - Mise à jour des classes de marges de titres (`.headings-{margins}` uniquement en dehors de `default`).
  - Remplacement de `.headword` par `.paragraph` + variante de taille sur le bloc `lead`.
  - Rendu sémantique en `<hr class="rule">` pour les lignes de séparation et `<div class="interspace" aria-hidden="true"></div>` pour les espacements blancs, avec correction des libellés dans `blueprints/rule.yml`.

### Supprimé
- **Nettoyage de debug (`src/components/Rule.vue`)** : retrait du `console.log(this.content)` dans le cycle `mounted`.