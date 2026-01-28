<?php

return [

    'label' => 'Група колекцій',

    'plural_label' => 'Групи колекцій',

    'table' => [
        'name' => [
            'label' => 'Назва',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
        'collections_count' => [
            'label' => 'К-сть колекцій',
        ],
    ],

    'form' => [
        'name' => [
            'label' => 'Назва',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
    ],

    'action' => [
        'delete' => [
            'notification' => [
                'error_protected' => 'Цю групу колекцій не можна видалити, оскільки з нею пов\'язані колекції.',
            ],
        ],
    ],
];
