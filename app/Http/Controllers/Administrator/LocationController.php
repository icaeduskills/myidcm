<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Course;
use App\Models\Institute;
use Illuminate\Support\Facades\DB;
use App\Models\FaqCategory;


class LocationController extends Controller
{
    public function index()
    {
        try {
            $locations = Location::all();
            return view('administrator.locations.index', compact('locations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $cities = DB::table('cities')->orderBy('name', 'asc')->get();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.locations.add', compact('courses', 'cities', 'faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($uuid)
    {
        try {
            $courses = Course::all();
            $cities = DB::table('cities')->orderBy('name', 'asc')->get();
            $location = Location::where('uuid', $uuid)->first();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.locations.show', compact('location', 'courses', 'cities', 'faqs'));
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
                'slug' => 'required',
            ]);
            if (!Location::create($data)) {
                return redirect()->back()->with('message', 'Failed to create record!');
            }

            return redirect()->back()->with('message', 'Record created successfully!');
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
                'uuid' => 'required|exists:locations,uuid',
            ]);
            $location = Location::where('uuid', $data['uuid'])->first();
            if (!$location->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record');
            }
            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Location')->where('model_id', $location->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Location', 'model_id' => $location->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:locations,uuid',
            ]);

            $location = Location::where('uuid', $request->uuid)->first();
            if (!$location->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $locations = Location::onlyTrashed()->get();
            return view('administrator.locations.trash', compact('locations'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:locations,uuid',
        ]);
        $location = Location::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$location->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Location restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedLocations = Location::onlyTrashed()->get();
            foreach ($trashedLocations as $location) {
                $location->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
