<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Carbon\Carbon;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the identifier that will be stored in the JWT subject claim.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Return the primary key of the user (id)
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'deleted_at',
        'email_verified_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'id' => 'integer',
    ];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
    public function login_histories()
    {
        return $this->hasMany(LoginHistory::class);
    }

    public function properties()
    {
        return $this->belongsToMany(Properties::class, 'user_properties', 'user_id', 'property_id')
            ->withPivot('investment', 'share_ownd')
            ->withTimestamps();
    }

    public function investmentReports()
    {
        return $this->belongsToMany(InvestmentReports::class, 'user_investment_reports', 'user_id', 'investment_report_id');
    }

    public function shareHolderProfits()
    {
        return $this->hasMany(ShareHolderProfit::class, 'user_id', 'id');
    }

    public function userProfits()
    {
        return $this->hasMany(UserProfit::class);
    }

    public function userTexDocument()
    {
        return $this->belongsToMany(UserTexDocument::class, 'user_tex_documents', 'user_id', 'tex_document_id');
    }

}
