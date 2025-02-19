<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingDocument extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];


    protected function casts(): array {
        return [
            'id'        => 'integer',
            'meeting_id' => 'integer',
        ];
    }

    public function meeting() {
        return $this->belongsTo(Meeting::class);
    }
}
