<?php

return [
    'label' => 'Варіант товару',
    'plural_label' => 'Варіанти товарів',
    'pages' => [
        'edit' => [
            'title' => 'Основна інформація',
        ],
        'media' => [
            'title' => 'Медіа',
            'form' => [
                'no_selection' => [
                    'label' => 'Зображення для цього варіанту наразі не вибрано.',
                ],
                'no_media_available' => [
                    'label' => 'Для цього товару наразі немає доступних медіафайлів.',
                ],
                'images' => [
                    'label' => 'Основне зображення',
                    'helper_text' => 'Виберіть зображення товару, яке представляє цей варіант.',
                ],
            ],
        ],
        'identifiers' => [
            'title' => 'Ідентифікатори',
        ],
        'inventory' => [
            'title' => 'Склад',
        ],
        'shipping' => [
            'title' => 'Доставка',
        ],
    ],
    'form' => [
        'sku' => [
            'label' => 'Артикул',
        ],
        'gtin' => [
            'label' => 'Глобальний номер товару (GTIN)',
        ],
        'mpn' => [
            'label' => 'Номер виробника (MPN)',
        ],
        'ean' => [
            'label' => 'UPC/EAN',
        ],
        'stock' => [
            'label' => 'В наявності',
        ],
        'backorder' => [
            'label' => 'Під замовлення',
        ],
        'purchasable' => [
            'label' => 'Можливість покупки',
            'options' => [
                'always' => 'Завжди',
                'in_stock' => 'В наявності',
                'in_stock_or_on_backorder' => 'В наявності або під замовлення',
            ],
        ],
        'unit_quantity' => [
            'label' => 'Кількість в одиниці',
            'helper_text' => 'Скільки окремих одиниць становить 1 одиницю товару.',
        ],
        'min_quantity' => [
            'label' => 'Мінімальна кількість',
            'helper_text' => 'Мінімальна кількість варіанту товару для одної покупки.',
        ],
        'quantity_increment' => [
            'label' => 'Крок кількості',
            'helper_text' => 'Варіант товару має купуватися кратно цій кількості.',
        ],
        'tax_class_id' => [
            'label' => 'Податковий клас',
        ],
        'shippable' => [
            'label' => 'Доставляється',
        ],
        'length_value' => [
            'label' => 'Довжина',
        ],
        'length_unit' => [
            'label' => 'Одиниця довжини',
        ],
        'width_value' => [
            'label' => 'Ширина',
        ],
        'width_unit' => [
            'label' => 'Одиниця ширини',
        ],
        'height_value' => [
            'label' => 'Висота',
        ],
        'height_unit' => [
            'label' => 'Одиниця висоти',
        ],
        'weight_value' => [
            'label' => 'Вага',
        ],
        'weight_unit' => [
            'label' => 'Одиниця ваги',
        ],
    ],
];
