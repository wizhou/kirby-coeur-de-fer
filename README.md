# Kirby Cœur-de-fer (`wizhou/kirby-coeur-de-fer`)

Plugin de blocs pour **Kirby 6** conçu pour fonctionner avec le framework LESS **Cœur-de-fer**.

Il fournit des blocs éditoriaux qui s'appuient sur les classes et conventions typographiques / de mise en page de Cœur-de-fer, tout en offrant un aperçu dans le Panel.

---

## Blocs inclus

* **Bloc `heading`** : extension du bloc de titre avec choix du niveau (`h1` à `h6`), texte inline (`writer`), marges, alignement et transformation du texte.
* **Bloc `lead`** : bloc de texte riche (`writer`) avec aperçu WYSIWYG dans le Panel, échelle de tailles (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`), alignement, transformation du texte, graisse (`font-weight`), ainsi que des champs optionnels `id` et `class`.
* **Bloc `rule`** : bloc d'espacement permettant de choisir entre une ligne de séparation (`rule`) et un espace blanc (`interspace`), avec contrôle optionnel des marges (`my-*`, `mt-*`, `mb-*` selon l'échelle `none` à `xl` de Cœur-de-fer).

---

## Prérequis

* **Kirby 6** et un environnement PHP compatible.
* Une intégration de **Cœur-de-fer** côté front-end pour les classes et styles appliqués par les snippets.
* **Node.js** et **npm** uniquement si vous compilez vous-même les assets du Panel via `kirbyup`.

---

## Installation

### Via Composer

```bash
composer require wizhou/kirby-coeur-de-fer

### Via Git submodule

```bash
git submodule add [https://github.com/wizhou/kirby-coeur-de-fer.git](https://github.com/wizhou/kirby-coeur-de-fer.git) site/plugins/kirby-coeur-de-fer
```[cite: 19]

### Téléchargement manuel

Téléchargez l'archive du dépôt et placez-la dans `site/plugins/kirby-coeur-de-fer`[cite: 19].

---

## Utilisation

Une fois le plugin installé, les blocs `heading`, `lead` et `rule` sont disponibles dans vos champs `blocks` Kirby, et les champs `fields/margins`, `fields/text-align`, `fields/text-transform` et `fields/font-weight` peuvent être référencés dans vos blueprints.

Exemple dans un blueprint de page ou de layout :

```yaml
fields:
  blocks:
    type: blocks
    fieldsets:
      - heading
      - lead
      - rule
