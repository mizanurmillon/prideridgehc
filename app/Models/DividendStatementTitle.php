<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DividendStatementTitle extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }

    public function dividendStatements()
    {
        return $this->hasMany(DividendStatement::class);
    }
}
