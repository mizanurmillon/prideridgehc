<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CMS extends Model
{

    protected $fillable = [
        'page','section','title','sub_title','description','short_description','image_url','background_image','button_text','button_link','button_text_one','button_link_one','other','status'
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
}
