<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\UserSubscription;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\User;



class SubscriptionController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * ===============================
     * HALAMAN SUBSCRIPTION
     * ===============================
     */
    public function index()
{
    $plans = SubscriptionPlan::latest()->get();

    $subscription = Auth::user()
        ->activeSubscription()
        ->with('plan')
        ->first();

    return view('user.upgrade-plan', compact(
        'plans',
        'subscription'
    ));
}

    /**
     * ===============================
     * CHECKOUT
     * ===============================
     */
    public function checkout(Request $request)
{
    $request->validate([
        'plan_id' => 'required|exists:subscription_plans,id',
    ]);

    $user = Auth::user();
    $plan = SubscriptionPlan::findOrFail($request->plan_id);

    DB::beginTransaction();

    try {

        $orderId = 'ORD-' . strtoupper(Str::random(12));

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'invoice_code' => $orderId,
            'order_id' => $orderId,
            'total_price' => $plan->price,
            'payment_method' => 'Midtrans',
            'payment_status' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $plan->price
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        $transaction->update([
            'snap_token' => $snapToken
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'snap_token' => $snapToken
        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    /**
     * ===============================
     * CALLBACK MIDTRANS
     * ===============================
     */
    public function callback(Request $request)
    {
       
        $serverKey = config('midtrans.server_key');

        $signature = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signature != $request->signature_key) {

            return response()->json([
                'message'=>'Invalid Signature'
            ],403);

        }

        DB::beginTransaction();

        try {

            $transaction = Transaction::where(
                'order_id',
                $request->order_id
            )->first();

            if(!$transaction){

                return response()->json([
                    'message'=>'Transaction Not Found'
                ],404);

            }

            $transaction->update([

                'transaction_id'=>$request->transaction_id,

                'payment_status'=>$request->transaction_status,

                'fraud_status'=>$request->fraud_status,

                'paid_at'=>now()

            ]);

            if(

                $request->transaction_status=="settlement"

                ||

                $request->transaction_status=="capture"

            ){

                $plan = $transaction->plan;

               UserSubscription::updateOrCreate(

                    [

                        'user_id'=>$transaction->user_id,

                        'status'=>'active'

                    ],

                    [

                        'plan_id'=>$plan->id,

                        'started_at'=>now(),

                        'expired_at'=>now()->addDays($plan->duration_days),

                        'status'=>'active'

                    ]

                );

            }

            DB::commit();

            return response()->json([

                'success'=>true

            ]);

        }

        catch(\Exception $e){

            DB::rollBack();

            return response()->json([

                'message'=>$e->getMessage()

            ],500);

        }

    }

    /**
     * ===============================
     * STATUS PREMIUM
     * ===============================
     */
    public function status()
    {
        $user = Auth::user();

        return response()->json([

            'premium'=>$user->isPremium(),

            'remaining_days'=>$user->premiumRemainingDays()

        ]);
    }

    /**
     * ===============================
     * HISTORY TRANSAKSI
     * ===============================
     */
    public function history()
    {

        $transactions = Transaction::where(

            'user_id',

            Auth::id()

        )

        ->latest()

        ->get();

        return view(

            'user.subscription_history',

            compact('transactions')

        );

    }

    /**
     * ===============================
     * CANCEL SUBSCRIPTION
     * ===============================
     */
    public function cancel()
    {

        $subscription = UserSubscription::where(

            'user_id',

            Auth::id()

        )

        ->where(

            'status',

            'active'

        )

        ->first();

        if(!$subscription){

            return back()->with(

                'error',

                'Subscription tidak ditemukan.'

            );

        }

        $subscription->update([

            'status'=>'cancelled'

        ]);

        return back()->with(

            'success',

            'Subscription berhasil dibatalkan.'

        );

    }
}
