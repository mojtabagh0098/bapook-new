<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    /**
     * Get a single category by ID
     *
     * @param int $id
     * @return Category|null
     */
    public function get(int $id): ?Category
    {
        return Category::find($id);
    }

    /**
     * Get all categories as an array
     *
     * @return array
     */
    public function all(): array
    {
        return Category::all()->toArray();
    }
}
