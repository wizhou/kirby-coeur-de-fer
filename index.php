<?php

declare(strict_types=1);

use Kirby\Cms\App as Kirby;

/**
 * Génère les options de disposition des colonnes pour un breakpoint donné
 * à partir du nombre total de colonnes ($cols) de Cœur-de-fer.
 *
 * @return array<string, string>
 */
$buildBreakpointLayoutOptions = static function (int $cols, string $breakpointLabelFr, string $breakpointLabelEn): array {
    $options = [
        'auto'  => "{$breakpointLabelFr} : Automatique (selon colonnes)",
        'stack' => "{$breakpointLabelFr} : Pleine largeur (1 colonne)",
    ];

    // Diviseurs de $cols (ex. pour 12 : 6 -> 2 col. de 6/12, 4 -> 3 col. de 4/12, 3 -> 4 col. de 3/12, 2 -> 6 col. de 2/12)
    for ($div = 2; $div <= $cols; $div++) {
        if ($cols % $div === 0) {
            $span = (int) ($cols / $div);
            $options["{$span}/{$cols}"] = "{$div} colonnes ({$span}/{$cols})";
        }
    }

    return $options;
};

Kirby::plugin('wizhou/kirby-coeur-de-fer', [
    'options' => [
        'layout' => [
            'columns' => 12,
            'prefix'  => 'col-',
        ],
    ],
    'snippets' => [
        'blocks/rule' => __DIR__ . '/snippets/rule.php',
        'blocks/paragraph' => __DIR__ . '/snippets/paragraph.php',
        'blocks/heading' => __DIR__ . '/snippets/heading.php',
        'blocks/figure' => __DIR__ . '/snippets/figure.php',
        'blocks/list' => __DIR__ . '/snippets/list.php',
        'blocks/quote' => __DIR__ . '/snippets/quote.php',
        'blocks/buttons' => __DIR__ . '/snippets/buttons.php',
        'field/layout' => __DIR__ . '/snippets/layout.php',
    ],
    'blueprints' => [
        'blocks/rule' => __DIR__ . '/blueprints/rule.yml',
        'blocks/paragraph' => __DIR__ . '/blueprints/paragraph.yml',
        'blocks/heading' => __DIR__ . '/blueprints/heading.yml',
        'blocks/figure' => __DIR__ . '/blueprints/figure.yml',
        'blocks/list' => __DIR__ . '/blueprints/list.yml',
        'blocks/quote' => __DIR__ . '/blueprints/quote.yml',
        'blocks/buttons' => __DIR__ . '/blueprints/buttons.yml',
        'fields/margins' => __DIR__ . '/blueprints/fields/margins.yml',
        'fields/text-align' => __DIR__ . '/blueprints/fields/text-align.yml',
        'fields/text-transform' => __DIR__ . '/blueprints/fields/text-transform.yml',
        'fields/font-weight' => __DIR__ . '/blueprints/fields/font-weight.yml',
        'fields/layout' => function () use ($buildBreakpointLayoutOptions) {
            $cols = max(1, (int) option('wizhou.coeur-de-fer.layout.columns', 12));

            $layouts = [];
            for ($div = $cols; $div >= 1; $div--) {
                if ($cols % $div === 0) {
                    $span      = (int) ($cols / $div);
                    $layouts[] = implode(', ', array_fill(0, $div, "{$span}/{$cols}"));
                }
            }

            if ($cols >= 4) {
                $maxSide = (int) floor(($cols - 2) / 2);
                for ($side = $maxSide; $side >= 1; $side--) {
                    $center    = $cols - ($side * 2);
                    $layouts[] = "{$side}/{$cols}, {$center}/{$cols}, {$side}/{$cols}";
                }
            }

            return [
                'type'     => 'layout',
                'label'    => [
                    'fr' => 'Mise en page',
                    'en' => 'Layout',
                ],
                'selector' => [
                    'size'    => 'large',
                    'columns' => 4,
                ],
                'layouts'   => array_values(array_unique($layouts)),
                'fieldsets' => [
                    'heading',
                    'paragraph',
                    'rule',
                    'text',
                    'figure',
                    'gallery',
                    'list',
                    'quote',
                    'buttons'
                ],
                'settings' => [
                    'fields' => [
                        'flow' => [
                            'label'   => [
                                'fr' => 'Conteneur .flow (largeur max centrée)',
                                'en' => '.flow container (centered max-width)',
                            ],
                            'type'    => 'toggle',
                            'default' => true,
                            'width'   => '1/2',
                            'text'    => ['Non', 'Oui'],
                        ],
                        'aperture' => [
                            'label'   => [
                                'fr' => 'Marges latérales .aperture',
                                'en' => '.aperture horizontal padding',
                            ],
                            'type'    => 'toggle',
                            'default' => true,
                            'width'   => '1/2',
                            'text'    => ['Non', 'Oui'],
                        ],
                        'gap' => [
                            'label'   => [
                                'fr' => 'Espacement des colonnes (gap)',
                                'en' => 'Column gap',
                            ],
                            'type'    => 'select',
                            'default' => 'md',
                            'options' => [
                                'none' => 'Aucun (none)',
                                'xs'   => 'Très petit (xs)',
                                'sm'   => 'Petit (sm)',
                                'md'   => 'Moyen (md)',
                                'lg'   => 'Grand (lg)',
                                'xl'   => 'Très grand (xl)',
                            ],
                        ],
                        'rowNowrapTablet' => [
                            'label'   => [
                                'fr' => 'Sans retour à la ligne sur tablette (.row-nowrap-tablet)',
                                'en' => 'No wrap on tablet (.row-nowrap-tablet)',
                            ],
                            'type'    => 'toggle',
                            'default' => false,
                            'width'   => '1/2',
                            'text'    => ['Non', 'Oui'],
                        ],
                        'rowNowrapMobile' => [
                            'label'   => [
                                'fr' => 'Sans retour à la ligne sur mobile (.row-nowrap-mobile)',
                                'en' => 'No wrap on mobile (.row-nowrap-mobile)',
                            ],
                            'type'    => 'toggle',
                            'default' => false,
                            'width'   => '1/2',
                            'text'    => ['Non', 'Oui'],
                        ],
                        'tabletLayout' => [
                            'label'   => [
                                'fr' => 'Disposition sur tablette',
                                'en' => 'Tablet column layout',
                            ],
                            'type'    => 'select',
                            'default' => 'auto',
                            'width'   => '1/2',
                            'options' => $buildBreakpointLayoutOptions($cols, 'Tablette', 'Tablet'),
                        ],
                        'mobileLayout' => [
                            'label'   => [
                                'fr' => 'Disposition sur mobile',
                                'en' => 'Mobile column layout',
                            ],
                            'type'    => 'select',
                            'default' => 'stack',
                            'width'   => '1/2',
                            'options' => $buildBreakpointLayoutOptions($cols, 'Mobile', 'Mobile'),
                        ],
                        'alignItems' => [
                            'label'   => [
                                'fr' => 'Alignement vertical (.align-items-*)',
                                'en' => 'Vertical alignment (.align-items-*)',
                            ],
                            'type'    => 'select',
                            'default' => 'default',
                            'width'   => '1/2',
                            'options' => [
                                'default'  => 'Par défaut',
                                'start'    => 'Haut (align-items-start)',
                                'center'   => 'Centré (align-items-center)',
                                'end'      => 'Bas (align-items-end)',
                                'baseline' => 'Ligne de base (align-items-baseline)',
                                'stretch'  => 'Étiré (align-items-stretch)',
                            ],
                        ],
                        'justifyContent' => [
                            'label'   => [
                                'fr' => 'Justification horizontale (.justify-content-*)',
                                'en' => 'Horizontal justification (.justify-content-*)',
                            ],
                            'type'    => 'select',
                            'default' => 'default',
                            'width'   => '1/2',
                            'options' => [
                                'default' => 'Par défaut',
                                'start'   => 'Début (justify-content-start)',
                                'center'  => 'Centré (justify-content-center)',
                                'end'     => 'Fin (justify-content-end)',
                                'between' => 'Espace entre (justify-content-between)',
                                'around'  => 'Espace autour (justify-content-around)',
                                'evenly'  => 'Espace égal (justify-content-evenly)',
                            ]
                        ]
                    ]
                ]
            ];
        }
    ]
]);
