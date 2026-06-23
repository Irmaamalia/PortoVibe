<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolios;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
class PortfolioViewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $portfolios = Portfolios::with('template')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.portofolios', compact('portfolios'));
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
        $portfolio = Portfolios::with('template')
            ->findOrFail($id);

        $templatePath = storage_path(
            'app/public/' .
            $portfolio->template->template_path .
            '/index.html'
        );

        if (!file_exists($templatePath)) {
            abort(404, 'Template tidak ditemukan');
        }

        $html = file_get_contents($templatePath);

        $replace = [

            '{{title}}'      => $portfolio->title,
            '{{job_title}}'  => $portfolio->job_title,
            '{{about}}'      => $portfolio->about,
            '{{email}}'      => $portfolio->email,
            '{{phone}}'      => $portfolio->phone,
            '{{location}}'   => $portfolio->location,

            '{{name}}'       => Auth::user()->name,

            '{{photo}}'      => $portfolio->photo
                ? asset('storage/'.$portfolio->photo)
                : '',

        ];

        $html = str_replace(
            array_keys($replace),
            array_values($replace),
            $html
        );

        return response($html);
    }
    public function publish(int $id)
{
    $portfolio = Portfolios::where('user_id', Auth::id())
                    ->findOrFail($id);

    $portfolio->update([
        'is_published' => true,
        'published_at' => now(),
    ]);

    return back()->with('success','Portofolio berhasil dipublish');
}
public function unpublish(int $id)
{
    $portfolio = Portfolios::where(
        'user_id',
        Auth::id()
    )->findOrFail($id);

    $portfolio->update([
        'is_published' => false,
        'published_at' => null,
    ]);

    return back()->with(
        'success',
        'Portofolio berhasil di-unpublish'
    );
}
public function website($slug)
{
    $portfolio = Portfolios::with('template')
        ->where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    $templatePath = storage_path(
        'app/public/' .
        $portfolio->template->template_path .
        '/index.html'
    );

    if (!file_exists($templatePath)) {
        abort(404);
    }

    $html = file_get_contents($templatePath);

    $replace = [

        '{{title}}'      => $portfolio->title,
        '{{job_title}}'  => $portfolio->job_title,
        '{{about}}'      => $portfolio->about,
        '{{email}}'      => $portfolio->email,
        '{{phone}}'      => $portfolio->phone,
        '{{location}}'   => $portfolio->location,

        '{{name}}'       => $portfolio->user->name,

        '{{photo}}'      => $portfolio->photo
            ? asset('storage/'.$portfolio->photo)
            : '',
    ];

    $html = str_replace(
        array_keys($replace),
        array_values($replace),
        $html
    );

    return response($html);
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
