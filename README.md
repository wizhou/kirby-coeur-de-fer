# Kirby Cœur-de-fer (`wizhou/kirby-coeur-de-fer`)

Plugin de blocs et de champs pour **Kirby 6** conçu pour fonctionner avec le framework LESS **Cœur-de-fer**.

Il fournit des blocs éditoriaux et des champs réutilisables qui s'appuient sur les classes et conventions typographiques / de mise en page de Cœur-de-fer, tout en offrant un aperçu dans le Panel.

---

## Blocs et champs inclus

* **Bloc `heading`** : extension du bloc de titre avec choix du niveau (`h1` à `h6`), texte inline (`writer`), marges (`fields/margins`), alignement (`fields/text-align`) et transformation du texte (`fields/text-transform`).
* **Bloc `lead`** : bloc de texte riche (`writer`) avec aperçu WYSIWYG dans le Panel, échelle de tailles (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`), alignement, transformation du texte, graisse (`fields/font-weight`), ainsi que des champs optionnels `id` et `class`.
* **Bloc `rule`** : bloc d'espacement permettant de choisir entre une ligne de séparation (`rule`) et un espace blanc (`interspace`).
* **Champs réutilisables (`blueprints/fields/`)** : `margins`, `text-align`, `text-transform` et `font-weight`.

---

## Prérequis

* **Kirby 6** et un environnement PHP compatible.
* Une intégration de **Cœur-de-fer** côté front-end pour les classes et styles appliqués par les snippets[cite: 19].
* **Node.js** et **npm** uniquement si vous compilez vous-même les assets du Panel via `kirbyup`[cite: 19].

---

## Installation

### Via Composer

```bash
composer require wizhou/kirby-coeur-de-fer
```[cite: 19]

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
