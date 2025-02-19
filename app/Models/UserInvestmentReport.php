<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInvestmentReport extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function investment_reports()
    {
        return $this->belongsTo(InvestmentReports::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array {
        return [
            'id' => 'integer',
            'user_id' => 'integer',
            'investment_report_id' => 'integer',
        ];
    }
}
