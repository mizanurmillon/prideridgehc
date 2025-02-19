<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceImage extends Model
{
    protected $fillable = [
        'service_id',
        'image_url',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];


    protected function casts(): array {
        return [
            'id'        => 'integer',
            'service_id' => 'integer',
        ];
    }

    // Relationships
    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
