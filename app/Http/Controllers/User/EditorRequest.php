<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EditorRequestModel;
class EditorRequest extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
     /**
     * Menampilkan form pendaftaran editor.
     */
    public function create()
    {
        $editorRequest = EditorRequestModel::where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('user.formdaftareditor', compact('editorRequest'));
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
    {
     
        $request->validate([
            'reason' => 'required|string|min:20',
            'portfolio_link' => 'nullable|url',
        ]);

        // Cek apakah masih ada pengajuan pending
        $existingRequest = EditorRequestModel::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return back()
                ->with('error', 'Anda masih memiliki pengajuan editor yang sedang diproses.');
        }

        EditorRequestModel::create([
            'user_id' => auth()->id(),
            'reason' => $request->reason,
            'portfolio_link' => $request->portfolio_link,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.index')
            ->with('success', 'Pengajuan editor berhasil dikirim dan sedang menunggu review.');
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
