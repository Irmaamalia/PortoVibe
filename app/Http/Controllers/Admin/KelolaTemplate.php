<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemplateCategory;
use Illuminate\Support\Str;
class KelolaTemplate extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $categories = TemplateCategory::latest()->paginate(10);

        return view('admin.templatekategori', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.formtemplate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'name' => 'required|unique:template_categories,name'
        ]);

        TemplateCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()
            ->route('KelolaTemplate.index')
            ->with('success', 'Kategori berhasil ditambahkan');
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
    public function edit($id)
{
    $templateCategory = TemplateCategory::findOrFail($id);

    return view(
        'admin.edittemplatecategory',
        compact('templateCategory')
    );
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $templateCategory = TemplateCategory::findOrFail($id);

    $request->validate([
        'name' => 'required|unique:template_categories,name,' . $id
    ]);

    $templateCategory->update([
        'name' => $request->name,
        'slug' => Str::slug($request->name),
    ]);

    return redirect()
        ->route('KelolaTemplate.index')
        ->with('success', 'Kategori berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $templateCategory = TemplateCategory::findOrFail($id);

    $templateCategory->delete();

    return redirect()
        ->route('KelolaTemplate.index')
        ->with('success', 'Kategori berhasil dihapus');
}
}
