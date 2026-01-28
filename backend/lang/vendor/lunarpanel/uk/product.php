<?php

return [

    'label' => 'Товар',

    'plural_label' => 'Товари',

    'tabs' => [
        'all' => 'Усі',
        'published' => 'Опубліковані',
        'draft' => 'Чернетки',
    ],

    'status' => [
        'unpublished' => [
            'content' => 'Наразі у статусі чернетки, цей товар прихований для всіх каналів та груп клієнтів.',
        ],
        'availability' => [
            'customer_groups' => 'Цей товар наразі недоступний для всіх груп клієнтів.',
            'channels' => 'Цей товар наразі недоступний для всіх каналів.',
        ],
    ],

    'table' => [
        'status' => [
            'label' => 'Статус',
            'states' => [
                'deleted' => 'Видалено',
                'draft' => 'Чернетка',
                'published' => 'Опубліковано',
            ],
        ],
        'name' => [
            'label' => 'Назва',
        ],
        'brand' => [
            'label' => 'Бренд',
        ],
        'sku' => [
            'label' => 'Артикул',
        ],
        'stock' => [
            'label' => 'Залишок',
        ],
        'producttype' => [
            'label' => 'Тип товару',
        ],
    ],

    'actions' => [
        'edit_status' => [
            'label' => 'Оновити статус',
            'heading' => 'Оновити статус',
        ],
    ],

    'form' => [
        'name' => [
            'label' => 'Назва',
        ],
        'brand' => [
            'label' => 'Бренд',
        ],
        'sku' => [
            'label' => 'Артикул',
        ],
        'producttype' => [
            'label' => 'Тип товару',
        ],
        'status' => [
            'label' => 'Статус',
            'options' => [
                'published' => [
                    'label' => 'Опубліковано',
                    'description' => 'Цей товар буде доступний для всіх увімкнених груп клієнтів та каналів',
                ],
                'draft' => [
                    'label' => 'Чернетка',
                    'description' => 'Цей товар буде прихований для всіх каналів та груп клієнтів',
                ],
            ],
        ],
        'tags' => [
            'label' => 'Теги',
            'helper_text' => 'Розділяйте теги натисканням Enter, Tab або кома (,)',
        ],
        'collections' => [
            'label' => 'Колекції',
            'select_collection' => 'Оберіть колекцію',
        ],
    ],

    'pages' => [
        'availability' => [
            'label' => 'Доступність',
        ],
        'edit' => [
            'title' => 'Основна інформація',
        ],
        'identifiers' => [
            'label' => 'Ідентифікатори товару',
        ],
        'inventory' => [
            'label' => 'Склад',
        ],
        'pricing' => [
            'form' => [
                'tax_class_id' => [
                    'label' => 'Податковий клас',
                ],
                'tax_ref' => [
                    'label' => 'Податкове посилання',
                    'helper_text' => 'Необов\'язково, для інтеграції зі сторонніми системами.',
                ],
            ],
        ],
        'shipping' => [
            'label' => 'Доставка',
        ],
        'variants' => [
            'label' => 'Варіанти',
        ],
        'collections' => [
            'label' => 'Колекції',
            'select_collection' => 'Оберіть колекцію',
        ],
        'associations' => [
            'label' => 'Пов\'язані товари',
        ],
    ],

];
