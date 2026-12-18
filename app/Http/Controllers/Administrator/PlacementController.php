<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Placement;
use App\Models\Course;
use App\Models\Recruiter;
use App\Models\Institute;
use Illuminate\Support\Facades\Storage;

class PlacementController extends Controller
{
    //
    public function index()
    {
        try {
            $placements = Placement::all();
            return view('administrator.placements.index', compact('placements'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $recruiters = Recruiter::all();
            $institutes = Institute::all();
            return view('administrator.placements.add', compact('institutes', 'courses', 'recruiters'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $placement = Placement::where('uuid', $uuid)->first();
            $courses = Course::all();
            $recruiters = Recruiter::all();
            $centers = Institute::all();
            return view('administrator.placements.show', compact('placement', 'courses', 'centers', 'recruiters'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'course_id' => 'required',
                'placed_at' => 'required',
            ]);
            if (!Placement::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Record not created!']);
            }
            return redirect()->back()->with('message', 'Placement created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'course_id' => 'required',
                'placed_at' => 'required',
                'uuid' => 'required|exists:placements,uuid',
            ]);
            $placement = Placement::where('uuid', $data['uuid'])->first();
            if (!$placement->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Record not created!']);
            }
            return redirect()->back()->with('message', 'Placement updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:placements,uuid',
            ]);
            $placement = Placement::where('uuid', $request->input('uuid'))->first();
            if (!$placement->delete()) {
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
            $placements = Placement::onlyTrashed()->get();
            return view('administrator.placements.trash', compact('placements'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:placements,uuid',
            ]);
            $placement = Placement::where('uuid', $request->input('uuid'))->first();
            if (!$placement->restore()) {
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
            $placements = Placement::onlyTrashed()->get();
            foreach ($placements as $placement) {
                $placement->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


}
