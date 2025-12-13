<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class AdminPageController extends Controller
{
    public function dashboard()
    {
        $pages = Page::all();
        return view('admin.dashboard', compact('pages'));
    }

    public function edit($pageName)
    {
        $page = Page::firstOrCreate(['name' => $pageName]);
        return view('admin.edit-page', compact('page'));
    }

    public function update(Request $request, $pageName)
    {
        $page = Page::where('name', $pageName)->first();

        $page->update([
            'content' => $request->content
        ]);

        return redirect()->route('admin.dashboard')->with('success', ucfirst($pageName).' updated!');
    }
}
