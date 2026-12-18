<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Institute;
use App\Models\State;
use App\Models\City;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\FaqCategory;

class InstituteController extends Controller
{

    public $_statusOK = 200;
    public $_statusErr = 500;

    public function index()
    {
        try {
            $allInstitute = Institute::all();
            return view('administrator.institutes.index', compact('allInstitute'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        $states = State::all();
        $faqs = FaqCategory::where('status', '1')->get();
        return view('administrator.institutes.add', compact('states','faqs'));
    }

    public function show($uuid)
    {
        try {
            $institute = Institute::where('uuid', $uuid)->first();
            $institute->faqs = json_decode($institute->faqs);
            $states = State::all();
            $cities = City::where('state_id', $institute->state_id)->orderBy('name', 'asc')->get();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.institutes.show', compact('institute', 'states', 'cities','faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
            ]);
            $data['courses'] = isset($data['courses']) ? json_encode($data['courses']) : null;
            $data['faqs'] = isset($data['faqs']) ? json_encode($data['faqs']) : null;
            if (!Institute::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record');
            }
            return redirect()->back()->with('message', 'Institute created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()], $this->_statusErr);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:institutes,uuid',
            ]);
            $data['courses'] = isset($data['courses']) ? json_encode($data['courses']) : null;
            $data['faqs'] = isset($data['faqs']) ? json_encode($data['faqs']) : null;
            $institute = Institute::where('uuid', $data['uuid'])->first();
            if (!$institute->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()], $this->_statusErr);
        }
    }

    public function getCitiesByStateId(Request $request)
    {
        try {
            $data = $request->all();
            $cities = City::where('state_id', $data['state_id'])->orderBy('name', 'asc')->get();
            return response()->json($cities, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:institutes,uuid',
        ]);
        $institute = Institute::where('uuid', $request->input('uuid'))->first();
        $institute->delete();
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $trashedInstitutes = Institute::onlyTrashed()->get();
            return view('administrator.institutes.trash', compact('trashedInstitutes'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:institutes,uuid',
        ]);
        $institute = Institute::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$institute->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Institute restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedInstitutes = Institute::onlyTrashed()->get();
            foreach ($trashedInstitutes as $institute) {
                $institute->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function generatePinkForm($code)
    {
        try {
            $qr_content = env('APP_URL') . 'student/enquiry-form/' . $code;
            $qrcode = random_strings(6);
            QrCode::merge('/assets/frontend/images/favicon.ico')
                ->size(256)
                ->margin(1)
                ->generate($qr_content, public_path('images/qrcode_' . $qrcode . '.svg'));

            $qrPath = url("public/images/qrcode_") . $qrcode . '.svg';
            return view('administrator.institutes.pink-form', compact('qrPath', 'qr_content'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
