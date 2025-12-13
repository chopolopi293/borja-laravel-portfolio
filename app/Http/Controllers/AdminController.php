<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Page;

class AdminController extends Controller
{
    // Show dashboard
    public function dashboard()
    {
        $pages = Page::all();
        return view('admin.dashboard', compact('pages'));
    }

    // List users page
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // Edit user form
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    // Update user
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|in:user,admin',
        ]);

        $user->update($request->only(['name','email','role']));

        return redirect()->route('admin.users')->with('success','User updated.');
    }

    // Delete user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success','User deleted.');
    }

    // Edit a page (home/about/work)
    public function editPage($name)
    {
        $page = Page::firstOrCreate(['name' => $name], ['content' => '']);
        return view('admin.edit-page', compact('page'));
    }

    // Update page content
    public function updatePage(Request $request, $name)
    {
        $page = Page::firstOrCreate(['name' => $name]);

        $request->validate([
            'content' => 'required',
        ]);

        // Save content directly from TinyMCE
        $page->content = $request->content;
        $page->save();

        return redirect()->route('admin.dashboard')->with('success', ucfirst($name) . ' updated.');
    }

    // TinyMCE image upload endpoint
    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:4096', // max 4MB
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        // TinyMCE expects JSON { "location": "image_url" }
        return response()->json([
            'location' => "/storage/$path"
        ]);
    }
}
