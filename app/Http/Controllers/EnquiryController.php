<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use App\Models\State;
use App\Models\City;

class EnquiryController extends Controller
{
    use afterLeadSubmit;
    public function show($code = null)
    {
        return view('student.enquiry-form', compact('code'));
    }

    public function store(Request $request)
    {
       // $requestData = $request->all();
         
        $validated = $request->validate([
            'center_id' => 'required|max:255',
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string',
            'pincode' => 'required|string|max:10',
            'occupation' => 'required|string|max:255',
            'organisation' => 'nullable|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_contact' => 'required|string|max:20',
            'guardian_occupation' => 'required|string|max:255',
            'guardian_organisation' => 'nullable|string|max:255',
            'annual_income' => 'required|string|max:255',
            'academic' => 'nullable|array',
            'computer_skills' => 'nullable|array',
            'has_experience' => 'required|string|max:255',
            'total_exp_years' => 'nullable|string|max:50',
            'total_exp_months' => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'why_digital_marketing' => 'required|string|max:255',
            'interested_for_job' => 'required|string|max:255',
            'lead_source' => 'required|string|max:255',
            'preferred_joining_date' => 'required|date',
            'slot_day_type' => 'required|string|max:255',
            'declaration' => 'nullable',
        ]);

        $validated['declaration'] = $request->has('declaration');
        $validated['center_id'] = $request->input('center_id');

        if (!empty($validated['dob'])) {
            $validated['dob'] = \Carbon\Carbon::parse($validated['dob'])->format('d/m/Y');
        }

        if (!empty($validated['academic']) && is_array($validated['academic'])) {
            $academicFormatted = [];
            $labels = [
                'qualification' => 'Qualification',
                'school_college' => 'School/College',
                'board_university' => 'Board/University',
                'passing_year' => 'Passing Year',
                'percentage' => 'Percentage',
            ];
            $count = 1;
            foreach ($validated['academic'] as $row) {
                if (is_array($row)) {
                    $rowParts = [];
                    foreach ($row as $key => $val) {
                        if (!is_null($val) && trim((string)$val) !== '') {
                            $label = $labels[$key] ?? ucwords(str_replace('_', ' ', $key));
                            $rowParts[] = "{$label}: {$val}";
                        }
                    }
                    if (!empty($rowParts) && isset($row['school_college']) && trim((string)$row['school_college']) !== '') {
                        $academicFormatted[] = "{$count}. " . implode(', ', $rowParts);
                        $count++;
                    }
                }
            }
            $validated['academic'] = implode(" | ", $academicFormatted);
            $validated['computer_skills'] = implode(" , ", $validated['computer_skills']);
        }
        if (!$enquiry = Enquiry::create($validated)) {
            return redirect()->back()->with('error', 'Failed to create record');
        }

        $merrito = $this->enquiryLeadCaptureToMeritto($enquiry);
        $agnyx = $this->enquiryLeadCaptureToAgnyx($enquiry);
        //dd($merrito,$agnyx);
        if($merrito['status'] == false){
            return redirect()->back()->withErrors(['error' => "Email Is Already Exists"]);
        }
        return redirect()->back()->with('success', 'Thank you! Your enquiry has been submitted successfully. Our counselor will contact you shortly.');
    }

    public function getCitiesByState(Request $request){
        try {
            $data = $request->all();
            $state = State::where('name',$request->input('state'))->first();
            if($state){
                $cities = City::where('state_id', $state->id)->orderBy('name', 'asc')->get();
                return response()->json($cities, 200);
            }
            return response()->json([
                'status' => false,
                'message' => 'State not found'
            ], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 200);
        }
    }
}

