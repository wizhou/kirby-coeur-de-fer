<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
/** @var \Kirby\Cms\Page $page */
/** @var \Kirby\Cms\Site $site */

$image   = $block->image()->toFile();
$alt     = $block->alt()->isNotEmpty()
    ? $block->alt()->toString()
    : ($image?->alt()->toString() ?? '');
$caption = $block->caption();
$link    = $block->link()->toString();

$variant = $block->figureVariant()->or('default')->toString();
$marged  = $block->figureMarged()->isNotEmpty()
    ? $block->figureMarged()->toBool()
    : true;

$figureClasses = ['figure'];
if ($variant === 'rounded') {
    $figureClasses[] = 'figure-rounded';
} elseif ($variant === 'fixed') {
    $figureClasses[] = 'figure-fixed';
}
if ($marged) {
    $figureClasses[] = 'figure-marged';
}
?>
<?php if ($image): ?>
  <figure<?= attr(['class' => $figureClasses], ' ') ?>>
    <?php if ($link !== ''): ?>
      <a href="<?= esc($link, 'attr') ?>" class="link-unbordered">
    <?php endif ?>

    <img
      src="<?= esc($image->url(), 'attr') ?>"
      alt="<?= esc($alt, 'attr') ?>"
      class="img"
      <?php if ($image->width()): ?>width="<?= $image->width() ?>"<?php endif ?>
      <?php if ($image->height()): ?>height="<?= $image->height() ?>"<?php endif ?>
    >

    <?php if ($link !== ''): ?>
      </a>
    <?php endif ?>

    <?php if ($caption->isNotEmpty()): ?>
      <figcaption class="figcaption">
        <?= $caption->kirbytextinline() ?>
      </figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
