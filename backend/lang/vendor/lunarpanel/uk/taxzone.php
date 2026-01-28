<?php

return [

    'label' => 'Податкова зона',

    'plural_label' => 'Податкові зони',

    'table' => [
        'name' => [
            'label' => 'Назва',
        ],
        'zone_type' => [
            'label' => 'Тип зони',
        ],
        'active' => [
            'label' => 'Активна',
        ],
        'default' => [
            'label' => 'За замовчуванням',
        ],
    ],

    'form' => [
        'name' => [
            'label' => 'Назва',
        ],
        'zone_type' => [
            'label' => 'Тип зони',
            'options' => [
                'country' => 'Обмежити за країнами',
                'states' => 'Обмежити за областями',
                'postcodes' => 'Обмежити за поштовими індексами',
            ],
        ],
        'price_display' => [
            'label' => 'Відображення ціни',
            'options' => [
                'include_tax' => 'Включати податок',
                'exclude_tax' => 'Виключати податок',
            ],
        ],
        'active' => [
            'label' => 'Активна',
        ],
        'default' => [
            'label' => 'За замовчуванням',
        ],

        'zone_countries' => [
            'label' => 'Країни',
        ],

        'zone_country' => [
            'label' => 'Країна',
        ],

        'zone_states' => [
            'label' => 'Області',
        ],

        'zone_postcodes' => [
            'label' => 'Поштові індекси',
            'helper' => 'Вводьте кожен індекс з нового рядка. Підтримуються шаблони, наприклад 01*',
        ],

    ],

];
