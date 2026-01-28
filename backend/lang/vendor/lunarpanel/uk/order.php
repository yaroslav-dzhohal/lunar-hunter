<?php

return [

    'label' => 'Замовлення',

    'plural_label' => 'Замовлення',

    'breadcrumb' => [
        'manage' => 'Керувати',
    ],

    'tabs' => [
        'all' => 'Усі',
    ],

    'transactions' => [
        'capture' => 'Списано',
        'intent' => 'Очікування',
        'refund' => 'Повернено',
        'failed' => 'Помилка',
    ],

    'table' => [
        'status' => [
            'label' => 'Статус',
        ],
        'reference' => [
            'label' => 'Номер',
        ],
        'customer_reference' => [
            'label' => 'Номер клієнта',
        ],
        'customer' => [
            'label' => 'Клієнт',
        ],
        'tags' => [
            'label' => 'Теги',
        ],
        'postcode' => [
            'label' => 'Поштовий індекс',
        ],
        'email' => [
            'label' => 'Email',
            'copy_message' => 'Email скопійовано',
        ],
        'phone' => [
            'label' => 'Телефон',
        ],
        'total' => [
            'label' => 'Сума',
        ],
        'date' => [
            'label' => 'Дата',
        ],
        'new_customer' => [
            'label' => 'Тип клієнта',
        ],
        'placed_after' => [
            'label' => 'Розміщено після',
        ],
        'placed_before' => [
            'label' => 'Розміщено до',
        ],
    ],

    'form' => [
        'address' => [
            'first_name' => [
                'label' => 'Ім\'я',
            ],
            'last_name' => [
                'label' => 'Прізвище',
            ],
            'line_one' => [
                'label' => 'Адреса (рядок 1)',
            ],
            'line_two' => [
                'label' => 'Адреса (рядок 2)',
            ],
            'line_three' => [
                'label' => 'Адреса (рядок 3)',
            ],
            'company_name' => [
                'label' => 'Назва компанії',
            ],
            'tax_identifier' => [
                'label' => 'Податковий номер',
            ],
            'contact_phone' => [
                'label' => 'Телефон',
            ],
            'contact_email' => [
                'label' => 'Email',
            ],
            'city' => [
                'label' => 'Місто',
            ],
            'state' => [
                'label' => 'Область / Регіон',
            ],
            'postcode' => [
                'label' => 'Поштовий індекс',
            ],
            'country_id' => [
                'label' => 'Країна',
            ],
        ],

        'reference' => [
            'label' => 'Номер',
        ],
        'status' => [
            'label' => 'Статус',
        ],
        'transaction' => [
            'label' => 'Транзакція',
        ],
        'amount' => [
            'label' => 'Сума',

            'hint' => [
                'less_than_total' => 'Ви збираєтесь списати суму меншу за загальну вартість транзакції',
            ],
        ],

        'notes' => [
            'label' => 'Примітки',
        ],
        'confirm' => [
            'label' => 'Підтвердити',

            'alert' => 'Потрібне підтвердження',

            'hint' => [
                'capture' => 'Будь ласка, підтвердіть списання коштів',
                'refund' => 'Будь ласка, підтвердіть повернення коштів.',
            ],
        ],
    ],

    'infolist' => [
        'notes' => [
            'label' => 'Примітки',
            'placeholder' => 'Немає приміток до цього замовлення',
        ],
        'delivery_instructions' => [
            'label' => 'Інструкції з доставки',
        ],
        'shipping_total' => [
            'label' => 'Вартість доставки',
        ],
        'paid' => [
            'label' => 'Сплачено',
        ],
        'refund' => [
            'label' => 'Повернення',
        ],
        'unit_price' => [
            'label' => 'Ціна за одиницю',
        ],
        'quantity' => [
            'label' => 'Кількість',
        ],
        'sub_total' => [
            'label' => 'Підсумок',
        ],
        'discount_total' => [
            'label' => 'Знижка',
        ],
        'total' => [
            'label' => 'Разом',
        ],
        'current_stock_level' => [
            'message' => 'Поточний залишок: :count',
        ],
        'purchase_stock_level' => [
            'message' => 'на момент замовлення: :count',
        ],
        'status' => [
            'label' => 'Статус',
        ],
        'reference' => [
            'label' => 'Номер',
        ],
        'customer_reference' => [
            'label' => 'Номер клієнта',
        ],
        'channel' => [
            'label' => 'Канал',
        ],
        'date_created' => [
            'label' => 'Дата створення',
        ],
        'date_placed' => [
            'label' => 'Дата розміщення',
        ],
        'new_returning' => [
            'label' => 'Новий / Постійний',
        ],
        'new_customer' => [
            'label' => 'Новий клієнт',
        ],
        'returning_customer' => [
            'label' => 'Постійний клієнт',
        ],
        'shipping_address' => [
            'label' => 'Адреса доставки',
        ],
        'billing_address' => [
            'label' => 'Платіжна адреса',
        ],
        'address_not_set' => [
            'label' => 'Адресу не вказано',
        ],
        'billing_matches_shipping' => [
            'label' => 'Збігається з адресою доставки',
        ],
        'additional_info' => [
            'label' => 'Додаткова інформація',
        ],
        'no_additional_info' => [
            'label' => 'Немає додаткової інформації',
        ],
        'tags' => [
            'label' => 'Теги',
        ],
        'timeline' => [
            'label' => 'Хронологія',
        ],
        'transactions' => [
            'label' => 'Транзакції',
            'placeholder' => 'Немає транзакцій',
        ],
        'alert' => [
            'requires_capture' => 'Це замовлення ще потребує списання коштів.',
            'partially_refunded' => 'Це замовлення було частково повернено.',
            'refunded' => 'Це замовлення було повернено.',
        ],
    ],

    'action' => [
        'bulk_update_status' => [
            'label' => 'Оновити статус',
            'notification' => 'Статус замовлень оновлено',
        ],
        'update_status' => [
            'new_status' => [
                'label' => 'Новий статус',
            ],
            'additional_content' => [
                'label' => 'Додатковий вміст',
            ],
            'additional_email_recipient' => [
                'label' => 'Додатковий отримувач email',
                'placeholder' => 'необов\'язково',
            ],
        ],
        'download_order_pdf' => [
            'label' => 'Завантажити PDF',
            'notification' => 'Завантаження PDF замовлення',
        ],
        'edit_address' => [
            'label' => 'Редагувати',

            'notification' => [
                'error' => 'Помилка',

                'billing_address' => [
                    'saved' => 'Платіжну адресу збережено',
                ],

                'shipping_address' => [
                    'saved' => 'Адресу доставки збережено',
                ],
            ],
        ],
        'edit_tags' => [
            'label' => 'Редагувати',
            'form' => [
                'tags' => [
                    'label' => 'Теги',
                    'helper_text' => 'Розділяйте теги натисканням Enter, Tab або кома (,)',
                ],
            ],
        ],
        'capture_payment' => [
            'label' => 'Списати кошти',

            'notification' => [
                'error' => 'Виникла проблема зі списанням',
                'success' => 'Списання успішне',
            ],
        ],
        'refund_payment' => [
            'label' => 'Повернути',

            'notification' => [
                'error' => 'Виникла проблема з поверненням',
                'success' => 'Повернення успішне',
            ],
        ],
    ],

];
