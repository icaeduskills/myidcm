<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adpage;
use App\Models\Institute;
use App\Models\Course;
use App\Trait\CreatesTemplateBladeFile;

class AdPageController extends Controller
{
    use CreatesTemplateBladeFile;

    public function index()
    {
        try {
            $adPages = Adpage::all();

            return view('administrator.adPages.index', compact('adPages'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $institutes = Institute::all();
            return view('administrator.adPages.add', compact('institutes', 'courses'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show($uuid)
    {
        try {
            $courses = Course::all();
            $institutes = Institute::all();
            $adPage = Adpage::where('uuid', $uuid)->first();
            return view('administrator.adPages.show', compact('adPage', 'institutes', 'courses'));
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

            if (isset($data['course_id']) && $data['course_id'] != '') {
                $data['course_id'] = json_encode($data['course_id']);
            }
            if (isset($data['faqs']) && $data['faqs'] != '') {
                $data['faqs'] = json_encode($data['faqs']);
            }
            if (!Adpage::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record');
            }
            if (!$this->createTemplateBladeFile($data['template'] ?? null, 'views/adPage')) {
                return redirect()->back()->with('message', 'Record created, but failed to create template file!');
            }

            return redirect()->back()->with('message', 'New record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:adpages,uuid',
            ]);

            if (isset($data['course_id']) && $data['course_id'] != '') {
                $data['course_id'] = json_encode($data['course_id']);
            }
            if (isset($data['faqs']) && $data['faqs'] != '') {
                $data['faqs'] = json_encode($data['faqs']);
            }
            $adPage = Adpage::where('uuid', $data['uuid'])->first();
            if ($adPage) {
                $adPage->update($data);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $adPage = Adpage::where('uuid', $request->input('uuid'))->first();
        $adPage->delete();
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $adPages = Adpage::onlyTrashed()->get();
            return view('administrator.adPages.trash', compact('adPages'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $adPage = Adpage::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$adPage->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Ad Page restored successfully!');
    }
}
