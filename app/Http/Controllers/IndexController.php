<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use App\Models\Contact;
use App\Models\Institute;
use App\Models\City;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{

    use afterLeadSubmit;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function __construct()
    {
        //$this->middleware('auth');
    }

    public function index(Request $request)
    {
        try {
            $request->session()->get("userData");
            $contentMain = (object) ['enable_otp' => 1];
            return view("index", compact("contentMain"));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function submitMobileOtp(Request $request)
    {
        try {
            $data = $request->all();
            $otpvalue = rand(1111, 9999);
            $lastdigit = substr($data['mobile'], -4);

            $curl = curl_init();

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=MYIDCM&to=" . $_POST['mobile'] . "&text=" . $otpvalue . "+is+your+One+Time+Password+%28OTP%29+for+digital+marketing+course+enquiry+at+IDCM+for+the+mobile+number+xxxxxx" . $lastdigit . ".+Thank+you+for+your+enquiry.%0D%0A&dltContentId=1207173168142509871&dltPrincipalEntityId=1201159245568554682";

            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            $data = array(
                "lastdigit" => $lastdigit,
                "otp_value" => $otpvalue,
            );

            if ($response) {
                $data['status'] = "success";
            } else {
                $data['status'] = "failed";
            }

            return response()->json($data, $this->_statusOK);

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    function insertLeadRecord(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'lead_email' => ['required', 'email:rfc,dns'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/']

                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'lead_email' => 'Enter your valid Email.',
                    'mobile' => 'Enter your valid mobile number.',
                    'pincode' => 'Enter valid area pincode.',
                ]
            );
            $nameArray = explode(" ", $postData["full_name"]);
            $postData["first_name"] = current(explode(" ", $postData["full_name"]));
            unset($nameArray["0"]);
            $postData["last_name"] = implode(" ", $nameArray);
            if (isset($postData["institute"]) && $postData["institute"] != "") {
                $city = Institute::select("city_id")->where("name", $postData["institute"])->first();
                $postData["city"] = City::where("id", $city->city_id)->first()->name;
            } else {
                $pincode = DB::table("pincodes")
                    ->join("cities", "pincodes.city_id", "=", "cities.id")
                    ->join("states", "cities.state_id", "=", "states.id")
                    ->select("cities.name as city", "pincodes.name as pincode", "states.name as state", "states.id as state_id")
                    ->where("pincodes.name", $postData["pincode"])
                    ->first();
                if ($pincode && $pincode->state_id == "10") {
                    $postData["city"] = $pincode->state;
                    $postData["institute"] = "IDCM Pitampura";
                } else {
                    $postData["city"] = "Kolkata";
                    $postData["institute"] = "IDCM-Chowringhee-Exide";
                }
            }
            $lead = $this->captureLeadToDB($postData);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function captureLead(Request $request)
    {
        try {
            $postData = $request->all();
            $lead = Lead::find($postData['lead_id']);
            if (!$lead) {
                return redirect()->back()->withErrors('error', 'Invalid Request');
            }
            $updateData['otp_status'] = "1";
            
            if($lead['store_area'] == '1') {
                $agnyx = $this->b2cLeadCaptureLeadToAgnyx($lead);
                $updateData['agnyx_status'] = ($agnyx['code'] == 200) ? '1' : '0';
                $updateData['agnyx_response'] = $agnyx;

                $meritto = $this->b2cLeadCaptureLeadToMeritto($lead);
                $updateData['crm_status'] = ($meritto['status'] == "true") ? '1' : '0';
                $updateData['crm_response'] = $meritto;
            }
            $thankYou = $this->thankyouNotication($lead);
            $updateData['message_status'] = ($thankYou['statusCode'] == "200") ? '1' : '0';

            $brevo = $this->sendEmailBrochureByBrevo($lead);
            $updateData['mail_status'] = (isset($brevo['messageId'])) ? '1' : '0';

            $lead->update($updateData);
            return redirect('/thank-you');

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function saveContact(Request $request)
    {
        try {
            $postData = $request->all();
            $validatedData = $request->validate([
                "name" => "required",
                "email" => "required",
                "mobile" => "required",
                "message" => "required",
            ]);

            Contact::create($postData);
            return redirect()->back()->with('message', 'Request has been submitted successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }

    }

    public function reviews(Request $request)
    {
        $centerId = $request->input('center_id');
        $courseId = $request->input('course_id');
        $limit    = min(50, max(1, (int) $request->input('limit', 27)));
        $offset   = max(0, (int) $request->input('offset', 0));
        $filters  = [
            'filter'  => $request->input('filter'),
            'rating'  => $request->input('rating'),
            'keyword' => $request->input('keyword'),
        ];

        $googleReviews = getGoogleReviews($centerId, $courseId, $limit, $offset, $filters);
        $avatarColors  = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];

        $html = '';
        foreach ($googleReviews->reviews as $i => $rev) {
            $html .= view('components.google-review-card', [
                'rev'          => $rev,
                'index'        => $offset + $i,
                'avatarColors' => $avatarColors,
            ])->render();
        }

        return response()->json([
            'status'      => 'success',
            'html'        => $html,
            'count'       => $googleReviews->reviews->count(),
            'total'       => $googleReviews->total,
            'has_more'    => $googleReviews->has_more,
            'next_offset' => $offset + $googleReviews->reviews->count(),
            'reviews'     => $googleReviews->reviews,
        ]);
    }

}
