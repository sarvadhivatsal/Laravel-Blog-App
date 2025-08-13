<?php

namespace App\Http\Controllers;
use App\Models\Register;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class BlogController extends Controller
{
    public function admindashboard()
    {
        $user=Register::all();
        $blogs = Blog::with('user')->latest()->get();
        return view('/admindashboard',compact('user','blogs'));
    }

    public function userdashboard()
    {
        $blogs = Blog::where('register_id', Auth::id())->latest()->get();
        return view('userdashboard', compact('blogs'));
    }

    public function create()
    {
        return view('blogcreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
         $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }
         Blog::create([
            'register_id' => Auth::id(),
            'title'       => $request->title,
            'content'     => $request->content,
            'image'       => $imagePath,
        ]);
        return redirect()->route(Auth::user()->role === 'admin' ? 'admindashboard' : 'userdashboard')
                         ->with('success', 'Blog created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $blog->register_id !== Auth::id()) {
            abort(403);
        }

        return view('edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $blog->register_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $blog->image = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $blog->image,
        ]);

        return redirect()->route(Auth::user()->role === 'admin' ? 'admindashboard' : 'userdashboard')
                         ->with('success', 'Blog updated successfully!');
    }

   public function show($id)
{
    $blog = Blog::with('comments')->findOrFail($id);
    return view('show', compact('blog'));
}



    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $blog->register_id !== Auth::id()) {
            abort(403);
        }

        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route(Auth::user()->role === 'admin' ? 'admindashboard' : 'userdashboard')
                         ->with('success', 'Blog deleted successfully!');
    }

}
