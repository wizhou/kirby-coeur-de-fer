<?php

/** @var \Kirby\Cms\Block $block */

$type = $block->selectType()->or('rule')->toString();
?>
<?php if ($type === 'interspace'): ?>
  <div class="interspace" aria-hidden="true"></div>
<?php else: ?>
  <hr class="rule">
<?php endif ?>
