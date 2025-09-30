<?php

namespace App\Services;

use App\Models\Skill;

class SkillService
{
    /**
     * Get a single Skill by ID
     *
     * @param int $id
     * @return Skill|null
     */
    public function get(int $id): ?Skill
    {
        return Skill::find($id);
    }

    /**
     * Get all skills as an array
     *
     * @return array
     */
    public function all(): array
    {
        return Skill::all()->toArray();
    }

    /**
     * Get skills by category ID
     *
     * @param int $categoryId
     * @param int $offset
     * @return array
     */
    public function getByCategoryId(int $categoryId, int $offset = 0): array
    {
        return Skill::where('category_id', $categoryId)
            ->offset($offset)
            ->limit(12)
            ->get()
            ->toArray();
    }
}
