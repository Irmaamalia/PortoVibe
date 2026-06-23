<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Template;
use App\Models\Transaction;
use App\Models\UserSubscription;
class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return view('admin.dashboard', [
        'totalUsers' => User::count(),
        'totalTemplates' => Template::count(),
        'totalEditors' => User::whereHas('role', function($q){
            $q->where('name', 'Editor');
        })->count(),

        'totalUsage' => Template::sum('total_usage'),

        'premiumUsers' => UserSubscription::where('status', 'active')
            ->where('expired_at', '>', now())
            ->count(),

        'transactions' => Transaction::latest()->take(5)->get(),

        'topTemplates' => Template::orderByDesc('total_usage')
            ->take(5)
            ->get(),
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
