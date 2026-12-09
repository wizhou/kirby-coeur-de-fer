<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */

$rawTag  = strtolower($block->listType()->or('ul')->toString());
$tagName = in_array($rawTag, ['ul', 'ol'], true) ? $rawTag : 'ul';

$listStyle = $block->listStyle()->or('default')->toString();
$noPadding = $block->noPadding()->toBool();

$listClasses = ['list'];
if ($listStyle === 'unstyled') {
    $listClasses[] = 'list-unstyled';
} elseif ($listStyle === 'inline') {
    $listClasses[] = 'list-inline';
}
if ($noPadding) {
    $listClasses[] = 'list-no-padding';
}

$itemClass = $listStyle === 'inline' ? 'list-inline-item' : null;
$rawText   = $block->text()->toString();
$items     = [];

if ($rawText !== '' && preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', $rawText, $matches) === 1 || !empty($matches[1])) {
    $items = $matches[1];
}
?>
<?php if ($items !== []): ?>
  <<?= $tagName ?><?= attr(['class' => $listClasses], ' ') ?>>
    <?php foreach ($items as $item): ?>
      <li<?= attr(['class' => $itemClass], ' ') ?>><?= $item ?></li>
    <?php endforeach ?>
  </<?= $tagName ?>>
<?php else: ?>
  <div<?= attr(['class' => $listClasses], ' ') ?>>
    <?= $block->text()->kirbytextinline() ?>
  </div>
<?php endif ?>
