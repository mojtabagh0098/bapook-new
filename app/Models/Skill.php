<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Bid Model
 *
 * @mixin \Eloquent
 */
class Skill extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'categoey_id'
    ];

    /**
     * The projects that belong to the Skill
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_skill_table');
    }
}
