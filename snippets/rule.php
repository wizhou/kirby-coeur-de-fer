<?php

/** @var \Kirby\Cms\Block $block */

$type = $block->selectType()->or('rule')->toString();

$allowedDirections = ['my', 'mt', 'mb'];
$rawDirection      = $block->marginDirection()->or('my')->toString();
$marginDirection   = in_array($rawDirection, $allowedDirections, true) ? $rawDirection : 'my';

$allowedSizes = ['none', 'xs', 'sm', 'md', 'lg', 'xl'];
$rawSize      = $block->marginSize()->or('default')->toString();
$marginClass  = in_array($rawSize, $allowedSizes, true)
    ? $marginDirection . '-' . $rawSize
    : null;
?>
<?php if ($type === 'interspace'): ?>
  <div<?= attr([
      'class'       => ['interspace', $marginClass],
      'aria-hidden' => 'true',
  ], ' ') ?>></div>
<?php else: ?>
  <hr<?= attr([
      'class' => ['rule', $marginClass],
  ], ' ') ?>>
<?php endif ?>
