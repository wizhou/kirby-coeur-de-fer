# Kirby Cœur-de-fer (`wizhou/kirby-coeur-de-fer`)

Plugin de blocs et de mise en page pour **Kirby 6** reliant l'éditeur du Panel aux conventions structurelles, typographiques et responsives du framework LESS **Cœur-de-fer**.

---

## Fonctionnalités

* **Blocs éditoriaux alignés sur Cœur-de-fer** :
  * **`heading`** : titres `h1`–`h6` avec contrôle des marges (`.headings-unmarged*`), de l'alignement et de la casse.
  * **`paragraph`** : paragraphes et textes mis en avant suivant l'échelle `@paragraph-sizes` (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`) et la graisse.
  * **`buttons`** : groupe de boutons basé sur un champ `structure` et le champ natif `link` de Kirby, avec taille typographique, classes CSS personnalisées, alignement et espacement `.gap-*`.
  * **`rule`** : séparateur horizontal (`.rule`) ou espacement vertical (`.interspace`) avec classes `.my-*` / `.mt-*` / `.mb-*`.
  * **`figure`** : médias sémantiques (`.figure`, `.figure-rounded`, `.figure-fixed`, `.figure-marged`) avec prise en charge de `ratio`, `crop` et légende.
  * **`list`** : listes `ul` / `ol` avec styles `.list-unstyled`, `.list-inline` et `.list-no-padding`.
  * **`quote`** : citations `<blockquote>` avec source `.blockquote-footer`, taille et alignement.
* **Champ de mise en page dynamique (`fields/layout`)** :
  * Préréglages de colonnes calculés automatiquement selon `wizhou.coeur-de-fer.layout.columns` (`12` par défaut).
  * Réglages par rangée : `.flow`, `.aperture`, `.gap-*`, `.align-items-*`, `.justify-content-*`, `.row-nowrap-tablet`, `.row-nowrap-mobile` et dispositions responsives (`tabletLayout`, `mobileLayout`).
* **100 % natif Kirby 6** : utilise les aperçus natifs du Panel sans dépendance ni build Vue personnalisé.

---

## Installation

### Via Composer

```bash
composer require wizhou/kirby-coeur-de-fer
```

### Via Git Submodule

```bash
git submodule add https://github.com/wizhou/kirby-coeur-de-fer.git site/plugins/kirby-coeur-de-fer
```

---

## Démarrage rapide

### 1. Blueprint (`site/blueprints/pages/default.yml`)

```yaml
title: Page
fields:
  layout:
    extends: fields/layout
```

### 2. Template (`site/templates/default.php`)

```php
<?php foreach ($page->layout()->toLayouts() as $layout): ?>
  <?= snippet('field/layout', ['layout' => $layout]) ?>
<?php endforeach ?>
```

### 3. Options (`site/config/config.php`)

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

## Documentation

Consultez la documentation complète des blocs, options et exemples d'intégration dans [`docs/plugin.md`](docs/plugin.md), ainsi que l'historique des versions dans [`CHANGELOG.md`](CHANGELOG.md).