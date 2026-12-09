<?php

/** @var \Kirby\Cms\Block $block */

$allowedLevels = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
$rawLevel      = $block->level()->or('h2')->toString();
$level         = in_array($rawLevel, $allowedLevels, true) ? $rawLevel : 'h2';

$margins       = $block->margins()->or('default')->toString();
$marginClass   = $margins !== 'default' ? 'headings-' . $margins : '';

$textAlign     = $block->text_align()->or('left')->toString();
$textTransform = $block->text_transform()->or('unset')->toString();

$styles = [];
if ($textAlign !== 'left') {
    $styles[] = 'text-align: ' . $textAlign;
}
if ($textTransform !== 'unset') {
    $styles[] = 'text-transform: ' . $textTransform;
}
?>
<<?= $level ?><?= attr([
    'class' => $marginClass !== '' ? $marginClass : null,
    'style' => $styles !== [] ? implode('; ', $styles) : null,
], ' ') ?>>
  <?= $block->text() ?>
</<?= $level ?>>
