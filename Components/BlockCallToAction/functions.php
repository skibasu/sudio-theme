<?php

namespace Flynt\Components\BlockCallToAction;

function getACFLayout(): array
{
    return [
        'name' => 'blockCallToAction',
        'label' => __('Block: Call to Action', 'flynt'),
        'sub_fields' => [
            [
                'label' => __('Heading', 'flynt'),
                'name' => 'heading',
                'type' => 'text',
                'required' => 1,
            ],
            [
                'label' => __('Description', 'flynt'),
                'name' => 'description',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => '',
                'required' => 0,
            ],
            [
                'label' => __('Link', 'flynt'),
                'name' => 'link',
                'type' => 'link',
                'return_format' => 'array',
                'required' => 0,
            ],
            [
                'label' => __('Tone', 'flynt'),
                'name' => 'tone',
                'type' => 'button_group',
                'choices' => [
                    'light' => __('Light', 'flynt'),
                    'dark' => __('Dark', 'flynt'),
                ],
                'default_value' => 'light',
                'required' => 1,
            ],
        ],
    ];
}
