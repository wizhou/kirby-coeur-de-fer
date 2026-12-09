<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Block $block */

$allowedSizes = ['lead', 'cicero', 'headline'];
$rawSize      = $block->quoteSize()->or('lead')->toString();
$quoteSize    = in_array($rawSize, $allowedSizes, true) ? $rawSize : 'lead';

$align = $block->textAlign()->or('left')->toString();
$alignClass = match ($align) {
    'center' => 'text-center',
    'right'  => 'text-right',
    'justify'=> 'text-justify',
    default  => 'text-left',
};

$citation = $block->citation()->toString();
?>
<blockquote<?= attr([
    'class' => [$quoteSize, $alignClass],
], ' ') ?>>
  <?= $block->text()->kirbytextinline() ?>
  <?php if ($citation !== ''): ?>
    <footer class="blockquote-footer">
      <?= esc($citation) ?>
    </footer>
  <?php endif ?>
</blockquote>
