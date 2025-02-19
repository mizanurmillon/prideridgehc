<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTexDocument extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tex_document()
    {
        return $this->belongsTo(TexDocument::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'id' => 'integer',
            'user_id' => 'integer',
            'tex_document_id' => 'integer',
        ];
    }
}
