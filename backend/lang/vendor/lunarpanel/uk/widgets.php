<?php

return [
    'dashboard' => [
        'orders' => [
            'order_stats_overview' => [
                'stat_one' => [
                    'label' => 'Замовлень сьогодні',
                    'increase' => ':percentage% зростання порівняно з :count вчора',
                    'decrease' => ':percentage% зменшення порівняно з :count вчора',
                    'neutral' => 'Без змін порівняно з учора',
                ],
                'stat_two' => [
                    'label' => 'Замовлень за 7 днів',
                    'increase' => ':percentage% зростання порівняно з :count за минулий період',
                    'decrease' => ':percentage% зменшення порівняно з :count за минулий період',
                    'neutral' => 'Без змін порівняно з минулим періодом',
                ],
                'stat_three' => [
                    'label' => 'Замовлень за 30 днів',
                    'increase' => ':percentage% зростання порівняно з :count за минулий період',
                    'decrease' => ':percentage% зменшення порівняно з :count за минулий період',
                    'neutral' => 'Без змін порівняно з минулим періодом',
                ],
                'stat_four' => [
                    'label' => 'Продажі сьогодні',
                    'increase' => ':percentage% зростання порівняно з :total вчора',
                    'decrease' => ':percentage% зменшення порівняно з :total вчора',
                    'neutral' => 'Без змін порівняно з учора',
                ],
                'stat_five' => [
                    'label' => 'Продажі за 7 днів',
                    'increase' => ':percentage% зростання порівняно з :total за минулий період',
                    'decrease' => ':percentage% зменшення порівняно з :total за минулий період',
                    'neutral' => 'Без змін порівняно з минулим періодом',
                ],
                'stat_six' => [
                    'label' => 'Продажі за 30 днів',
                    'increase' => ':percentage% зростання порівняно з :total за минулий період',
                    'decrease' => ':percentage% зменшення порівняно з :total за минулий період',
                    'neutral' => 'Без змін порівняно з минулим періодом',
                ],
            ],
            'order_totals_chart' => [
                'heading' => 'Сума замовлень за рік',
                'series_one' => [
                    'label' => 'Поточний період',
                ],
                'series_two' => [
                    'label' => 'Попередній період',
                ],
                'yaxis' => [
                    'label' => 'Оборот :currency',
                ],
            ],
            'order_sales_chart' => [
                'heading' => 'Звіт замовлень / продажів',
                'series_one' => [
                    'label' => 'Замовлення',
                ],
                'series_two' => [
                    'label' => 'Дохід',
                ],
                'yaxis' => [
                    'series_one' => [
                        'label' => '# Замовлень',
                    ],
                    'series_two' => [
                        'label' => 'Загальна сума',
                    ],
                ],
            ],
            'average_order_value' => [
                'heading' => 'Середня вартість замовлення',
            ],
            'new_returning_customers' => [
                'heading' => 'Нові vs Постійні клієнти',
                'series_one' => [
                    'label' => 'Нові клієнти',
                ],
                'series_two' => [
                    'label' => 'Постійні клієнти',
                ],
            ],
            'popular_products' => [
                'heading' => 'Бестселери (за 12 місяців)',
                'description' => 'Ці показники базуються на кількості появ товару в замовленнях, а не на замовленій кількості.',
            ],
            'latest_orders' => [
                'heading' => 'Останні замовлення',
            ],
        ],
    ],
    'customer' => [
        'stats_overview' => [
            'total_orders' => [
                'label' => 'Всього замовлень',
            ],
            'avg_spend' => [
                'label' => 'Середні витрати',
            ],
            'total_spend' => [
                'label' => 'Загальні витрати',
            ],
        ],
    ],
    'variant_switcher' => [
        'label' => 'Змінити варіант',
        'table' => [
            'sku' => [
                'label' => 'Артикул',
            ],
            'values' => [
                'label' => 'Значення',
            ],
        ],
    ],
];
