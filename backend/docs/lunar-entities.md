# Lunar PHP - Сутності та їх зв'язки

## Огляд архітектури

Lunar - це headless e-commerce платформа для Laravel. Вона надає бекенд для управління товарами, замовленнями, клієнтами тощо, а фронтенд ви будуєте самостійно.

```
┌─────────────────────────────────────────────────────────────────┐
│                         LUNAR HUB                                │
│                    (Адмін-панель Filament)                       │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        LUNAR CORE                                │
│  Products │ Collections │ Orders │ Customers │ Carts │ etc.     │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                      YOUR FRONTEND                               │
│              (API / Livewire / Inertia / SPA)                    │
└─────────────────────────────────────────────────────────────────┘
```

---

## 1. Product (Товар)

**Модель:** `Lunar\Models\Product`

Центральна сутність магазину. Товар сам по собі не має ціни - ціни прив'язані до варіантів.

### Зв'язки:
```
Product
├── ProductType (тип товару - визначає набір атрибутів)
├── ProductVariant[] (варіанти - розміри, кольори, etc.)
├── Collection[] (категорії/колекції)
├── Brand (бренд)
├── Media[] (зображення)
├── Url[] (URL-адреси)
├── Tag[] (теги)
└── Channel[] (канали продажу)
```

### Приклад створення:
```php
use Lunar\Models\Product;
use Lunar\Models\ProductType;
use Lunar\FieldTypes\Text;
use Lunar\FieldTypes\TranslatedText;

$product = Product::create([
    'product_type_id' => ProductType::first()->id,
    'status' => 'published',
    'attribute_data' => [
        'name' => new TranslatedText([
            'uk' => new Text('Вино Каберне'),
        ]),
        'description' => new TranslatedText([
            'uk' => new Text('Опис товару...'),
        ]),
    ],
]);
```

---

## 2. ProductVariant (Варіант товару)

**Модель:** `Lunar\Models\ProductVariant`

Конкретна версія товару з ціною та залишками. Кожен товар має мінімум 1 варіант.

### Приклади варіантів:
- Футболка → Варіанти: S, M, L, XL (розміри)
- Вино → Варіанти: 0.75л, 1.5л (об'єм)
- Телефон → Варіанти: 64GB чорний, 128GB білий

### Зв'язки:
```
ProductVariant
├── Product (батьківський товар)
├── Price[] (ціни в різних валютах)
├── TaxClass (клас оподаткування)
├── ProductOptionValue[] (значення опцій: колір, розмір)
└── Media[] (фото конкретного варіанту)
```

### Приклад:
```php
use Lunar\Models\ProductVariant;
use Lunar\Models\Price;

$variant = ProductVariant::create([
    'product_id' => $product->id,
    'sku' => 'WINE-CAB-075',
    'stock' => 100,
    'purchasable' => 'always',
]);

// Додати ціну
Price::create([
    'priceable_type' => ProductVariant::class,
    'priceable_id' => $variant->id,
    'currency_id' => $currency->id,
    'price' => 45000, // 450.00 грн (в копійках!)
]);
```

---

## 3. ProductType (Тип товару)

**Модель:** `Lunar\Models\ProductType`

Шаблон товару, який визначає які атрибути будуть доступні.

### Навіщо потрібен:
- **Вино** → атрибути: Солодкість, Країна, Сорт винограду
- **Зброя** → атрибути: Калібр, Тип затвору, Довжина ствола
- **Одяг** → атрибути: Матеріал, Сезон

### Зв'язки:
```
ProductType
├── Product[] (товари цього типу)
├── AttributeGroup[] (групи атрибутів)
└── ProductOption[] (опції для варіантів)
```

### Приклад:
```php
use Lunar\Models\ProductType;
use Lunar\Models\AttributeGroup;

$wineType = ProductType::create(['name' => 'Вино']);

// Прив'язати групу атрибутів
$wineType->mappedAttributes()->attach(
    AttributeGroup::where('handle', 'wine-attributes')->first()
);
```

---

## 4. Attribute & AttributeGroup (Атрибути)

**Моделі:** `Lunar\Models\Attribute`, `Lunar\Models\AttributeGroup`

Атрибути - це характеристики товарів (колір, розмір, країна, etc.).

### Структура:
```
AttributeGroup (Група атрибутів)
│   name: "Характеристики вина"
│   handle: "wine-attributes"
│
├── Attribute: Солодкість (dropdown)
│   └── lookups: [сухе, напівсухе, солодке]
│
├── Attribute: Країна (dropdown)
│   └── lookups: [Італія, Франція, Грузія]
│
└── Attribute: Об'єм (text)
```

### Типи атрибутів:
| Тип | Клас | Опис |
|-----|------|------|
| Text | `Lunar\FieldTypes\Text` | Простий текст |
| TranslatedText | `Lunar\FieldTypes\TranslatedText` | Багатомовний текст |
| Dropdown | `Lunar\FieldTypes\Dropdown` | Випадаючий список |
| Number | `Lunar\FieldTypes\Number` | Число |
| Toggle | `Lunar\FieldTypes\Toggle` | Так/Ні |
| ListField | `Lunar\FieldTypes\ListField` | Список значень |

### Важливі поля атрибута:
```php
Attribute::create([
    'name' => ['uk' => 'Країна'],
    'handle' => 'country',
    'type' => Dropdown::class,
    'filterable' => true,    // Доступний для фільтрації на фронтенді
    'searchable' => true,    // Індексується для пошуку
    'required' => false,
    'configuration' => [
        'lookups' => [
            'italy' => 'Італія',
            'france' => 'Франція',
        ],
    ],
]);
```

---

## 5. Collection & CollectionGroup (Колекції/Категорії)

**Моделі:** `Lunar\Models\Collection`, `Lunar\Models\CollectionGroup`

Колекції - це категорії товарів з підтримкою ієрархії (nested set).

### Структура:
```
CollectionGroup: "Каталог"
│
├── Collection: Зброя
│   ├── Collection: Вогнепальна зброя
│   │   ├── Collection: Гладкоствольна
│   │   └── Collection: Нарізна
│   └── Collection: Пневматична зброя
│
└── Collection: Оптика
    ├── Collection: Приціли
    └── Collection: Біноклі

CollectionGroup: "Алкоголь"
│
├── Collection: Вино
│   ├── Collection: Червоне вино
│   └── Collection: Біле вино
└── Collection: Міцні напої
```

### Навіщо CollectionGroup:
- Дозволяє мати кілька незалежних дерев категорій
- Наприклад: "Основний каталог", "Сезонні товари", "Розпродаж"

### Приклад створення з ієрархією:
```php
use Lunar\Models\Collection;
use Lunar\Models\CollectionGroup;

$group = CollectionGroup::create([
    'name' => 'Каталог',
    'handle' => 'catalog',
]);

// Коренева категорія
$weapons = new Collection([
    'collection_group_id' => $group->id,
    'attribute_data' => [
        'name' => new TranslatedText(['uk' => new Text('Зброя')]),
    ],
]);
$weapons->saveAsRoot();

// Дочірня категорія
$firearms = new Collection([
    'collection_group_id' => $group->id,
    'attribute_data' => [
        'name' => new TranslatedText(['uk' => new Text('Вогнепальна зброя')]),
    ],
]);
$firearms->appendToNode($weapons)->save();
```

---

## 6. Brand (Бренд)

**Модель:** `Lunar\Models\Brand`

Виробник або торгова марка товару.

```php
use Lunar\Models\Brand;

$brand = Brand::create(['name' => 'Beretta']);

// Прив'язати до товару
$product->update(['brand_id' => $brand->id]);
```

---

## 7. Price & Currency (Ціни та Валюти)

**Моделі:** `Lunar\Models\Price`, `Lunar\Models\Currency`

### Важливо:
- Ціни зберігаються в **найменших одиницях** (копійки, центи)
- 450.00 грн = `45000` в базі
- Підтримка кількох валют

```php
use Lunar\Models\Currency;
use Lunar\Models\Price;

$uah = Currency::create([
    'code' => 'UAH',
    'name' => 'Українська гривня',
    'exchange_rate' => 1,
    'decimal_places' => 2,
    'default' => true,
]);

Price::create([
    'priceable_type' => ProductVariant::class,
    'priceable_id' => $variant->id,
    'currency_id' => $uah->id,
    'price' => 45000, // 450.00 грн
    'compare_price' => 55000, // Стара ціна (для знижок)
    'tier' => 1, // Кількість для оптових цін
]);
```

### Оптові ціни (tiers):
```php
// Роздрібна ціна (1+ шт)
Price::create(['tier' => 1, 'price' => 45000]);

// Оптова ціна (10+ шт)
Price::create(['tier' => 10, 'price' => 40000]);

// Велика оптова (100+ шт)
Price::create(['tier' => 100, 'price' => 35000]);
```

---

## 8. Cart & CartLine (Кошик)

**Моделі:** `Lunar\Models\Cart`, `Lunar\Models\CartLine`

Кошик покупця з товарами.

```php
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;

// Отримати поточний кошик (або створити)
$cart = CartSession::current();

// Додати товар
$cart->lines()->create([
    'purchasable_type' => ProductVariant::class,
    'purchasable_id' => $variant->id,
    'quantity' => 2,
]);

// Розрахувати підсумки
$cart = $cart->calculate();

echo $cart->total->formatted(); // "900,00 ₴"
```

---

## 9. Order & OrderLine (Замовлення)

**Моделі:** `Lunar\Models\Order`, `Lunar\Models\OrderLine`

Оформлене замовлення з історією.

### Статуси замовлення:
```
pending → awaiting-payment → payment-received → dispatched → delivered
                          └→ cancelled
```

```php
use Lunar\Models\Order;

// Створити замовлення з кошика
$order = $cart->createOrder();

// Або вручну
$order = Order::create([
    'channel_id' => $channel->id,
    'currency_id' => $currency->id,
    'status' => 'pending',
    'customer_id' => $customer->id,
    // ...
]);
```

---

## 10. Customer & CustomerGroup (Клієнти)

**Моделі:** `Lunar\Models\Customer`, `Lunar\Models\CustomerGroup`

### Групи клієнтів:
- **Retail** - роздрібні покупці
- **Wholesale** - оптові покупці (інші ціни)
- **VIP** - особливі умови

```php
use Lunar\Models\Customer;
use Lunar\Models\CustomerGroup;

$wholesale = CustomerGroup::create(['name' => 'Оптовики']);

$customer = Customer::create([
    'first_name' => 'Іван',
    'last_name' => 'Петренко',
    'company_name' => 'ТОВ Компанія',
]);

$customer->customerGroups()->attach($wholesale);
```

---

## 11. Channel (Канал продажу)

**Модель:** `Lunar\Models\Channel`

Канали дозволяють продавати в різних місцях з різними налаштуваннями.

### Приклади каналів:
- **Webstore** - основний сайт
- **Mobile App** - мобільний додаток
- **Marketplace** - Rozetka, Prom.ua
- **B2B Portal** - оптовий портал

```php
use Lunar\Models\Channel;

$webstore = Channel::create([
    'name' => 'Інтернет-магазин',
    'handle' => 'webstore',
    'default' => true,
]);

// Товар доступний тільки на певних каналах
$product->channels()->attach($webstore);
```

---

## 12. URL (URL-адреси)

**Модель:** `Lunar\Models\Url`

SEO-friendly URL для товарів, колекцій, брендів.

```php
use Lunar\Models\Url;

Url::create([
    'language_id' => $language->id,
    'element_type' => Product::class,
    'element_id' => $product->id,
    'slug' => 'vyno-cabernet-sauvignon-075l',
    'default' => true,
]);

// Отримати URL товару
$product->defaultUrl?->slug; // "vyno-cabernet-sauvignon-075l"
```

---

## 13. Tax (Податки)

**Моделі:** `Lunar\Models\TaxClass`, `Lunar\Models\TaxZone`, `Lunar\Models\TaxRate`

### Структура:
```
TaxZone (Україна)
└── TaxRate (ПДВ 20%)
    └── TaxClass (Стандартний)

TaxZone (ЄС)
└── TaxRate (VAT 21%)
```

```php
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Lunar\Models\TaxRate;

$zone = TaxZone::create(['name' => 'Україна', 'default' => true]);

$rate = TaxRate::create([
    'tax_zone_id' => $zone->id,
    'name' => 'ПДВ',
]);

$rate->taxRateAmounts()->create([
    'tax_class_id' => TaxClass::first()->id,
    'percentage' => 20,
]);
```

---

## Діаграма зв'язків

```
                    ┌──────────────┐
                    │ ProductType  │
                    └──────┬───────┘
                           │ has many
                           ▼
┌─────────┐         ┌──────────────┐         ┌────────────┐
│  Brand  │────────▶│   Product    │◀────────│ Collection │
└─────────┘         └──────┬───────┘         └────────────┘
                           │ has many
                           ▼
                    ┌──────────────┐
                    │ProductVariant│
                    └──────┬───────┘
                           │ has many
              ┌────────────┼────────────┐
              ▼            ▼            ▼
        ┌─────────┐  ┌──────────┐  ┌─────────┐
        │  Price  │  │  Media   │  │  Stock  │
        └─────────┘  └──────────┘  └─────────┘
              │
              ▼
        ┌──────────┐
        │ Currency │
        └──────────┘
```

---

## Рекомендації по організації

### 1. Типи товарів
Створюйте окремий ProductType для кожної категорії з унікальними атрибутами:
- Вино, Міцний алкоголь, Пиво
- Зброя, Оптика, Аксесуари
- Одяг, Взуття

### 2. Атрибути
- `filterable: true` - для атрибутів, які будуть фільтрами на сайті
- `searchable: true` - для атрибутів, які потрібно шукати
- Використовуйте `Dropdown` для обмеженого набору значень

### 3. Колекції
- Створюйте CollectionGroup для різних цілей (Каталог, Акції, Сезонні)
- Використовуйте ієрархію розумно (не більше 3-4 рівнів)

### 4. Варіанти
- Один варіант = одна одиниця обліку (SKU)
- Ціни завжди на варіантах, не на товарах

### 5. Канали та групи клієнтів
- Використовуйте для різних цін B2B/B2C
- Можна приховувати товари для певних груп

---

## Корисні команди

```bash
# Створити адміна
php artisan lunar:create-admin

# Очистити кеш
php artisan lunar:cache:purge

# Перевірити налаштування
php artisan lunar:verify

# Пошукова індексація (якщо використовується)
php artisan lunar:search:index
```

---

## Додаткові ресурси

- [Офіційна документація](https://lunarphp.io/docs)
- [GitHub репозиторій](https://github.com/lunarphp/lunar)
- [Discord спільнота](https://discord.gg/lunar)