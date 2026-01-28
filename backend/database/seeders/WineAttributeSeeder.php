<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Lunar\Models\Attribute;
use Lunar\Models\AttributeGroup;
use Lunar\Models\Language;
use Lunar\Models\Product;

class WineAttributeSeeder extends Seeder
{
    protected Language $language;

    public function run(): void
    {
        $this->language = Language::getDefault() ?? Language::first();

        if (!$this->language) {
            $this->command->error("No language found. Please run lunar:install first.");
            return;
        }

        $this->command->info("Creating wine attributes...");

        // Група атрибутів для вина
        $wineGroup = AttributeGroup::firstOrCreate(
            ['handle' => 'wine-attributes'],
            [
                'name' => [$this->language->code => 'Характеристики вина'],
                'position' => 2,
                'attributable_type' => Product::class,
            ]
        );

        // Атрибут "Солодкість"
        $sweetnessOptions = [
            'Червоне сухе',
            'Червоне напівсухе',
            'Червоне напівсолодке',
            'Червоне солодке',
            'Червоне ігристе',
            'Біле сухе',
            'Біле напівсухе',
            'Біле напівсолодке',
            'Біле солодке',
            'Біле ігристе',
            'Рожеве сухе',
            'Рожеве напівсухе',
            'Рожеве напівсолодке',
            'Рожеве солодке',
            'Рожеве ігристе',
        ];

        $this->createAttribute($wineGroup, 'sweetness', 'Солодкість', $sweetnessOptions);

        // Атрибут "Країна"
        $countryOptions = [
            'Іспанія',
            'Італія',
            'Португалія',
            'Франція',
            'Аргентина',
            'Чилі',
            'Німеччина',
            'ПАР',
            'Австралія',
            'Нова Зеландія',
            'Грузія',
            'Чорногорія',
            'США',
            'Греція',
            'Україна',
            'Азербайджан',
            'Молдова',
            'Австрія',
        ];

        $this->createAttribute($wineGroup, 'country', 'Країна', $countryOptions);

        // Атрибут "Об'єм"
        $volumeOptions = [
            '0.187 л',
            '0.375 л',
            '0.5 л',
            '0.7 л',
            '0.75 л',
            '1 л',
            '1.5 л',
            '3 л',
            '5 л',
        ];

        $this->createAttribute($wineGroup, 'volume', "Об'єм", $volumeOptions);

        // Атрибут "Міцність"
        $strengthOptions = [
            'До 10%',
            '10-12%',
            '12-14%',
            '14-16%',
            '16-20%',
            '20-30%',
            '30-40%',
            'Понад 40%',
        ];

        $this->createAttribute($wineGroup, 'strength', 'Міцність', $strengthOptions);

        // Атрибут "Сорт винограду"
        $grapeOptions = [
            'Каберне Совіньйон',
            'Мерло',
            'Піно Нуар',
            'Шардоне',
            'Совіньйон Блан',
            'Рислінг',
            'Мальбек',
            'Сіра/Шираз',
            'Темпранільо',
            'Санджовезе',
            'Неббіоло',
            'Гренаш',
            'Мускат',
            'Саперані',
            'Ркацителі',
            'Купаж',
        ];

        $this->createAttribute($wineGroup, 'grape', 'Сорт винограду', $grapeOptions);

        $this->command->info("Wine attributes created successfully!");
    }

    protected function createAttribute(
        AttributeGroup $group,
        string $handle,
        string $name,
        array $options
    ): Attribute {
        $lookupValues = collect($options)->mapWithKeys(function ($option) {
            return [Str::slug($option) => $option];
        })->toArray();

        return Attribute::firstOrCreate(
            [
                'handle' => $handle,
                'attribute_group_id' => $group->id,
            ],
            [
                'attribute_type' => Product::class,
                'name' => [$this->language->code => $name],
                'type' => \Lunar\FieldTypes\Dropdown::class,
                'position' => Attribute::where('attribute_group_id', $group->id)->count() + 1,
                'required' => false,
                'filterable' => true,
                'searchable' => true,
                'configuration' => [
                    'lookups' => $lookupValues,
                ],
                'section' => 'main',
                'system' => false,
            ]
        );
    }
}