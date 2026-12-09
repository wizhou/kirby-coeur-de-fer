<?php

declare(strict_types=1);

/** @var \Kirby\Cms\Layout $layout */
/** @var \Kirby\Cms\Page $page */
/** @var \Kirby\Cms\Site $site */

$totalCols = max(1, (int) option('wizhou.coeur-de-fer.layout.columns', 12));
if (isset($columns) && is_int($columns) && $columns > 0) {
    $totalCols = $columns;
}

$colPrefix = (string) option('wizhou.coeur-de-fer.layout.prefix', 'col-');
if (isset($prefix) && is_string($prefix) && $prefix !== '') {
    $colPrefix = $prefix;
}

$sectionClass = (isset($sectionClass) && is_string($sectionClass) && $sectionClass !== '') ? $sectionClass : 'section';

$settings = $layout->attrs();

$useFlow     = $settings->flow()->isNotEmpty() ? $settings->flow()->toBool() : true;
$useAperture = $settings->aperture()->isNotEmpty() ? $settings->aperture()->toBool() : true;

$wrapperClasses = array_values(array_filter([
    $useFlow ? 'flow' : null,
    $useAperture ? 'aperture' : null,
]));

$allowedGaps = ['none', 'xs', 'sm', 'md', 'lg', 'xl'];
$rawGap      = $settings->gap()->or('md')->toString();
$gapClass    = in_array($rawGap, $allowedGaps, true) ? 'gap-' . $rawGap : 'gap-md';


$rowNowrapTablet = $settings->rowNowrapTablet()->toBool();
$rowNowrapMobile = $settings->rowNowrapMobile()->toBool();

$allowedAlignItems = ['start', 'center', 'end', 'baseline', 'stretch'];
$rawAlignItems     = $settings->alignItems()->or('default')->toString();
$alignItemsClass   = in_array($rawAlignItems, $allowedAlignItems, true)
    ? 'align-items-' . $rawAlignItems
    : null;

$allowedJustify = ['start', 'center', 'end', 'between', 'around', 'evenly'];
$rawJustify     = $settings->justifyContent()->or('default')->toString();
$justifyClass   = in_array($rawJustify, $allowedJustify, true)
    ? 'justify-content-' . $rawJustify
    : null;

$rowClasses = array_values(array_filter([
    'row',
    $gapClass,
    $alignItemsClass,
    $justifyClass,
    $rowNowrapTablet ? 'row-nowrap-tablet' : null,
    $rowNowrapMobile ? 'row-nowrap-mobile' : null,
]));

$tabletLayout = $settings->tabletLayout()->or('auto')->toString();
$mobileLayout = $settings->mobileLayout()->or('stack')->toString();

$toColSpan = static function (string $width, int $total): int {
    if (preg_match('#^(\d+)\s*/\s*(\d+)$#', trim($width), $matches) === 1) {
        $num = (int) $matches[1];
        $den = (int) $matches[2];
        if ($den > 0 && $num > 0) {
            return max(1, min($total, (int) round(($num / $den) * $total)));
        }
    }
    return $total;
};

/**
 * Résout la classe responsive pour un breakpoint ('tablet' ou 'mobile').
 */
$resolveBreakpointClass = static function (
    string $mode,
    int $span,
    int $totalCols,
    string $colPrefix,
    string $breakpoint,
    bool $isEmpty
) use ($toColSpan): ?string {
    if ($mode === 'auto') {
        return null;
    }

    if ($isEmpty) {
        return 'hide-' . $breakpoint;
    }

    if ($mode === 'stack') {
        return $span < $totalCols ? $breakpoint . '-' . $colPrefix . $totalCols : null;
    }

    $targetSpan = $toColSpan($mode, $totalCols);
    return $targetSpan !== $span ? $breakpoint . '-' . $colPrefix . $targetSpan : null;
};
?>
<section<?= attr([
    'id'    => $layout->id() !== '' ? $layout->id() : null,
    'class' => $sectionClass,
], ' ') ?>>
  <?php if ($wrapperClasses !== []): ?>
    <div<?= attr(['class' => $wrapperClasses], ' ') ?>>
  <?php endif ?>

    <div<?= attr([
        'class' => $rowClasses,
    ], ' ') ?>>
      <?php foreach ($layout->columns() as $column): ?>
        <?php
        $span    = $toColSpan($column->width(), $totalCols);
        $isEmpty = $column->isEmpty();
        $classes = [$colPrefix . $span];

        $tabletClass = $resolveBreakpointClass($tabletLayout, $span, $totalCols, $colPrefix, 'tablet', $isEmpty);
        if ($tabletClass !== null) {
            $classes[] = $tabletClass;
        }

        $mobileClass = $resolveBreakpointClass($mobileLayout, $span, $totalCols, $colPrefix, 'mobile', $isEmpty);
        if ($mobileClass !== null) {
            $classes[] = $mobileClass;
        }
        ?>
        <div<?= attr([
            'class' => $classes,
        ], ' ') ?>>
          <?php foreach ($column->blocks() as $block): ?>
            <?= $block ?>
          <?php endforeach ?>
        </div>
      <?php endforeach ?>
    </div>

  <?php if ($wrapperClasses !== []): ?>
    </div>
  <?php endif ?>
</section>
