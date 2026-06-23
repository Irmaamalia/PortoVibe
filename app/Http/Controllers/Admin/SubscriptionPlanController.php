<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use App\Models\UserSubscription;
class SubscriptionPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $plans = SubscriptionPlan::latest()->paginate(10);

        return view('admin.subscription', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subscriptiontambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'name'=>'required|max:100',

            'price'=>'required|numeric|min:0',

            'duration_days'=>'required|integer|min:1',

            'description'=>'nullable'

        ]);

        SubscriptionPlan::create([

            'name'=>$request->name,

            'price'=>$request->price,

            'duration_days'=>$request->duration_days,

            'description'=>$request->description

        ]);

        return redirect()
            ->route('subscription-plan.index')
            ->with('success','Paket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subscription_plan = SubscriptionPlan::findOrFail($id);
        return view('admin.subscriptionedit', compact('subscription_plan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubscriptionPlan $subscription_plan)
    {
        $request->validate([

            'name'=>'required|max:100',

            'price'=>'required|numeric|min:0',

            'duration_days'=>'required|integer|min:1',

            'description'=>'nullable'

        ]);

        $subscription_plan->update([

            'name'=>$request->name,

            'price'=>$request->price,

            'duration_days'=>$request->duration_days,

            'description'=>$request->description

        ]);

        return redirect()
            ->route('subscription-plan.index')
            ->with('success','Paket berhasil diupdate.');
    }


    /**
     * Remove the specified resource from storage.
     */
     public function destroy(SubscriptionPlan $subscription_plan)
    {
        if($subscription_plan->subscriptions()->exists()){

            return back()->with(
                'error',
                'Paket sudah digunakan user.'
            );

        }

        $subscription_plan->delete();

        return back()->with(
            'success',
            'Paket berhasil dihapus.'
        );
    }
    public function transactions()
{
    $transactions = Transaction::with([
        'user',
        'plan'
    ])
    ->latest()
    ->paginate(10);

    return view(
        'admin.riwayatTransaksi',
        compact('transactions')
    );
}
public function approve(int $id)
    {
        DB::beginTransaction();

        try {

            $transaction = Transaction::with('plan', 'user')->findOrFail($id);

            // 1. update transaksi
            $transaction->update([
                'payment_status' => 'settlement',
                'paid_at' => now()
            ]);

            $plan = $transaction->plan;

            // 2. jadikan user premium
            UserSubscription::updateOrCreate(
                [
                    'user_id' => $transaction->user_id,
                    'status' => 'active'
                ],
                [
                    'plan_id' => $plan->id,
                    'started_at' => now(),
                    'expired_at' => now()->addDays($plan->duration_days),
                    'status' => 'active'
                ]
            );

            DB::commit();

            return back()->with('success', 'User berhasil di-upgrade menjadi premium');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
