<?php

namespace App\Services;

use App\Models\Categories;
use Illuminate\Database\Eloquent\Collection;

class CategoriesService
{
    /**
     * @return Collection<int, Categories>
     */
    public function all(): Collection
    {
        return Categories::query()
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'description']);
    }

    /**
     * @param  array{name: string, description?: string|null}  $attributes
     */
    public function create(array $attributes): Categories
    {
        $category = new Categories;
        $this->save($category, $attributes);

        return $category;
    }

    /**
     * @param  array{name: string, description?: string|null}  $attributes
     */
    public function save(Categories $category, array $attributes): void
    {
        $category->fill([
            'name' => $attributes['name'],
            'description' => $attributes['description'] ?? '',
        ])->save();
    }
}
