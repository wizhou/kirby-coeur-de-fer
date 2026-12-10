<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

$items = $block->buttons()->toStructure();
if ($items->isEmpty()) {
    return;
}

$align = $block->align()->or('left')->toString();
$alignClass = match ($align) {
    'center' => 'justify-content-center',
    'right'  => 'justify-content-end',
    default  => 'justify-content-start',
};

$allowedGaps = ['none', 'xs', 'sm', 'md', 'lg'];
$rawGap = $block->gap()->or('sm')->toString();
$gapClass = in_array($rawGap, $allowedGaps, true) && $rawGap !== 'none'
    ? 'gap-' . $rawGap
    : '';

$allowedSizes = ['canon', 'parangon', 'headline', 'lead', 'cicero', 'small-print', 'pearl'];

$containerClasses = array_filter([
    'block-buttons',
    'flex',
    'flex-wrap',
    'align-items-center',
    $alignClass,
    $gapClass,
    'my-md',
]);
?>
<div<?= attr(['class' => $containerClasses], ' ') ?>>
  <?php foreach ($items as $item): ?>
    <?php
      $linkField = $item->link();
      if ($linkField->isEmpty()) {
          continue;
      }

      $url = $linkField->toUrl();
      if ($url === '') {
          continue;
      }

      $label = $item->label()->isNotEmpty()
          ? $item->label()->toString()
          : $url;

      $rawSize = $item->size()->or('cicero')->toString();
      $sizeClass = in_array($rawSize, $allowedSizes, true) ? $rawSize : 'cicero';

      $customClasses = preg_split('/\s+/', trim($item->cssClass()->toString()), -1, PREG_SPLIT_NO_EMPTY) ?: [];

      $buttonClasses = array_values(array_unique(array_filter([
          'button',
          'button-unmarged',
          $sizeClass,
          $item->fullWidth()->toBool() ? 'button-block' : null,
          ...$customClasses,
      ])));

      $isExternal = preg_match('#^https?://#i', $url) === 1
          && !str_starts_with($url, $site->url());
    ?>
    <a
      href="<?= esc($url, 'attr') ?>"
      class="<?= esc(implode(' ', $buttonClasses), 'attr') ?>"
      <?php if ($isExternal): ?>target="_blank" rel="noopener noreferrer"<?php endif ?>
    >
      <?= esc($label) ?>
    </a>
  <?php endforeach ?>
</div>
