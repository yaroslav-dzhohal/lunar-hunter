<?php

return [
    'customer_groups' => [
        'title' => 'Групи клієнтів',
        'actions' => [
            'attach' => [
                'label' => 'Прив\'язати групу клієнтів',
            ],
        ],
        'form' => [
            'name' => [
                'label' => 'Назва',
            ],
            'enabled' => [
                'label' => 'Увімкнено',
            ],
            'starts_at' => [
                'label' => 'Дата початку',
            ],
            'ends_at' => [
                'label' => 'Дата закінчення',
            ],
            'visible' => [
                'label' => 'Видимий',
            ],
            'purchasable' => [
                'label' => 'Доступний для покупки',
            ],
        ],
        'table' => [
            'description' => 'Прив\'яжіть групи клієнтів до цього :type для визначення його доступності.',
            'name' => [
                'label' => 'Назва',
            ],
            'enabled' => [
                'label' => 'Увімкнено',
            ],
            'starts_at' => [
                'label' => 'Дата початку',
            ],
            'ends_at' => [
                'label' => 'Дата закінчення',
            ],
            'visible' => [
                'label' => 'Видимий',
            ],
            'purchasable' => [
                'label' => 'Доступний для покупки',
            ],
        ],
    ],
    'channels' => [
        'title' => 'Канали',
        'actions' => [
            'attach' => [
                'label' => 'Запланувати інший канал',
            ],
        ],
        'form' => [
            'enabled' => [
                'label' => 'Увімкнено',
                'helper_text_false' => 'Цей канал не буде увімкнено, навіть якщо вказана дата початку.',
            ],
            'starts_at' => [
                'label' => 'Дата початку',
                'helper_text' => 'Залиште порожнім для доступності з будь-якої дати.',
            ],
            'ends_at' => [
                'label' => 'Дата закінчення',
                'helper_text' => 'Залиште порожнім для безстрокової доступності.',
            ],
        ],
        'table' => [
            'description' => 'Визначте, які канали увімкнено, та заплануйте доступність.',
            'name' => [
                'label' => 'Назва',
            ],
            'enabled' => [
                'label' => 'Увімкнено',
            ],
            'starts_at' => [
                'label' => 'Дата початку',
            ],
            'ends_at' => [
                'label' => 'Дата закінчення',
            ],
        ],
    ],
    'medias' => [
        'title' => 'Медіа',
        'title_plural' => 'Медіа',
        'actions' => [
            'attach' => [
                'label' => 'Прив\'язати медіа',
            ],
            'create' => [
                'label' => 'Створити медіа',
            ],
            'detach' => [
                'label' => 'Відв\'язати',
            ],
            'view' => [
                'label' => 'Переглянути',
            ],
        ],
        'form' => [
            'name' => [
                'label' => 'Назва',
            ],
            'media' => [
                'label' => 'Зображення',
            ],
            'primary' => [
                'label' => 'Основне',
            ],
        ],
        'table' => [
            'image' => [
                'label' => 'Зображення',
            ],
            'file' => [
                'label' => 'Файл',
            ],
            'name' => [
                'label' => 'Назва',
            ],
            'primary' => [
                'label' => 'Основне',
            ],
        ],
        'all_media_attached' => 'Немає доступних зображень товару для прив\'язки',
        'variant_description' => 'Прив\'яжіть зображення товару до цього варіанту',
    ],
    'urls' => [
        'title' => 'URL',
        'title_plural' => 'URL-адреси',
        'actions' => [
            'create' => [
                'label' => 'Створити URL',
            ],
        ],
        'filters' => [
            'language_id' => [
                'label' => 'Мова',
            ],
        ],
        'form' => [
            'slug' => [
                'label' => 'Slug',
            ],
            'default' => [
                'label' => 'За замовчуванням',
            ],
            'language' => [
                'label' => 'Мова',
            ],
        ],
        'table' => [
            'slug' => [
                'label' => 'Slug',
            ],
            'default' => [
                'label' => 'За замовчуванням',
            ],
            'language' => [
                'label' => 'Мова',
            ],
        ],
    ],
    'customer_group_pricing' => [
        'title' => 'Ціни для груп клієнтів',
        'title_plural' => 'Ціни для груп клієнтів',
        'table' => [
            'heading' => 'Ціни для груп клієнтів',
            'description' => 'Прив\'яжіть ціну до груп клієнтів для визначення ціни товару.',
            'empty_state' => [
                'label' => 'Ціни для груп клієнтів відсутні.',
                'description' => 'Створіть ціну для групи клієнтів, щоб почати.',
            ],
            'actions' => [
                'create' => [
                    'label' => 'Додати ціну для групи клієнтів',
                    'modal' => [
                        'heading' => 'Створити ціну для групи клієнтів',
                    ],
                ],
            ],
        ],
    ],
    'pricing' => [
        'title' => 'Ціноутворення',
        'title_plural' => 'Ціноутворення',
        'tab_name' => 'Цінові пороги',
        'table' => [
            'heading' => 'Цінові пороги',
            'description' => 'Зменшуйте ціну при покупці більших кількостей.',
            'empty_state' => [
                'label' => 'Цінові пороги відсутні.',
            ],
            'actions' => [
                'create' => [
                    'label' => 'Додати ціновий поріг',
                ],
            ],
            'price' => [
                'label' => 'Ціна',
            ],
            'customer_group' => [
                'label' => 'Група клієнтів',
                'placeholder' => 'Усі групи клієнтів',
            ],
            'min_quantity' => [
                'label' => 'Мінімальна кількість',
            ],
            'currency' => [
                'label' => 'Валюта',
            ],
        ],
        'form' => [
            'price' => [
                'label' => 'Ціна',
                'helper_text' => 'Ціна покупки до знижок.',
            ],
            'customer_group_id' => [
                'label' => 'Група клієнтів',
                'placeholder' => 'Усі групи клієнтів',
                'helper_text' => 'Виберіть групу клієнтів для застосування цієї ціни.',
            ],
            'min_quantity' => [
                'label' => 'Мінімальна кількість',
                'helper_text' => 'Виберіть мінімальну кількість для цієї ціни.',
                'validation' => [
                    'unique' => 'Група клієнтів та мінімальна кількість мають бути унікальними.',
                ],
            ],
            'currency_id' => [
                'label' => 'Валюта',
                'helper_text' => 'Виберіть валюту для цієї ціни.',
            ],
            'compare_price' => [
                'label' => 'Ціна порівняння',
                'helper_text' => 'Оригінальна ціна або РРЦ для порівняння з ціною покупки.',
            ],
            'basePrices' => [
                'title' => 'Ціни',
                'form' => [
                    'price' => [
                        'label' => 'Ціна',
                        'helper_text' => 'Ціна покупки до знижок.',
                        'sync_price' => 'Ціна синхронізована з валютою за замовчуванням.',
                    ],
                    'compare_price' => [
                        'label' => 'Ціна порівняння',
                        'helper_text' => 'Оригінальна ціна або РРЦ для порівняння з ціною покупки.',
                    ],
                ],
                'tooltip' => 'Автоматично розраховано на основі курсів валют.',
            ],
        ],
    ],
    'tax_rate_amounts' => [
        'table' => [
            'description' => '',
            'percentage' => [
                'label' => 'Відсоток',
            ],
            'tax_class' => [
                'label' => 'Податковий клас',
            ],
        ],
    ],
    'values' => [
        'title' => 'Значення',
        'form' => [
            'name' => [
                'label' => 'Назва',
            ],
        ],
        'table' => [
            'name' => [
                'label' => 'Назва',
            ],
            'position' => [
                'label' => 'Позиція',
            ],
        ],
    ],

];
