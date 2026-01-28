<?php

return [

    'label' => 'Атрибут',

    'plural_label' => 'Атрибути',

    'table' => [
        'name' => [
            'label' => 'Назва',
        ],
        'description' => [
            'label' => 'Опис',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
        'type' => [
            'label' => 'Тип',
        ],
    ],

    'form' => [
        'attributable_type' => [
            'label' => 'Тип',
        ],
        'name' => [
            'label' => 'Назва',
        ],
        'description' => [
            'label' => 'Опис',
            'helper' => 'Використовується для відображення підказки під полем',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
        'searchable' => [
            'label' => 'Доступний для пошуку',
        ],
        'filterable' => [
            'label' => 'Доступний для фільтрації',
        ],
        'required' => [
            'label' => 'Обов\'язковий',
        ],
        'type' => [
            'label' => 'Тип',
        ],
        'validation_rules' => [
            'label' => 'Правила валідації',
            'helper' => 'Правила для поля атрибуту, наприклад: min:1|max:10|...',
        ],
    ],
];
