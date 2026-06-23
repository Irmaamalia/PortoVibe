<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubscriptionPlan;
use App\Models\User;
class UserSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'started_at',
        'expired_at',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }
    protected $casts = [

    'started_at'=>'datetime',

    'expired_at'=>'datetime',

];
}
