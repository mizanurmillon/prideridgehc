<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResourcesCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $guarded = [];

    public function resources()
    {
        return $this->hasMany(Resource::class, 'resources_categories_id');
    }
}
