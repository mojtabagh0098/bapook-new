<?php

namespace App\Services;

use App\Models\Project;

class ProjectService
{
    /**
     * Get a single project by ID
     *
     * @param int $id
     * @return Project|null
     */
    public function get(int $id): ?Project
    {
        return Project::find($id);
    }

    /**
     * Get all projects
     *
     * @return array
     */
    public function all(): array
    {
        return Project::all()->toArray();
    }

    /**
     * Create a new project
     *
     * @param array $data
     * @return Project
     */
    public function create(array $data): Project
    {
        return Project::create($data);
    }

    /**
     * Update a project by ID
     *
     * @param int $id
     * @param array $data
     * @return Project|null
     */
    public function update(Project $project, array $data): ?Project
    {
        if ($project) {
            $project->update($data);
        }

        return $project;
    }

    /**
     * Delete a project by ID
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $project = $this->get($id);
        return $project ? $project->delete() : false;
    }

    /**
     * Get a single project by conditions
     *
     * @param array $conditions
     * @return Project|null
     */
    public function findOneBy(array $conditions): ?Project
    {
        return Project::where($conditions)->first();
    }

    /**
     * Get a list of projects by conditions
     *
     * @param array $conditions
     * @return array
     */
    public function findBy(array $conditions): array
    {
        return Project::where($conditions)->get()->toArray();
    }

    /**
     * Reset skills and set category for a project
     *
     * @param Project $project
     * @param int $category_id
     * @return bool
     */
    public function resetSkillsAndSetCategory(Project $project, int $category_id): bool
    {
        $project->skills()->sync([]);
        return $project->update(['category_id' => $category_id]);
    }


}
