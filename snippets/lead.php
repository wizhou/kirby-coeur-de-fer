<?php

/** @var \Kirby\Cms\Block $block */

$size = $block->size()->or('lead')->toString();
$customClass = $block->class();
$id = $block->id();

$textAlign = $block->text_align()->or('left')->toString();
$textTransform = $block->text_transform()->or('unset')->toString();
$fontWeight  = $block->font_weight()->or('normal')->value();

$styles = [];
if ($textAlign !== 'left') {
    $styles[] = 'text-align: ' . $textAlign;
}
if ($textTransform !== 'unset') {
    $styles[] = 'text-transform: ' . $textTransform;
}

if ($fontWeight !== 'normal') {
    $styles[] = 'font-weight: ' . $fontWeight;
}
?>
<div<?= attr([
    'id'    => $id !== '' ? $id : null,
    'class' => ['paragraph', $size, $customClass, $fontWeight],
    'style' => $styles !== [] ? implode('; ', $styles) : null,
], ' ') ?>>
  <?= $block->text()->kirbytextinline() ?>
</div>
