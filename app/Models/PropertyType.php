<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'icon',
        'status',
    ];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'id'        => 'integer'
        ];
    }

    // Relationships
    public function sub_properties()
    {
        return $this->hasMany(SubProperty::class);
    }
    public function properties()
    {
        return $this->hasMany(Properties::class,'property_type_id');
    }
}
