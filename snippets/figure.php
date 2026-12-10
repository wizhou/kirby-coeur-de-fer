<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */
/** @var \Kirby\Cms\Page $page */
/** @var \Kirby\Cms\Site $site */

$image = $block->image()->toFile();
$alt = $block->alt()->isNotEmpty()
    ? $block->alt()->toString()
    : ($image?->alt()->toString() ?? '');
$caption = $block->caption();
$link = $block->link()->toString();
$ratio = $block->ratio()->or('auto')->toString();
$crop = $block->crop()->isTrue();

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
  <figure<?= attr([
    'class' => $figureClasses,
    'data-ratio' => $ratio,
    'data-crop' => $crop
    ], ' ') ?>>
    <?php if ($link !== ''): ?>
      <a href="<?= esc($link, 'attr') ?>" class="link-unbordered">
    <?php endif ?>
    <img
        src="<?= esc($image->url(), 'attr') ?>"
        <?php if ($crop): ?><?= attr(['style' => 'aspect-ratio: 4/3;']); ?><?php endif ?>
        <?php if ($alt): ?>alt="<?= esc($alt, 'attr') ?>"<?php endif ?>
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
