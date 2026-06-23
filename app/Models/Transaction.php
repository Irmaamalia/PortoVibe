<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\SubscriptionPlan;
class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'invoice_code',
        'order_id',
        'snap_token',
        'transaction_id',
        'total_price',
        'payment_method',
        'payment_status',
        'fraud_status',
        'paid_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }
    
}
