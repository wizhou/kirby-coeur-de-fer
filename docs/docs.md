# Documentation — Plugin `wizhou/kirby-coeur-de-fer` (v2.3.2)

Le plugin **`wizhou/kirby-coeur-de-fer`** fait le pont entre l'éditeur de blocs et de mise en page de **Kirby 6** et les conventions typographiques, structurelles et responsives du framework LESS **Cœur-de-fer**.

Il fournit sept blocs éditoriaux (`heading`, `paragraph`, `buttons`, `rule`, `figure`, `list`, `quote`) ainsi qu'un champ de mise en page dynamique (`fields/layout`) qui génèrent directement le balisage sémantique et les classes utilitaires de Cœur-de-fer côté front-end, en s'appuyant sur les aperçus natifs du Panel Kirby sans surcharge Vue personnalisée.

---

## 1. Architecture du plugin

```text
kirby-coeur-de-fer/
├── blueprints/
│   ├── heading.yml          # Bloc de titre enrichi
│   ├── paragraph.yml        # Bloc de paragraphe / texte mis en avant (aperçu natif)
│   ├── buttons.yml          # Bloc de groupe de boutons (.button) via structure + link
│   ├── rule.yml             # Bloc de séparation ou d'espacement
│   ├── figure.yml           # Bloc média sémantique (<figure class="figure">)
│   ├── list.yml             # Bloc de liste ordonnée ou non ordonnée
│   ├── quote.yml            # Bloc de citation (<blockquote> + .blockquote-footer)
│   └── fields/              # Champs internes réutilisés par les blocs du plugin
│       ├── font-weight.yml
│       ├── margins.yml
│       ├── text-align.yml
│       └── text-transform.yml
├── snippets/
│   ├── heading.php          # Rendu HTML de blocks/heading
│   ├── paragraph.php        # Rendu HTML de blocks/paragraph
│   ├── buttons.php          # Rendu HTML de blocks/buttons
│   ├── rule.php             # Rendu HTML de blocks/rule
│   ├── figure.php           # Rendu HTML de blocks/figure
│   ├── list.php             # Rendu HTML de blocks/list
│   ├── quote.php            # Rendu HTML de blocks/quote
│   └── layout.php           # Rendu HTML de field/layout
└── index.php                # Point d'entrée Kirby (options, snippets, blueprints et fields/layout)
```

---

## 2. Installation et configuration

### Installation

```bash
# Via Composer
composer require wizhou/kirby-coeur-de-fer

# Ou via Git submodule
git submodule add https://github.com/wizhou/kirby-coeur-de-fer.git site/plugins/kirby-coeur-de-fer
```

### Prérequis côté front-end

Les snippets du plugin émettent des classes CSS issues de **Cœur-de-fer** (`.flow`, `.aperture`, `.section`, `.row`, `.col-*`, `.gap-*`, `.align-items-*`, `.justify-content-*`, `.headings-unmarged*`, `.paragraph`, `.button`, `.figure`, `.list`, `.blockquote-footer`, `.rule`, `.interspace`, `.my-*`, etc.). Assurez-vous que les modules correspondants de Cœur-de-fer sont actifs dans votre feuille LESS principale.

### Configuration globale (`site/config/config.php`)

Le champ `fields/layout` s'adapte automatiquement au nombre de colonnes et au préfixe définis dans votre configuration **Cœur-de-fer** (`@layout[columns-total]` et `@layout[columns-name]`) :

```php
<?php

return [
    'wizhou.coeur-de-fer.layout' => [
        'columns' => 12,     // Base de la grille (12 par défaut)
        'prefix'  => 'col-', // Préfixe des classes de colonnes ('col-' par défaut)
    ],
];
```

Si vous configurez `'columns' => 8`, les préréglages de colonnes dans le Panel ainsi que les dispositions responsive tablette/mobile sont calculés automatiquement sur une base de 8 colonnes.

---

## 3. Intégration dans Kirby 6

### Activation dans un champ `blocks`

```yaml
fields:
  contentBlocks:
    label: Contenu
    type: blocks
    fieldsets:
      - heading
      - paragraph
      - buttons
      - rule
      - figure
      - list
      - quote
```

### Activation du champ `fields/layout`

```yaml
fields:
  layout:
    extends: fields/layout
```

Pour ajouter un bloc spécifique à votre site (par exemple un bloc personnalisé), surchargez simplement `fieldsets` :

```yaml
fields:
  layout:
    extends: fields/layout
    fieldsets:
      - heading
      - paragraph
      - buttons
      - rule
      - figure
      - list
      - quote
      - customBlock
```

### Rendu de `fields/layout` dans un template PHP

```php
<?php foreach ($page->layout()->toLayouts() as $layout): ?>
  <?= snippet('field/layout', ['layout' => $layout]) ?>
<?php endforeach ?>
```

*(Vous pouvez également surcharger ponctuellement `$sectionClass`, `$columns` ou `$prefix` lors de l'appel au snippet : `snippet('field/layout', ['layout' => $layout, 'sectionClass' => 'section bg-alt'])`.)*

---

## 4. Catalogue des blocs

### 4.1. Bloc `heading` (`blocks/heading`) — Titres enrichis

Extension du bloc de titre Kirby permettant de contrôler le niveau sémantique, les marges verticales, l'alignement et la casse depuis le Panel.

* **Niveau (`level`)** : `h1`, `h2` *(défaut)*, `h3`, `h4`, `h5`, `h6`.
* **Texte (`text`)** : champ `writer` inline.
* **Marges (`margins`)** :
  * `default` *(défaut)* : conserve les marges natives du titre définies dans Cœur-de-fer.
  * `unmarged` : supprime les marges haute et basse (`.headings-unmarged`).
  * `unmarged-top` : supprime uniquement la marge haute (`.headings-unmarged-top`).
  * `unmarged-bottom` : supprime uniquement la marge basse (`.headings-unmarged-bottom`).
* **Alignement (`text_align`)** : `left` *(défaut)*, `center`, `right`, `justify`.
* **Transformation (`text_transform`)** : `unset` *(défaut)*, `uppercase`, `lowercase`, `capitalize`.

#### Exemple de rendu HTML (`snippets/heading.php`)

```html
<h2 class="headings-unmarged-bottom" style="text-align: center">
  Titre de section
</h2>
```

---

### 4.2. Bloc `paragraph` (`blocks/paragraph`) — Paragraphes et textes mis en avant

Bloc de texte riche (`writer`) utilisant l'aperçu natif de Kirby (`wysiwyg: true`, `preview: text`) et offrant un contrôle complet sur l'échelle typographique et la graisse de **Cœur-de-fer**.

* **Texte (`text`)** : champ `writer` avec édition directe dans le Panel.
* **Taille du texte (`size`)** : s'appuie sur les variantes de `@paragraph-sizes` dans Cœur-de-fer :
  * `canon` (`+4`)
  * `parangon` (`+3`)
  * `headline` (`+2`)
  * `lead` *(défaut, `+1`)*
  * `cicero` (`0` — taille de corps de base)
  * `small-print` (`-1`)
  * `pearl` (`-2`)
* **Alignement (`text_align`)** : `left` *(défaut)*, `center`, `right`, `justify`.
* **Transformation (`text_transform`)** : `unset` *(défaut)*, `uppercase`, `lowercase`, `capitalize`.
* **Graisse (`font_weight`)** : `normal` *(défaut)*, `bold`, `bolder`, `lighter`, `100` à `900`, `initial`, `inherit`.
* **Attributs HTML (`id`, `class`)** : champs libres optionnels pour cibler le bloc en CSS ou via une ancre.

#### Exemple de rendu HTML (`snippets/paragraph.php`)

```html
<div id="intro" class="paragraph parangon custom-class 600" style="font-weight: 600">
  Un texte d'introduction mis en valeur selon l'échelle modulaire.
</div>
```

---

### 4.3. Bloc `buttons` (`blocks/buttons`) — Groupe de boutons

Bloc basé sur un champ `structure` (`buttons`) permettant de composer un ou plusieurs boutons à partir du champ natif `link` de Kirby, tout en réutilisant la classe `.button` et l'échelle typographique de **Cœur-de-fer**.

* **Boutons (`buttons`, champ `structure`)** :
  * `link` *(requis, type `link`)* : page interne, fichier, URL externe, adresse e-mail ou téléphone résolus via `$item->link()->toUrl()`.
  * `label` *(optionnel)* : libellé affiché dans le bouton (repli sur l'URL résolue si vide).
  * `size` : `canon`, `parangon`, `headline`, `lead`, `cicero` *(défaut)*, `small-print`, `pearl` — applique la classe d'échelle correspondante pour proportionner le bouton en `em`.
  * `cssClass` : classes CSS supplémentaires séparées par un espace (ex. `button-mint uppercase`).
  * `fullWidth` (`false` par défaut) : ajoute `.button-block` pour étirer le bouton sur toute la largeur.
* **Alignement horizontal (`align`)** : `left` *(défaut)*, `center`, `right` — émet `.justify-content-start`, `.justify-content-center` ou `.justify-content-end` sur le conteneur `.block-buttons.flex.flex-wrap`.
* **Espacement (`gap`)** : `none`, `xs`, `sm` *(défaut)*, `md`, `lg` — émet `.gap-*`.
* **Liens externes** : ajoute automatiquement `target="_blank" rel="noopener noreferrer"` lorsque l'URL HTTP(S) pointe en dehors de `$site->url()`.

#### Exemple de rendu HTML (`snippets/buttons.php`)

```html
<div class="block-buttons flex flex-wrap align-items-center justify-content-center gap-sm my-md">
  <a href="https://gargarismes.minuit-collectif.com/workshops" class="button button-unmarged lead">
    Découvrir
  </a>
  <a href="https://gargarismes.minuit-collectif.com/contact" class="button button-unmarged lead button-mint">
    Contact
  </a>
</div>
```

---

### 4.4. Bloc `rule` (`blocks/rule`) — Séparateurs et espacements verticaux

Bloc utilitaire permettant d'insérer soit une ligne horizontale sémantique, soit un espacement vertical vide, avec la possibilité d'appliquer les classes d'espacement de **Cœur-de-fer**.

* **Type (`selectType`)** :
  * `rule` *(défaut)* : ligne de séparation (`<hr class="rule">`).
  * `interspace` : espace blanc (`<div class="interspace" aria-hidden="true"></div>`).
* **Direction des marges (`marginDirection`)** :
  * `my` *(défaut)* : haut et bas.
  * `mt` : haut uniquement.
  * `mb` : bas uniquement.
* **Taille des marges (`marginSize`)** :
  * `default` *(défaut)* : n'ajoute aucune classe utilitaire (conserve la marge CSS native de `.rule` ou `.interspace`).
  * `none`, `xs`, `sm`, `md`, `lg`, `xl` : ajoute la classe utilitaire correspondante (ex. `my-xl`, `mt-md`, `mb-none`).

#### Exemple de rendu HTML (`snippets/rule.php`)

```html
<hr class="rule mb-md">

<div class="interspace my-xl" aria-hidden="true"></div>
```

---

### 4.5. Bloc `figure` (`blocks/figure`) — Médias et légendes

Bloc média sémantique s'appuyant sur le composant `.figure` de **Cœur-de-fer**, avec prise en charge des paramètres natifs de ratio et de recadrage du bloc image Kirby.

* **Image et métadonnées** : sélection de fichier (`image`), texte alternatif (`alt` avec repli sur le champ `alt` du fichier), légende (`caption`) et lien optionnel (`link`).
* **Ratio et recadrage (`ratio`, `crop`)** :
  * `ratio` (`auto` par défaut) : transmis sur l'attribut `data-ratio` de `<figure>`.
  * `crop` (`booléen`) : transmis sur `data-crop` ; lorsqu'il est activé (`true`), applique `style="aspect-ratio: 4/3;"` sur `<img>` (combiné à `object-fit: cover` de `.figure`).
* **Variante (`figureVariant`)** :
  * `default` *(défaut)* : style standard (`.figure`).
  * `rounded` : angles arrondis (`.figure-rounded`).
  * `fixed` : hauteur/ratio fixe avec image et légende positionnées (`.figure-fixed`).
* **Marges (`figureMarged`)** : `true` *(défaut)* — ajoute `.figure-marged`.

#### Exemple de rendu HTML (`snippets/figure.php`)

```html
<figure class="figure figure-rounded figure-marged" data-ratio="4/3" data-crop>
  <img src="/media/pages/studio/atelier.jpg" style="aspect-ratio: 4/3;" alt="Vue de l'atelier" class="img" width="1600" height="1067">
  <figcaption class="figcaption">L'atelier au printemps.</figcaption>
</figure>
```

---

### 4.6. Bloc `list` (`blocks/list`) — Listes ordonnées et non ordonnées

Bloc de liste utilisant le champ natif `type: list` et l'aperçu natif du Panel (`preview: list`), enrichi des utilitaires de liste de **Cœur-de-fer**.

* **Type de liste (`listType`)** : `ul` *(défaut, Unordered)* ou `ol` *(Ordered)*.
* **Style de liste (`listStyle`)** :
  * `default` *(défaut)* : style de liste par défaut (`.list`).
  * `unstyled` : supprime les puces ou numéros (`.list-unstyled`).
  * `inline` : affiche les éléments en ligne (`.list-inline`) et ajoute `.list-inline-item` sur chaque `<li>`.
* **Sans retrait (`noPadding`)** : `false` *(défaut)* — ajoute `.list-no-padding` lorsqu'il est activé.

#### Exemple de rendu HTML (`snippets/list.php`)

```html
<ul class="list list-inline list-no-padding">
  <li class="list-inline-item">Édition</li>
  <li class="list-inline-item">Design graphique</li>
  <li class="list-inline-item">Développement web</li>
</ul>
```

---

### 4.7. Bloc `quote` (`blocks/quote`) — Citations

Bloc de citation sémantique utilisant les champs `writer` inline et l'aperçu natif du Panel (`preview: quote`).

* **Texte et source** : `text` (citation) et `citation` (auteur ou référence).
* **Taille (`quoteSize`)** : `lead` *(défaut)*, `cicero`, `headline`.
* **Alignement (`textAlign`)** : `left` *(défaut)*, `center`, `right`, `justify` (émet `.text-left`, `.text-center`, `.text-right`, `.text-justify`).

#### Exemple de rendu HTML (`snippets/quote.php`)

```html
<blockquote class="lead text-left">
  Cœur-de-fer agit comme une sous-couche : il pose les proportions sans enfermer le design.
  <footer class="blockquote-footer">Notes d'architecture</footer>
</blockquote>
```

---

## 5. Référence du champ `fields/layout`

Chaque rangée créée avec `fields/layout` propose dans le Panel des préréglages de colonnes calculés automatiquement selon `wizhou.coeur-de-fer.layout.columns` (par exemple `2/12 × 6`, `3/12 × 4`, `4/12 × 3`, `6/12 × 2`, `12/12`, ainsi que les compositions centrées `3/12, 6/12, 3/12`, `2/12, 8/12, 2/12`, `1/12, 10/12, 1/12`), accompagnés des réglages suivants dans le tiroir **Paramètres** :

| Paramètre | Type | Défaut | Effet sur le HTML généré (`snippets/layout.php`) |
| :--- | :--- | :--- | :--- |
| **`flow`** | Toggle | `true` | Enveloppe `.row` dans un conteneur avec `.flow` (largeur max centrée) |
| **`aperture`** | Toggle | `true` | Ajoute `.aperture` (marges latérales internes) au conteneur |
| **`gap`** | Select | `md` | Ajoute `.gap-{none\|xs\|sm\|md\|lg\|xl}` sur `.row` |
| **`alignItems`** | Select | `default` | Ajoute `.align-items-{start\|center\|end\|baseline\|stretch}` sur `.row` |
| **`justifyContent`** | Select | `default` | Ajoute `.justify-content-{start\|center\|end\|between\|around\|evenly}` sur `.row` |
| **`rowNowrapTablet`** | Toggle | `false` | Ajoute `.row-nowrap-tablet` sur `.row` |
| **`rowNowrapMobile`** | Toggle | `false` | Ajoute `.row-nowrap-mobile` sur `.row` |
| **`tabletLayout`** | Select | `auto` | `auto` (aucune surcharge), `stack` (`.tablet-col-{total}` + `.hide-tablet` sur colonnes vides) ou répartition explicite (ex. `6/12` → `.tablet-col-6`) |
| **`mobileLayout`** | Select | `stack` | `auto` (aucune surcharge), `stack` (`.mobile-col-{total}` + `.hide-mobile` sur colonnes vides) ou répartition explicite (ex. `6/12` → `.mobile-col-6`) |

---

## 6. Personnalisation

Chaque snippet du plugin peut être surchargé dans votre projet sans modifier le plugin en créant le fichier correspondant dans `site/snippets/` :
* `site/snippets/blocks/heading.php`, `paragraph.php`, `buttons.php`, `rule.php`, `figure.php`, `list.php`, `quote.php`
* `site/snippets/field/layout.php`