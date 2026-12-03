<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    /** One category has many notices. */
    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
    }
}
