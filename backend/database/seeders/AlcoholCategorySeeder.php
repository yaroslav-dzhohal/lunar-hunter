<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Lunar\FieldTypes\Text;
use Lunar\FieldTypes\TranslatedText;
use Lunar\Models\Collection;
use Lunar\Models\CollectionGroup;
use Lunar\Models\Language;
use Lunar\Models\Url;

class AlcoholCategorySeeder extends Seeder
{
    protected CollectionGroup $collectionGroup;
    protected Language $language;

    public function run(): void
    {
        $catalogPath = base_path('alcohol.json');

        if (!file_exists($catalogPath)) {
            $this->command->error("alcohol.json not found at: {$catalogPath}");
            return;
        }

        $catalog = json_decode(file_get_contents($catalogPath), true);

        if (!$catalog || !isset($catalog['categories'])) {
            $this->command->error("Invalid alcohol.json structure");
            return;
        }

        $this->language = Language::getDefault() ?? Language::first();

        if (!$this->language) {
            $this->command->error("No language found. Please run lunar:install first.");
            return;
        }

        $this->collectionGroup = CollectionGroup::firstOrCreate(
            ['handle' => 'alcohol'],
            ['name' => 'Алкоголь']
        );

        $this->command->info("Seeding alcohol categories into collection group: {$this->collectionGroup->name}");

        $count = 0;
        foreach ($catalog['categories'] as $category) {
            $count += $this->createCollection($category);
        }

        $this->command->info("Created {$count} alcohol categories successfully!");
    }

    protected function createCollection(array $category, ?Collection $parent = null): int
    {
        $count = 1;

        $slug = Str::slug($category['name']);

        $collection = new Collection([
            'collection_group_id' => $this->collectionGroup->id,
            'attribute_data' => [
                'name' => new TranslatedText([
                    $this->language->code => new Text($category['name']),
                ]),
            ],
        ]);

        if ($parent) {
            $collection->appendToNode($parent)->save();
        } else {
            $collection->saveAsRoot();
        }

        $fullSlug = $parent
            ? $this->buildFullSlug($parent, $slug)
            : $slug;

        Url::create([
            'language_id' => $this->language->id,
            'element_type' => Collection::class,
            'element_id' => $collection->id,
            'slug' => $fullSlug,
            'default' => true,
        ]);

        if (!empty($category['children'])) {
            foreach ($category['children'] as $child) {
                $count += $this->createCollection($child, $collection);
            }
        }

        return $count;
    }

    protected function buildFullSlug(Collection $parent, string $slug): string
    {
        $parentUrl = $parent->urls()->where('default', true)->first();

        if ($parentUrl) {
            return $parentUrl->slug . '/' . $slug;
        }

        return $slug;
    }
}