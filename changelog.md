# Changelog

Toutes les modifications notables apportées au plugin **Kirby Cœur-de-fer** (`wizhou/kirby-coeur-de-fer`) sont consignées dans ce fichier.

Le format s'inspire de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet suit la gestion sémantique de version ([SemVer](https://semver.org/lang/fr/)).

---

## [2.3.2] — 2026-12-10

### Ajouté
- **Bloc `buttons` (`blueprints/blocks/buttons.yml`, `snippets/blocks/buttons.php`, `index.php`)** :
  - Ajout d'un bloc de groupe de boutons basé sur un champ `structure` (`buttons`) et le champ natif `link` de Kirby (`$item->link()->toUrl()`).
  - Prise en charge par bouton d'un libellé optionnel (`label`), d'une taille issue de l'échelle typographique Cœur-de-fer (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`), de classes CSS personnalisées (`cssClass`) et du mode pleine largeur (`fullWidth` → `.button-block`).
  - Prise en charge au niveau du bloc de l'alignement horizontal (`align` → `.justify-content-*`), de l'espacement entre boutons (`gap` → `.gap-*`) et de l'ajout automatique de `target="_blank" rel="noopener noreferrer"` sur les liens externes.
  - Mise à jour de `docs/plugin.md`, `README.md` et `CHANGELOG.md`.

---

## [2.3.1] — 2026-12-10

### Ajouté
- **Ratio et recadrage sur le bloc `figure` (`snippets/figure.php`)** :
  - Prise en charge des champs `ratio` (`data-ratio`, `'auto'` par défaut) et `crop` (`data-crop`) sur `<figure>`.
  - Application de `style="aspect-ratio: 4/3;"` sur `<img>` lorsque `crop` est activé.
  - Mise à jour de `docs/plugin.md`, `README.md` et `CHANGELOG.md`.

---

## [2.2.0] — 2026-12-09

### Ajouté
- **Alignement Flexbox sur `fields/layout` (`index.php`, `snippets/layout.php`)** :
  - Ajout des paramètres `alignItems` (`start`, `center`, `end`, `baseline`, `stretch`) et `justifyContent` (`start`, `center`, `end`, `between`, `around`, `evenly`) dans les réglages de rangée, générant respectivement `.align-items-*` et `.justify-content-*` sur `.row`.
- **Documentation complète (`docs/plugin.md`, `README.md`, `CHANGELOG.md`)** :
  - Rédaction de la référence complète des blocs, options et exemples d'intégration pour Kirby 6.

### Modifié
- **Renommage du bloc `lead` en `paragraph` (`blueprints/paragraph.yml`, `snippets/paragraph.php`, `index.php`)** :
  - Remplacement de `blocks/lead` par `blocks/paragraph` avec sélection complète de l'échelle `@paragraph-sizes` (`canon`, `parangon`, `headline`, `lead`, `cicero`, `small-print`, `pearl`) et support de la graisse (`font_weight`).
- **Simplification Panel pour Kirby 6** :
  - Suppression des composants Vue personnalisés (`src/`, `index.js`, `index.css`) au profit des aperçus natifs du Panel Kirby (`preview: text`, `preview: list`, `preview: quote`, `wysiwyg: true`).

---

## [2.0.0] — 2026-12-03

### Ajouté
- **Alignement sur Cœur-de-fer v2.0.0** :
  - Prise en charge de la grille configurable (`wizhou.coeur-de-fer.layout.columns` et `prefix`), des espacements `.gap-*`, des utilitaires de marges `.my-*` / `.mt-*` / `.mb-*` sur `rule` et des variantes responsives `tabletLayout` / `mobileLayout`.