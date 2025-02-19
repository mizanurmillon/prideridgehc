<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'properties_id',
        'image_url',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'id'        => 'integer',
            'properties_id' => 'integer',
        ];
    }

    // Relationships
    public function property()
    {
        return $this->belongsTo(Properties::class, 'properties_id');
    }
}
