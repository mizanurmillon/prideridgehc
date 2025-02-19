<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resource extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(ResourcesCategory::class, 'resources_categories_id');
    }

    protected $casts = [
        'id' => 'integer',
        'resources_categories_id' => 'integer',
    ];

    protected $hidden = [
        'status',
        'created_at',
        'deleted_at',
    ];
}
