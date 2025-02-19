<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubProperty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_type_id',
        'name',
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
            'id'        => 'integer',
        ];
    }


    // Relationships
    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function properties()
    {

        return $this->hasMany(Properties::class);
    }
}
