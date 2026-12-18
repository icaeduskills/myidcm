<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;

class BlogController extends Controller
{
    public function index()
    {
        try {
            $blogs = Blog::all();
            return view('administrator.blogs.index', compact('blogs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            return view('administrator.blogs.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $blog = Blog::where('uuid', $uuid)->firstOrFail();
            return view('administrator.blogs.show', compact('blog'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
            ]);
            $blog = Blog::create($data);
            if (!$blog) {
                return redirect()->back()->withErrors(['error' => 'Record not created!']);
            }
            return redirect()->route('admin-blogs')->with('message', 'Blog created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'uuid' => 'required|exists:blogs,uuid',
            ]);
            $blog = Blog::where('uuid', $data['uuid'])->firstOrFail();
            if (!$blog->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Record not updated!']);
            }
            return redirect()->back()->with('message', 'Blog updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:blogs,uuid',
            ]);
            $blog = Blog::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$blog->delete()) {
                return redirect()->back()->withErrors(['error' => 'Record not deleted!']);
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $blogs = Blog::onlyTrashed()->get();
            return view('administrator.blogs.trash', compact('blogs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:blogs,uuid',
            ]);
            $blog = Blog::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$blog->restore()) {
                return redirect()->back()->withErrors(['error' => 'Record not restored!']);
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $blogs = Blog::onlyTrashed()->get();
            foreach ($blogs as $blog) {
                $blog->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function sync() {
        try {
            Blog::truncate();
            $blogs = getBlogs(null, 100);

            if (!empty($blogs) && is_array($blogs)) {
                foreach ($blogs as $key => $value) {
                    $wpCategoryIds = is_array($value->categories ?? null) ? $value->categories : [];
                    $categoryIds = Category::whereIn('id', $wpCategoryIds)->pluck('id')->toArray();

                    if (empty($categoryIds) && !empty($wpCategoryIds)) {
                        $categoryIds = $wpCategoryIds;
                    }

                    $blog = [
                        'title'          => $value->title->rendered ?? '',
                        'excerpt'        => $value->excerpt->rendered ?? '',
                        'featured_image' => $value->source_url ?? '',
                        'date'           => $value->date ?? null,
                        'link'           => $value->link ?? '',
                        'author'         => (string) ($value->author ?? ''),
                        'categories'     => json_encode($categoryIds),
                    ];
                    if (!Blog::create($blog)) {
                        return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
                    }
                }
            }
            return redirect()->back()->with('message', 'Blog updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch(\Exception $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function syncCategories(){
        try {
            Category::truncate();
            $categories = getBlogCategories(null, 100);
            if (!empty($categories) && is_array($categories)) { 
                foreach ($categories as $key => $value) {
                    $category = [
                        'id'          => $value->id,
                        'name'        => $value->name,
                        'title'       => $value->name,
                        'slug'        => $value->slug,
                        'description' => $value->description ?? '',
                        'parent_id'   => $value->parent ?? 0,
                    ];
                    if (!Category::create($category)) {
                        return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
                    }
                }
            }
            return redirect()->back()->with('message', 'Blog Category updated successfully!');

        } catch(\Illuminate\Database\QueryException $e){
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
