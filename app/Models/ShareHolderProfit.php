<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShareHolderProfit extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'properties_id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function property()
    {
        return $this->belongsTo(Properties::class, 'properties_id');
    }

    public function userProfits()
    {
        return $this->hasMany(UserProfit::class, 'shere_holder_profit_id');
    }
}
