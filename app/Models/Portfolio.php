<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Portfolio Model
 *
 * @mixin Eloquent
 */
class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url'
    ];

}
