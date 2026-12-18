<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Traits\CreatesTemplateBladeFile;

class PageController extends Controller
{
    //
    use CreatesTemplateBladeFile;
    public function index()
    {

        try {
            $pages = Page::all();
            return view('administrator.pages.index', compact('pages'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.pages.add');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function show($uuid)
    {
        try {
            $page = Page::where('uuid', $uuid)->first();
            return view('administrator.pages.show', compact('page'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
            ]);

            if (!Page::create($data)) {
                return redirect()->back()->with('message', 'Failed to create new record');
            }
            
            if (!$this->createTemplateBladeFile($data['template'] ?? null, 'views/page')) {
                return redirect()->back()->with('message', 'Record created, but failed to create template file!');
            }

            return redirect()->back()->with('message', 'Page created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:pages,uuid',
            ]);

            $page = Page::where('uuid', $data['uuid'])->first();
            if (!$page->update($data)) {
                return redirect()->back()->withErrors('error', 'Failed to update record');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:pages,uuid',
            ]);
            $page = Page::where('uuid', $request->input('uuid'))->first();
            if (!$page->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Page deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $pages = Page::onlyTrashed()->get();
            return view('administrator.pages.trash', compact('pages'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:pages,uuid',
        ]);
        $page = Page::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($page) {
            $page->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedPages = Page::onlyTrashed()->get();
            foreach ($trashedPages as $page) {
                $page->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }
}
