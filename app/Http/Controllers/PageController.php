<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Show a page by name.
     *
     * @param string $pageName
     * @return \Illuminate\View\View
     */
    public function show(string $pageName): View
    {
        // Special handling for work page
        if ($pageName === 'work') {
            $projects = [
                [
                    'title' => 'Project 1',
                    'description' => 'Description here',
                    'image' => '/images/sample1.png'
                ],
                [
                    'title' => 'Project 2',
                    'description' => 'Description here',
                    'image' => '/images/sample2.png'
                ]
            ];

            return view('work', compact('projects'));
        }

        // Try to load page from database
        $page = Page::where('name', $pageName)->first();

        $page = Page::where('name', $pageName)->first();

        if ($page) {
            return view('pages.show', compact('page'));
        }


        // Fallback: static view
        if (view()->exists($pageName)) {
            return view($pageName);
        }

        abort(404, 'Page not found');
    }
}
