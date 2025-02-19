<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Meeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    public function meeting_documents()
    {
        return $this->hasMany(MeetingDocument::class);
    }
    protected function casts(): array {
        return [
            'id'        => 'integer',
        ];
    }
}
