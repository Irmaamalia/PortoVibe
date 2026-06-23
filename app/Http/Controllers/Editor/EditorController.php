<?php

namespace App\Http\Controllers\Editor;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\Template;
use App\models\User;
use Illuminate\Support\Facades\Auth;
use App\models\TemplateCategory;
use Illuminate\Support\Str;
use ZipArchive;
use Illuminate\Support\Facades\File;
class EditorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $templates = Template::with('category')
        ->where('editor_id', auth()->id())
        ->latest()
        ->get();

    $totalTemplates = $templates->count();
    $totalUsage = $templates->sum('total_usage');

    return view('editor.dashboard', compact(
        'templates',
        'totalTemplates',
        'totalUsage'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        $categories = TemplateCategory::all();

        return view('editor.uploadtemplate', compact('categories'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title'=>'required|max:255',
        'category_id'=>'required|exists:template_categories,id',
        'description'=>'required',
        'thumbnail'=>'required|image|max:2048',
        'template_file'=>'required|mimes:zip|max:20480',
        'demo_url'=>'required|url',
        'type'=>'required|in:free,premium',
    ]);

    $thumbnail = $request->file('thumbnail')
        ->store('templates/thumbnails','public');

    $zip = $request->file('template_file')
        ->store('templates/files','public');

    Template::create([

        'editor_id'=>auth()->id(),

        'category_id'=>$request->category_id,

        'title'=>$request->title,

        'slug'=>Str::slug($request->title),

        'description'=>$request->description,

        'thumbnail'=>$thumbnail,

        'template_file'=>$zip,

        'demo_url'=>$request->demo_url,

        'type'=>$request->type,

        'total_usage'=>0,

    ]);

    return redirect()
        ->route('editor.index')
        ->with('success','Template berhasil diupload.');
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
    $template = Template::where('editor_id', auth()->id())
        ->findOrFail($id);
  
    $categories = TemplateCategory::all();

    return view('editor.edittemplate', compact(
        'template',
        'categories'
    ));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $template = Template::where('editor_id', auth()->id())
        ->findOrFail($id);

    $request->validate([
        'title' => 'required|max:255',
        'category_id' => 'required|exists:template_categories,id',
        'description' => 'required',
        'demo_url' => 'required|url',
        'type' => 'required|in:free,premium',
        'thumbnail' => 'nullable|image|max:2048',
        'template_file' => 'nullable|mimes:zip|max:20480',
    ]);

    $data = [
        'category_id' => $request->category_id,
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'description' => $request->description,
        'demo_url' => $request->demo_url,
        'type' => $request->type,
    ];

    // Update thumbnail jika ada
    if ($request->hasFile('thumbnail')) {

        if ($template->thumbnail &&
            Storage::disk('public')->exists($template->thumbnail)) {

            Storage::disk('public')->delete($template->thumbnail);
        }

        $data['thumbnail'] = $request->file('thumbnail')
            ->store('templates/thumbnails', 'public');
    }

    // Update ZIP jika ada
    if ($request->hasFile('template_file')) {

        if ($template->template_file &&
            Storage::disk('public')->exists($template->template_file)) {

            Storage::disk('public')->delete($template->template_file);
        }

        $data['template_file'] = $request->file('template_file')
            ->store('templates/files', 'public');
    }

    $template->update($data);

    return redirect()
        ->route('editor.index')
        ->with('success', 'Template berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $template = Template::where('editor_id', auth()->id())
        ->findOrFail($id);

    if ($template->thumbnail &&
        Storage::disk('public')->exists($template->thumbnail)) {

        Storage::disk('public')->delete($template->thumbnail);
    }

    if ($template->template_file &&
        Storage::disk('public')->exists($template->template_file)) {

        Storage::disk('public')->delete($template->template_file);
    }

    $template->delete();

    return redirect()
        ->route('editor.index')
        ->with('success', 'Template berhasil dihapus');
}
}
