<?php

return [

    'label' => 'Опція товару',

    'plural_label' => 'Опції товарів',

    'table' => [
        'name' => [
            'label' => 'Назва',
        ],
        'label' => [
            'label' => 'Мітка',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
        'shared' => [
            'label' => 'Спільна',
        ],
    ],

    'form' => [
        'name' => [
            'label' => 'Назва',
        ],
        'label' => [
            'label' => 'Мітка',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
    ],

    'widgets' => [
        'product-options' => [
            'notifications' => [
                'save-variants' => [
                    'success' => [
                        'title' => 'Варіанти товару збережено',
                    ],
                ],
            ],
            'actions' => [
                'cancel' => [
                    'label' => 'Скасувати',
                ],
                'save-options' => [
                    'label' => 'Зберегти опції',
                ],
                'add-shared-option' => [
                    'label' => 'Додати спільну опцію',
                    'form' => [
                        'product_option' => [
                            'label' => 'Опція товару',
                        ],
                        'no_shared_components' => [
                            'label' => 'Немає доступних спільних опцій.',
                        ],
                        'preselect' => [
                            'label' => 'Попередньо вибрати всі значення за замовчуванням.',
                        ],
                    ],
                ],
                'add-restricted-option' => [
                    'label' => 'Додати опцію',
                ],
            ],
            'options-list' => [
                'empty' => [
                    'heading' => 'Опції товару не налаштовані',
                    'description' => 'Додайте спільну або обмежену опцію товару, щоб почати генерувати варіанти.',
                ],
            ],
            'options-table' => [
                'title' => 'Опції товару',
                'configure-options' => [
                    'label' => 'Налаштувати опції',
                ],
                'table' => [
                    'option' => [
                        'label' => 'Опція',
                    ],
                    'values' => [
                        'label' => 'Значення',
                    ],
                ],
            ],
            'variants-table' => [
                'title' => 'Варіанти товару',
                'actions' => [
                    'create' => [
                        'label' => 'Створити варіант',
                    ],
                    'edit' => [
                        'label' => 'Редагувати',
                    ],
                    'delete' => [
                        'label' => 'Видалити',
                    ],
                ],
                'empty' => [
                    'heading' => 'Варіанти не налаштовані',
                ],
                'table' => [
                    'new' => [
                        'label' => 'НОВИЙ',
                    ],
                    'option' => [
                        'label' => 'Опція',
                    ],
                    'sku' => [
                        'label' => 'Артикул',
                    ],
                    'price' => [
                        'label' => 'Ціна',
                    ],
                    'stock' => [
                        'label' => 'Залишок',
                    ],
                ],
            ],
        ],
    ],

];
