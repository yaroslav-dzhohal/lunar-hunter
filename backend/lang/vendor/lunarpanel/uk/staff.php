<?php

return [

    'label' => 'Співробітник',

    'plural_label' => 'Співробітники',

    'table' => [
        'first_name' => [
            'label' => 'Ім\'я',
        ],
        'last_name' => [
            'label' => 'Прізвище',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'admin' => [
            'badge' => 'Супер адмін',
        ],
    ],

    'form' => [
        'first_name' => [
            'label' => 'Ім\'я',
        ],
        'last_name' => [
            'label' => 'Прізвище',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'password' => [
            'label' => 'Пароль',
            'hint' => 'Скинути пароль',
        ],
        'admin' => [
            'label' => 'Супер адмін',
            'helper' => 'Ролі супер адміна не можна змінювати в панелі.',
        ],
        'roles' => [
            'label' => 'Ролі',
            'helper' => ':roles мають повний доступ',
        ],
        'permissions' => [
            'label' => 'Дозволи',
        ],
        'role' => [
            'label' => 'Назва ролі',
        ],
    ],

    'action' => [
        'acl' => [
            'label' => 'Контроль доступу',
        ],
        'add-role' => [
            'label' => 'Додати роль',
        ],
        'delete-role' => [
            'label' => 'Видалити роль',
            'heading' => 'Видалити роль: :role',
        ],
    ],

    'acl' => [
        'title' => 'Контроль доступу',
        'tooltip' => [
            'roles-included' => 'Дозвіл включено в такі ролі',
        ],
        'notification' => [
            'updated' => 'Оновлено',
            'error' => 'Помилка',
            'no-role' => 'Роль не зареєстрована в Lunar',
            'no-permission' => 'Дозвіл не зареєстрований в Lunar',
            'no-role-permission' => 'Роль і дозвіл не зареєстровані в Lunar',
        ],
    ],

];
