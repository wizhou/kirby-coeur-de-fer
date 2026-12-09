# Kirby Cœur-de-fer (`wizhou/kirby-coeur-de-fer`)

Plugin de blocs et de mise en page pour **Kirby 6** conçu pour fonctionner avec le framework LESS **Cœur-de-fer**.

Il fournit des blocs éditoriaux et un champ `layout` configurable qui s'appuient sur les classes, la grille et les conventions typographiques de **Cœur-de-fer**, tout en offrant un aperçu soigné dans le Panel.

---

## Fonctionnalités incluses

### Blocs éditoriaux
* **Bloc `heading`** : extension du bloc de titre avec choix du niveau (`h1` à `h6`), texte inline (`writer`), marges (`.headings-unmarged*`), alignement et transformation du texte.
* **Bloc `lead`** : bloc de texte riche (`writer`) avec aperçu WYSIWYG dans le Panel, échelle de tailles (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`), alignement, transformation du texte, graisse (`font-weight`), ainsi que des champs optionnels `id` et `class`.
* **Bloc `rule`** : bloc d'espacement permettant de choisir entre une ligne de séparation (`<hr class="rule">`) et un espace blanc (`<div class="interspace">`), avec contrôle optionnel des marges (`my-*`, `mt-*`, `mb-*` selon l'échelle `none` à `xl` de Cœur-de-fer).
* **Bloc `figure`** : bloc média sémantique (`<figure class="figure">` et `<figcaption class="figcaption">`) avec support des variantes `.figure-rounded`, `.figure-fixed` et `.figure-marged`.
* **Bloc `list`** : bloc de liste ordonnée (`<ol>`) ou non ordonnée (`<ul>`) avec aperçu natif dans le Panel, variantes `.list-unstyled`, `.list-inline` (`.list-inline-item`) et `.list-no-padding`.
* **Bloc `quote`** : bloc de citation (`<blockquote>` et `<footer class="blockquote-footer">`) avec aperçu natif dans le Panel, choix de taille (`lead`, `cicero`, `headline`) et alignement.

### Champ de mise en page (`fields/layout`)
* **Grille dynamique** : génère automatiquement les préréglages de colonnes à partir de l'option `wizhou.coeur-de-fer.layout.columns` (`12` par défaut) et du préfixe `wizhou.coeur-de-fer.layout.prefix` (`col-` par défaut).
* **Paramètres par rangée** : conteneurs séparés `.flow` et `.aperture`, espacement `gap` (`none` à `xl`), contrôle du retour à la ligne responsive (`.row-nowrap-tablet`, `.row-nowrap-mobile`), et choix explicite de la disposition des colonnes sur tablette et mobile (`auto`, `stack` ou répartition par fraction, avec masquage automatique des colonnes d'espacement vides).

---

## Prérequis

* **Kirby 6** et un environnement PHP 8.2+.
* Une intégration de **Cœur-de-fer** (`@wizhou/coeur-de-fer` v2+) côté front-end pour les classes et styles appliqués par les snippets.
* **Node.js** et **npm** uniquement si vous compilez vous-même les assets du Panel via `kirbyup`.

---

## Installation

### Via Composer

```bash
composer require wizhou/kirby-coeur-de-fer
```

### Via Git submodule

```bash
git submodule add https://github.com/wizhou/kirby-coeur-de-fer.git site/plugins/kirby-coeur-de-fer
```

### Téléchargement manuel

Téléchargez l'archive du dépôt et placez-la dans `site/plugins/kirby-coeur-de-fer`.

---

## Configuration optionnelle (`site/config/config.php`)

```php
<?php

return [
    'wizhou.coeur-de-fer.layout' => [
        'columns' => 12,
        'prefix'  => 'col-',
    ],
];
```

---

## Utilisation

### Dans un champ `blocks`

```yaml
fields:
  blocks:
    type: blocks
    fieldsets:
      - heading
      - lead
      - rule
      - figure
      - list
      - quote
```

### Dans un champ `layout`

```yaml
fields:
  layout:
    extends: fields/layout
```

Et dans votre template PHP :

```php
<?php foreach ($page->layout()->toLayouts() as $layout): ?>
  <?= snippet('field/layout', ['layout' => $layout]) ?>
<?php endforeach ?>
```

---

## Documentation détaillée

Consultez le guide complet des blocs, paramètres et exemples de rendu dans [`docs/plugin.md`](docs/plugin.md).

---

## Développement

Pour compiler les composants du Panel (`src/index.js`, `src/components/Lead.vue`, `src/components/Rule.vue`) vers `index.js` et `index.css` à la racine du plugin :

```bash
npm install
npm run build
```

Pendant le développement :

```bash
npm run dev
```

---

## Licence

MIT

## Crédits

* [Wizhou / Romain Goetz](https://github.com/wizhou)