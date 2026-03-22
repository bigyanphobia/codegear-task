<?php

use Elementor\Controls_Manager;

$this->start_controls_section(
    'content_section',
    [
        'label' => 'Content',
        'tab' => Controls_Manager::TAB_CONTENT,
    ]
);

$this->add_control(
    'heading',
    [
        'type' => Controls_Manager::TEXT,
        'label' => esc_html__('Heading', 'textdomain'),
        'placeholder' => esc_html__('Enter main Heading', 'textdomain'),
        'default' => esc_html__('Anti-Aging & Skincare', 'textdomain'),
    ]
);

$this->add_control(
    'main_image',
    [
        'label' => esc_html__('Main Image', 'textdomain'),
        'type' => Controls_Manager::MEDIA,
        'default' => [
            'url' => '/wp-content/uploads/2026/03/img-left.webp',
        ],
    ]
);

$this->add_control(
    'slides',
    [
        'label' => 'Slides',
        'type' => Controls_Manager::REPEATER,
        'fields' => [
            [
                'name' => 'title',
                'label' => 'Title',
                'type' => Controls_Manager::TEXT,
                'default' => 'Card Title',
            ],
            [
                'name' => 'description',
                'label' => 'Description',
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'Card description goes here.',
            ],
            [
                'name' => 'image',
                'label' => 'Image',
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider1.webp',
                    'id' => '',
                ],
            ],
            [
                'name' => 'tag',
                'label' => 'Tag',
                'type' => Controls_Manager::TEXT,
                'default' => 'Card Tag',
            ],
            'price' => [
                'name' => 'price',
                'label' => 'Price',
                'type' => Controls_Manager::TEXT,
                'default' => '$99',
            ],
            'unit' => [
                'name' => 'unit',
                'label' => 'Unit',
                'type' => Controls_Manager::TEXT,
                'default' => '/Unit',
            ],
            'link' => [
                'name' => 'link',
                'label' => 'Link',
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
                'default' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
        ],
        'default' => [
            [
                'title' => 'Wrinkle Relaxers',
                'description' => 'Smooth fine lines and dynamic wrinkles by relaxing targeted facial muscles.',
                'image' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider1.webp',
                    'id' => '',
                ],
                'tag' => 'Anti-Aging',
                'price' => '$12',
                'unit' => '/Unit',
                'link' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
            [
                'title' => 'Microneedling',
                'description' => 'Stimulate natural collagen production to smooth, firm, and reduce scars.',
                'image' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider2.webp',
                    'id' => '',
                ],
                'tag' => 'Skincare',
                'price' => '$350',
                'unit' => 'From',
                'link' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
            [
                'title' => 'Hormone Therapy',
                'description' => "Restore your body's natural balance with bioidentical hormone replacement.",
                'image' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider3.webp',
                    'id' => '',
                ],
                'tag' => 'Anti-Aging',
                'price' => '$900',
                'unit' => 'Treatment',
                'link' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
            [
                'title' => 'Lip Fillers',
                'description' => 'Restore your bodys natural balance with bioidentical hormone replacement.',
                'image' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider4.webp',
                    'id' => '',

                ],
                'tag' => 'Skincare',
                'price' => '$900',
                'unit' => 'Treatment',
                'link' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
            [
                'title' => 'VI Peel',
                'description' => 'Restore your bodys natural balance with bioidentical hormone replacement.',
                'image' => [
                    'url' => '/wp-content/uploads/2026/03/img-slider5.webp',
                    'id' => '',

                ],
                'tag' => 'Skincare',
                'price' => '$900',
                'unit' => 'Treatment',
                'link' => [
                    'url' => 'https://codegearthemes.com/',
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ],
        ],
        'title_field' => '{{{ title }}}',
    ]
);
$this->add_control(
    'section_description',
    [
        'label' => esc_html__('Section Description', 'textdomain'),
        'type' => Controls_Manager::TEXTAREA,
        'placeholder' => esc_html__('Enter section description', 'textdomain'),
        'default' => esc_html__('Elevate your skincare routine with medical precision. Our Los Feliz practice offers advanced anti-aging treatments designed to restore your natural glow safely and effectively.', 'textdomain'),
    ]
);

$this->end_controls_section();
