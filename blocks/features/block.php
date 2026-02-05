<?php

return [
    'name'        => 'features_section',
    'title'       => __('Features / Services', 'acf-features-section'),
    'description' => __('Landing page features/services section with repeater items.', 'acf-features-section'),
    'category'    => 'design',
    'icon'        => 'grid-view',
    'keywords'    => ['features', 'services', 'landing'],

    'supports' => [
        'align'  => true,
        'anchor' => true,
        'jsx'    => false,
    ],
 
  'api_version' => 3,
            'acf_block_version' => 3,
    'render_template' => __DIR__ . '/render.php',

    // No frontend JS, styles scoped per block:
    'enqueue_style' => plugins_url('style.css', __FILE__),

    // Optional: nicer inserter preview
    'example' => [
        'attributes' => [
            'mode' => 'preview',
            'data' => [
                'section_title'       => 'What you get',
                'section_description' => 'A short list of benefits and services.',
                'columns'             => '3',
                'variant'             => 'default',
                'features'            => [
                    [
                        'feature_title' => 'Fast setup',
                        'feature_text'  => 'Launch in days, not weeks.',
                    ],
                    [
                        'feature_title' => 'Secure',
                        'feature_text'  => 'Best practices by default.',
                    ],
                    [
                        'feature_title' => 'Scalable',
                        'feature_text'  => 'Grows with your business.',
                    ],
                ],
            ],
        ],
    ],
];
