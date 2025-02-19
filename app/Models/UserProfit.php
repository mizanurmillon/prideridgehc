<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfit extends Model
{
    protected $guarded = [];

    public function shareHolderProfit()
    {
        return $this->belongsTo(ShareHolderProfit::class, 'shere_holder_profit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'id' => 'integer',
            'user_id' => 'integer',
            'shere_holder_profit_id' => 'integer',
        ];
    }
}
