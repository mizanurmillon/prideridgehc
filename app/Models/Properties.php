<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Properties extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'status',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'id'        => 'integer',
            'user_id' => 'integer',
            'property_type_id' => 'integer',
            'sub_property_id' => 'integer',
        ];
    }

    public function property_type()
    {
        return $this->belongsTo(PropertyType::class);
    }
    public function sub_propertie()
    {
        return $this->belongsTo(SubProperty::class, 'sub_property_id');
    }
    public function images()
    {
        return $this->hasMany(PropertyImage::class, 'properties_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_properties', 'property_id')
            ->withPivot('investment', 'share_ownd')
            ->withTimestamps();
    }

    public function shareHolderProfits()
    {
        return $this->hasMany(ShareHolderProfit::class, 'properties_id');
    }
}
