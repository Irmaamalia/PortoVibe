<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\EditorRequestModel;
use App\Models\UserSubscription;
use Carbon\Carbon;
use App\Models\Role;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function editorRequests()
    {
        return $this->hasMany(EditorRequestModel::class);
    }
    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }
    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class)
            ->where('status', 'active')
            ->where('expired_at', '>', now());
    }
    public function isPremium(): bool
    {
        return $this->activeSubscription()->exists();
    }
    public function premiumRemainingDays()
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return 0;
        }

        return Carbon::now()->diffInDays(
            $subscription->expired_at,
            false
        );
    }
    
    public function role()
{
    return $this->belongsTo(Role::class, 'role_id');
}
}