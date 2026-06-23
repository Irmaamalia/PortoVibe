<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EditorRequestModel;

class VerifikasiEditor extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $editorRequests = EditorRequestModel::with('user')
        ->latest()
        ->get();

    return view('admin.VerifikasiEditor', compact('editorRequests'));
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
    
    $editorRequest = EditorRequestModel::findOrFail($id);

    // Jika diterima
    if ($request->status == 'approved') {

        $editorRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Ubah role user menjadi editor
        $editorRequest->user->update([
            'role' => 'editor'
        ]);

        return redirect()
            ->route('VerifikasiEditor.index')
            ->with('success', 'Pengajuan editor berhasil disetujui.');
    }

    // Jika ditolak
    if ($request->status == 'rejected') {

        $editorRequest->update([
            'status'      => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('VerifikasiEditor.index')
            ->with('success', 'Pengajuan editor berhasil ditolak.');
    }

    return redirect()
        ->route('VerifikasiEditor.index')
        ->with('error', 'Status tidak valid.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
