<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpenJobs extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_name',
        'slug',
        'location',
        'work_hour',
        'work_type',
        'description',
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
}
