<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index()
    {

        return view('Admin.index', [
            'blogs' => Blog::with(['category', 'author'])->latest()->paginate(10),
            'categoryCount' => Category::count(),
        ]);
    }

    public function create()
    {
        return view('Admin.create', [
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'intro' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('blogs', 'slug')],
            'img' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'body' => 'required|string',
            'category_id' => ['required', Rule::exists('categories', 'id')],
        ])->validate();

        $data = [
            'title' => $validation['title'],
            'intro' => $validation['intro'],
            'slug' => $validation['slug'],
            'body' => $validation['body'],
            'category_id' => $validation['category_id'],
        ];

        $data['img'] = $request->file('img')->store('images', 'public');
        $data['user_id'] = Auth::user()->id;

        Blog::create($data);

        return redirect()->route('admin.index')->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog)
    {

        return view('Admin.edit', [
            'blog' => $blog,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Blog $blog)
    {
        $validation = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'intro' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('blogs', 'slug')->ignore($blog)],
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'body' => 'required|string',
            'category_id' => ['required', Rule::exists('categories', 'id')],
        ])->validate();

        $data = [
            'title' => $validation['title'],
            'intro' => $validation['intro'],
            'slug' => $validation['slug'],
            'body' => $validation['body'],
            'category_id' => $validation['category_id'],
        ];

        $previousImage = $blog->img;
        if ($request->hasFile('img')) {
            $data['img'] = $request->file('img')->store('images', 'public');
        }

        $data['user_id'] = Auth::user()->id;

        $blog->update($data);
        if (isset($data['img']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('admin.index')->with('success', 'Blog deleted successfully.');
    }
}
