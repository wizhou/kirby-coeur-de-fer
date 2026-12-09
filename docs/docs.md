# Documentation — Plugin `wizhou/kirby-coeur-de-fer` (v2.1.0)

Le plugin **Kirby Cœur-de-fer** fait le pont entre l'éditeur de blocs de **Kirby 6** et les conventions typographiques et structurelles du framework LESS **Cœur-de-fer**.

Il fournit trois blocs prêts à l'emploi (`heading`, `lead`, `rule`) accompagnés de leurs aperçus dans le Panel (compilés pour Vue 3) et de snippets PHP propres qui génèrent les classes attendues par Cœur-de-fer côté front-end.

---

## 1. Architecture du plugin

```text
kirby-coeur-de-fer/
├── blueprints/
│   ├── heading.yml          # Bloc de titre enrichi
│   ├── lead.yml             # Bloc de paragraphe / texte mis en avant (WYSIWYG)
│   ├── rule.yml             # Bloc de séparation ou d'espacement
│   └── fields/              # Champs internes réutilisés par les blocs du plugin
│       ├── font-weight.yml
│       ├── margins.yml
│       ├── text-align.yml
│       └── text-transform.yml
├── snippets/
│   ├── heading.php          # Rendu HTML de blocks/heading
│   ├── lead.php             # Rendu HTML de blocks/lead
│   └── rule.php             # Rendu HTML de blocks/rule
├── src/
│   ├── index.js             # Enregistrement des composants Panel
│   └── components/
│       ├── Lead.vue         # Aperçu WYSIWYG dans le Panel
│       └── Rule.vue         # Aperçu visuel de la ligne / de l'espacement
├── index.php                # Point d'entrée Kirby (snippets et blueprints)
├── index.js                 # Bundle Panel compilé (Vue 3)
└── index.css                # Styles Panel compilés
```

---

## 2. Installation et intégration dans Kirby 6

### Activation dans un blueprint de page

Ajoutez les blocs souhaités dans la liste `fieldsets` de votre champ `blocks` (ou dans un champ `layout`) :

```yaml
fields:
  contentBlocks:
    label: Contenu
    type: blocks
    fieldsets:
      - heading
      - lead
      - rule
```

### Prérequis côté front-end

Les snippets du plugin émettent des classes CSS issues de **Cœur-de-fer** (`.paragraph`, `.lead`, `.canon`, `.headings-unmarged*`, `.rule`, `.interspace`, `.my-*`, `.mt-*`, `.mb-*`). Assurez-vous que les modules correspondants (`typography/`, `layout/shell.less`, `utilities/spacing.less`) sont actifs dans votre feuille LESS principale.

---

## 3. Catalogue des blocs

### 3.1. Bloc `heading` — Titres enrichis

Extension du bloc de titre Kirby permettant de contrôler le niveau sémantique, les marges verticales, l'alignement et la casse directement depuis le Panel.

#### Options du Panel
* **Niveau (`level`)** : `h1`, `h2` *(défaut)*, `h3`, `h4`, `h5`, `h6`.
* **Texte (`text`)** : champ `writer` inline.
* **Marges (`margins`)** :
  * `default` *(défaut)* : conserve les marges natives du titre définies dans Cœur-de-fer.
  * `unmarged` : supprime les marges haute et basse (`.headings-unmarged`).
  * `unmarged-top` : supprime uniquement la marge haute (`.headings-unmarged-top`).
  * `unmarged-bottom` : supprime uniquement la marge basse (`.headings-unmarged-bottom`).
* **Alignement (`text_align`)** : `left` *(défaut)*, `center`, `right`, `justify`.
* **Transformation (`text_transform`)** : `unset` *(défaut)*, `uppercase`, `lowercase`, `capitalize`.

#### Rendu HTML généré (`snippets/heading.php`)
Les styles inline (`text-align`, `text-transform`) ne sont émis que lorsqu'ils diffèrent de la valeur par défaut :

```html
<h2 class="headings-unmarged-bottom" style="text-align: center">
  Titre de section
</h2>
```

---

### 3.2. Bloc `lead` — Paragraphes et textes mis en avant

Bloc de texte riche (`writer`) doté d'un aperçu WYSIWYG interactif dans le Panel (`wysiwyg: true`, `preview: text`) et d'un contrôle précis sur l'échelle typographique et la graisse.

#### Options du Panel
* **Texte (`text`)** : champ `writer` inline avec support des marques typographiques.
* **Taille du texte (`size`)** : s'appuie sur les variantes de `@paragraph-sizes` dans Cœur-de-fer :
  * `canon` (exposant `+4` — très grand titre/accroche)
  * `parangon` (exposant `+3`)
  * `headline` (exposant `+2`)
  * `lead` *(défaut, exposant `+1`)*
  * `cicero` (exposant `0` — taille de corps de base)
  * `small-print` (exposant `-1`)
  * `pearl` (exposant `-2`)
* **Alignement (`text_align`)** : `left` *(défaut)*, `center`, `right`, `justify`.
* **Transformation (`text_transform`)** : `unset` *(défaut)*, `uppercase`, `lowercase`, `capitalize`.
* **Graisse (`font_weight`)** : `normal` *(défaut)*, `bold`, `bolder`, `lighter`, `100` à `900`, `initial`, `inherit`.
* **Attributs HTML (`id`, `class`)** : champs libres optionnels pour cibler le bloc en CSS ou via une ancre.

#### Rendu HTML généré (`snippets/lead.php`)

```html
<div id="intro" class="paragraph parangon custom-class" style="font-weight: 600">
  Un texte d'introduction mis en valeur selon l'échelle modulaire.
</div>
```

---

### 3.3. Bloc `rule` — Séparateurs et espacements verticaux

Bloc utilitaire permettant d'insérer soit une ligne horizontale sémantique, soit un espacement vertical vide, avec la possibilité d'appliquer les classes d'espacement de **Cœur-de-fer**.

#### Options du Panel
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

#### Rendu HTML généré (`snippets/rule.php`)

```html
<!-- Ligne avec marge basse moyenne -->
<hr class="rule mb-md">

<!-- Espace blanc avec marges haute et basse très grandes -->
<div class="interspace my-xl" aria-hidden="true"></div>
```

---

## 4. Personnalisation et surcharge des rendus

Comme tout plugin Kirby, chaque snippet de bloc peut être surchargé au niveau du projet sans modifier le plugin :

* Créez un fichier dans `site/snippets/blocks/lead.php` (ou `heading.php`, `rule.php`) pour remplacer le rendu HTML par défaut sur un site spécifique.
* Pour modifier l'aperçu du Panel (`src/components/Lead.vue`, `src/components/Rule.vue`), exécutez `npm install` puis `npm run build` à la racine du plugin afin de régénérer `index.js` et `index.css` via `kirbyup`.