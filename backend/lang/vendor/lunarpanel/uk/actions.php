<?php

return [
    'collections' => [
        'create_root' => [
            'label' => 'Створити кореневу колекцію',
        ],
        'create_child' => [
            'label' => 'Створити дочірню колекцію',
        ],
        'move' => [
            'label' => 'Перемістити колекцію',
        ],
        'delete' => [
            'label' => 'Видалити',
            'notifications' => [
                'cannot_delete' => [
                    'title' => 'Неможливо видалити',
                    'body' => 'Ця колекція має дочірні колекції і не може бути видалена.',
                ],
            ],
        ],
    ],
    'orders' => [
        'update_status' => [
            'label' => 'Оновити статус',
            'wizard' => [
                'step_one' => [
                    'label' => 'Статус',
                ],
                'step_two' => [
                    'label' => 'Листи та сповіщення',
                    'no_mailers' => 'Для цього статусу немає доступних листів.',
                ],
                'step_three' => [
                    'label' => 'Перегляд і збереження',
                    'no_mailers' => 'Листи для перегляду не вибрано.',
                ],
            ],
            'notification' => [
                'label' => 'Статус замовлення оновлено',
            ],
            'billing_email' => [
                'label' => 'Email для рахунків',
            ],
            'shipping_email' => [
                'label' => 'Email для доставки',
            ],
        ],

    ],
];
