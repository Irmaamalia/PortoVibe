<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserSubscription;
use App\Models\Transaction;
class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'description',
        'status'
    ];

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class, 'plan_id');
    }
    public function transactions()
{
    return $this->hasMany(Transaction::class,'plan_id');
}
}
