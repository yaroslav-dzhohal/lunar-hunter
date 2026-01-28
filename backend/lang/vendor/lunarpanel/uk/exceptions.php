<?php

return [
    'non_purchasable_item' => 'Модель ":class" не реалізує інтерфейс purchasable.',
    'cart_line_id_mismatch' => 'Цей рядок кошика не належить цьому кошику',
    'invalid_cart_line_quantity' => 'Очікувана кількість не менше "1", знайдено ":quantity".',
    'maximum_cart_line_quantity' => 'Кількість не може перевищувати :quantity.',
    'carts.invalid_action' => 'Дія з кошиком недійсна',
    'carts.shipping_missing' => 'Потрібна адреса доставки',
    'carts.billing_missing' => 'Потрібна платіжна адреса',
    'carts.billing_incomplete' => 'Платіжна адреса неповна',
    'carts.order_exists' => 'Замовлення для цього кошика вже існує',
    'carts.shipping_option_missing' => 'Відсутній варіант доставки',
    'missing_currency_price' => 'Ціна для валюти ":currency" не існує',
    'minimum_quantity' => 'Потрібно додати мінімум :quantity одиниць.',
    'quantity_increment' => 'Кількість :quantity має бути кратною :increment',
    'fieldtype_missing' => 'FieldType ":class" не існує',
    'invalid_fieldtype' => 'Клас ":class" не реалізує інтерфейс FieldType.',
    'discounts.invalid_type' => 'Колекція повинна містити тільки ":expected", знайдено ":actual"',
    'disallow_multiple_cart_orders' => 'Кошики можуть мати лише одне пов\'язане замовлення.',
];
