<?php

return [
    'plural_label' => 'Знижки',
    'label' => 'Знижка',
    'form' => [
        'conditions' => [
            'heading' => 'Умови',
        ],
        'buy_x_get_y' => [
            'heading' => 'Купи X отримай Y',
        ],
        'amount_off' => [
            'heading' => 'Сума знижки',
        ],
        'name' => [
            'label' => 'Назва',
        ],
        'handle' => [
            'label' => 'Ідентифікатор',
        ],
        'starts_at' => [
            'label' => 'Дата початку',
        ],
        'ends_at' => [
            'label' => 'Дата закінчення',
        ],
        'priority' => [
            'label' => 'Пріоритет',
            'helper_text' => 'Знижки з вищим пріоритетом застосовуються першими.',
            'options' => [
                'low' => [
                    'label' => 'Низький',
                ],
                'medium' => [
                    'label' => 'Середній',
                ],
                'high' => [
                    'label' => 'Високий',
                ],
            ],
        ],
        'stop' => [
            'label' => 'Зупинити застосування інших знижок після цієї',
        ],
        'coupon' => [
            'label' => 'Купон',
            'helper_text' => 'Введіть купон для активації знижки. Якщо залишити порожнім — застосується автоматично.',
        ],
        'max_uses' => [
            'label' => 'Макс. використань',
            'helper_text' => 'Залиште порожнім для необмеженого використання.',
        ],
        'max_uses_per_user' => [
            'label' => 'Макс. використань на користувача',
            'helper_text' => 'Залиште порожнім для необмеженого використання.',
        ],
        'minimum_cart_amount' => [
            'label' => 'Мінімальна сума кошика',
        ],
        'min_qty' => [
            'label' => 'Кількість товарів',
            'helper_text' => 'Встановіть кількість товарів для застосування знижки.',
        ],
        'reward_qty' => [
            'label' => 'К-сть безкоштовних товарів',
            'helper_text' => 'Скільки одиниць кожного товару зі знижкою.',
        ],
        'max_reward_qty' => [
            'label' => 'Макс. к-сть нагород',
            'helper_text' => 'Максимальна кількість товарів зі знижкою, незалежно від умов.',
        ],
        'automatic_rewards' => [
            'label' => 'Автоматично додавати нагороди',
            'helper_text' => 'Увімкніть, щоб додавати товари-нагороди, якщо їх немає в кошику.',
        ],
        'fixed_value' => [
            'label' => 'Фіксована сума',
        ],
        'percentage' => [
            'label' => 'Відсоток',
        ],
    ],
    'table' => [
        'name' => [
            'label' => 'Назва',
        ],
        'status' => [
            'label' => 'Статус',
            \Lunar\Models\Discount::ACTIVE => [
                'label' => 'Активна',
            ],
            \Lunar\Models\Discount::PENDING => [
                'label' => 'Очікує',
            ],
            \Lunar\Models\Discount::EXPIRED => [
                'label' => 'Завершена',
            ],
            \Lunar\Models\Discount::SCHEDULED => [
                'label' => 'Запланована',
            ],
        ],
        'type' => [
            'label' => 'Тип',
        ],
        'starts_at' => [
            'label' => 'Дата початку',
        ],
        'ends_at' => [
            'label' => 'Дата закінчення',
        ],
        'created_at' => [
            'label' => 'Створено',
        ],
        'coupon' => [
            'label' => 'Купон',
        ],
    ],
    'pages' => [
        'availability' => [
            'label' => 'Доступність',
        ],
        'edit' => [
            'title' => 'Основна інформація',
        ],
        'limitations' => [
            'label' => 'Обмеження',
        ],
    ],
    'relationmanagers' => [
        'collections' => [
            'title' => 'Колекції',
            'description' => 'Оберіть колекції, на які поширюється ця знижка.',
            'actions' => [
                'attach' => [
                    'label' => 'Прив\'язати колекцію',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'type' => [
                    'label' => 'Тип',
                    'limitation' => [
                        'label' => 'Обмеження',
                    ],
                    'exclusion' => [
                        'label' => 'Виключення',
                    ],
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
        'customers' => [
            'title' => 'Клієнти',
            'description' => 'Оберіть клієнтів, на яких поширюється ця знижка.',
            'actions' => [
                'attach' => [
                    'label' => 'Прив\'язати клієнта',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Ім\'я',
                ],
            ],
        ],
        'brands' => [
            'title' => 'Бренди',
            'description' => 'Оберіть бренди, на які поширюється ця знижка.',
            'actions' => [
                'attach' => [
                    'label' => 'Прив\'язати бренд',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'type' => [
                    'label' => 'Тип',
                    'limitation' => [
                        'label' => 'Обмеження',
                    ],
                    'exclusion' => [
                        'label' => 'Виключення',
                    ],
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
        'products' => [
            'title' => 'Товари',
            'description' => 'Оберіть товари, на які поширюється ця знижка.',
            'actions' => [
                'attach' => [
                    'label' => 'Додати товар',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'type' => [
                    'label' => 'Тип',
                    'limitation' => [
                        'label' => 'Обмеження',
                    ],
                    'exclusion' => [
                        'label' => 'Виключення',
                    ],
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
        'rewards' => [
            'title' => 'Нагороди',
            'description' => 'Оберіть товари, які отримають знижку, якщо вони є в кошику та виконані умови.',
            'actions' => [
                'attach' => [
                    'label' => 'Додати нагороду',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'type' => [
                    'label' => 'Тип',
                    'limitation' => [
                        'label' => 'Обмеження',
                    ],
                    'exclusion' => [
                        'label' => 'Виключення',
                    ],
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
        'conditions' => [
            'title' => 'Умови для товарів і варіантів',
            'description' => 'Оберіть умови для товарів або варіантів для застосування знижки.',
            'actions' => [
                'attach' => [
                    'label' => 'Додати умову',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'type' => [
                    'label' => 'Тип',
                    'limitation' => [
                        'label' => 'Обмеження',
                    ],
                    'exclusion' => [
                        'label' => 'Виключення',
                    ],
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
        'collection_conditions' => [
            'title' => 'Умови для колекцій',
            'description' => 'Оберіть умови для колекцій для застосування знижки.',
            'actions' => [
                'attach' => [
                    'label' => 'Додати умову',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
            ],
        ],
        'productvariants' => [
            'title' => 'Варіанти товарів',
            'description' => 'Оберіть варіанти товарів, на які поширюється ця знижка.',
            'actions' => [
                'attach' => [
                    'label' => 'Додати варіант товару',
                ],
            ],
            'table' => [
                'name' => [
                    'label' => 'Назва',
                ],
                'sku' => [
                    'label' => 'Артикул',
                ],
                'values' => [
                    'label' => 'Опція(ї)',
                ],
            ],
            'form' => [
                'type' => [
                    'options' => [
                        'limitation' => [
                            'label' => 'Обмеження',
                        ],
                        'exclusion' => [
                            'label' => 'Виключення',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
