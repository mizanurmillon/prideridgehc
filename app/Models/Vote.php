<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vote extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['user_id', 'voting_id', 'candidate_id'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'voting_id' => 'integer',
        'candidate_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Voting model (A vote belongs to a voting)
    public function voting()
    {
        return $this->belongsTo(Voting::class);
    }

    // Relationship with VoteCandidate model (A vote belongs to a vote candidate)
    public function candidate()
    {
        return $this->belongsTo(VoteCandidate::class, 'candidate_id');
    }
}
