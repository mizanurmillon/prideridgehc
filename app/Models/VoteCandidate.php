<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VoteCandidate extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'voting_id' => 'integer',
    ];

    public function voting()
    {
        return $this->belongsTo(Voting::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidate_id');  // Ensure it uses the correct foreign key 'candidate_id'
    }
}
