<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Template;
use App\Models\PortfolioSection;
use App\Models\portfolios;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\TemplateCategory;

class TemplateUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = Template::with('category')
            ->latest()
            ->get();
        $categories = TemplateCategory::all();
        return view('user.templates', compact('templates', 'categories'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function show()
    {
        //
    }
    public function create(Request $request)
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
   public function download($id)
{
    $template = Template::findOrFail($id);

    $user = Auth::user();

    // Cek jika template premium
    if ($template->type == 'premium') {

        if (!$user->isPremium()) {

            return back()->with(
                'error',
                'Template Premium hanya bisa didownload oleh akun Premium.'
            );

        }

    }

    // Tambah jumlah download
    $template->increment('total_usage');

    return response()->download(
        storage_path('app/public/' . $template->template_file),
        $template->slug . '.zip'
    );
}
    /**
     * Update the specified resource in storage.
     */
    public function filter(Request $request)
{
    $query = Template::with('category');

    if ($request->type == 'free' || $request->type == 'premium') {
        $query->where('type', $request->type);
    }

    if (is_numeric($request->type)) {
        $query->where('category_id', $request->type);
    }

    return response()->json($query->get()->map(function ($t) {
        return [
            'id' => $t->id,
            'title' => $t->title,
            'description' => $t->description,
            'thumbnail' => $t->thumbnail,
            'type' => $t->type,
            'demo_url' => $t->demo_url,
            'category_name' => $t->category->name ?? '-'
        ];
    }));
}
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
