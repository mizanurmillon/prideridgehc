<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voting extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function voteCandidates()
    {
        return $this->hasMany(VoteCandidate::class);
    }

    // Define relationship to Votes (1-to-many relationship)
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'id' => 'integer',
    ];
}
