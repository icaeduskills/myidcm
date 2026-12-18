<?php

namespace App\Trait;
use App\Models\Lead;
use App\Models\Institute;

trait afterLeadSubmit
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function b2cLeadCaptureLeadToExtraage($postData)
    {
        $apiData = array(
            'AuthToken' => 'IDCM-03-02-2020',
            'Source' => 'idcm',
            'FirstName' => $postData['first_name'],
            'LastName' => $postData['last_name'],
            'Email' => $postData['email'],
            'MobileNumber' => $postData['mobile'],
            'State' => (isset($postData['state'])) ? $postData['state'] : '',
            'Center' => (isset($postData['city'])) ? $postData['city'] : '',
            'Location' => (isset($postData['institute'])) ? $postData['institute'] : '',
            'Pincode' => $postData['pincode'],
            'LeadType' => $postData['lead_type'],
            'LeadSource' => $postData['utm_source'],
            'LeadName' => $postData['utm_campaign'],
            'EducationalQualification' => $postData['source_url'],
            'Textb1' => $postData['utm_term'],
            'Field3' => $postData['utm_device'],
            'Textb2' => $postData['utm_adgroup'],
            'Textb3' => $postData['utm_content'],
            'Textb10' => $postData['utm_creative'],
        );

        $url = "https://prodapi.extraaedge.com/api/WebHook/addLead";
        $curl = curl_init();

        $data = json_encode($apiData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Content-Type: application/json",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($curl);
        curl_close($curl);
        $resp = json_decode($resp, true);
        return $resp;
    }

    public function b2cLeadCaptureLeadToMeritto($postData)
    {
        $apiData = [
            "name" => $postData['first_name'] . ' ' . $postData['last_name'],
            "email" => $postData['lead_email'],
            "country_dial_code" => "+91",
            "mobile" => $postData['mobile'],
            "source" => $postData['lead_type'],
            "medium" => $postData['utm_source'],
            "campaign" => $postData['utm_campaign'],
            "cf_campaign_name" => $postData['utm_campaign'],
            "cf_zone" => Institute::where('name', $postData['institute'])->first()->zone,
            "cf_city" => $postData['city'],
            "cf_center" => $postData['institute'],
            "cf_pincode" => $postData['pincode'],
            "cf_page_url" => $postData["source_url"],
            "cf_keyword" => $postData["utm_term"],
            'cf_device' => ($postData['utm_device']) ? $postData['utm_device'] : 'Not Known',
            'cf_adgroup_id' => $postData['utm_adgroup'],
            'cf_ad_id' => $postData['utm_content'],
            'cf_creative' => $postData['utm_creative'],
            'cf_placement' => $postData['placement'],
            'cf_devicemodel' => $postData['devicemodel'],
            "gclid" => isset($postData["gclid"]) ? $postData["gclid"] : "",
            "fbclid" => isset($postData["fbclid"]) ? $postData["fbclid"] : "",
            "lead_stage" => "1 - Fresh"
        ];
        $url = "https://api.nopaperforms.io/lead/v1/create";
        $curl = curl_init();

        $data = json_encode($apiData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Content-Type: application/json",
            "secret-key: 9e7b6f2ae42648cb807dcd90b1915395",
            "access-key: 299e72aadf904ba99fc204c2d741de14",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($curl);
        curl_close($curl);
        $resp = json_decode($resp, true);
        return $resp;
    }

    public function b2cLeadCaptureLeadToAgnyx($postData)
    {
        $apiData = [
            "name" => $postData['first_name'] . ' ' . $postData['last_name'],
            "email" => $postData['lead_email'],
            "country_dial_code" => "+91",
            "mobile" => $postData['mobile'],
            "source" => $postData['utm_source'],
            "lcm" => $postData['lead_type'],
            "campaign" => $postData['utm_campaign'],
            "zone" => Institute::where('name', $postData['institute'])->first()->zone,
            "city" => $postData['city'],
            "center" => $postData['institute'],
            "pincode" => $postData['pincode'],
            "page_url" => $postData["source_url"],
            "keyword" => $postData["utm_term"],
            'device' => ($postData['utm_device']) ? $postData['utm_device'] : '',
            'adgroup_id' => $postData['utm_adgroup'],
            'ad_id' => $postData['utm_content'],
            'creative' => $postData['utm_creative'],
            "gclid" => isset($postData["gclid"]) ? $postData["gclid"] : "",
            "fbclid" => isset($postData["fbclid"]) ? $postData["fbclid"] : "",
            //'placement' => $postData['placement'],
            //'devicemodel' => $postData['devicemodel'],
        ];
        $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/create";
        $curl = curl_init();

        $data = json_encode($apiData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Content-Type: application/json",
            "access-key: ak_970b42b4a28a8f02f777477f",
            "secret-key: sk_fOoZoWJ__2JDNbEiwa_vR4u4yxBXQNHHxMsutPAw",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($curl);
        curl_close($curl);
        $resp = json_decode($resp, true);
        return $resp;
    }

    public function captureLeadToDB($leadData)
    {
        try {
            $lead = Lead::create($leadData);
            return $lead;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
            return response()->json($e, $this->_statusOK);
        }
    }

    public function thankyouNotication($postData)
    {
        try {

            $name = $postData['first_name'];

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=MYIDCM&to=" . $postData['mobile'] . "&text=Hi+" . $name . "%2C+Thank+you+for+your+interest+in+our+digital+marketing+programs.+We+have+received+your+details+and+will+be+in+touch+soon.+Thanks%2C+IDCM&dltContentId=1207173168686082071&dltPrincipalEntityId=1201159245568554682";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            curl_close($curl);

            $resp = json_decode($resp, true);
            return $resp;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }


    public function sendEmailBrochureByBrevo($postData)
    {
        try {

            $apiData = [
                "sender" => [
                    "name" => "IDCM- Institute of Digital & Content Marketing",
                    "email" => "info@myidcm.com",
                ],
                "replyTo" => [
                    "name" => "IDCM- Institute of Digital & Content Marketing",
                    "email" => "no-reply@myidcm.com",
                ],
                "params" => [
                    "FIRSTNAME" => $postData["first_name"],
                ],
                "to" => [["email" => $postData["lead_email"], "name" => $postData["first_name"]]],
                "cc" => [["email" => "proloy@icagroup.in", "name" => "Proloy Ghosh"]],
                "templateId" => 168,
            ];

            $url = "https://api.brevo.com/v3/smtp/email";
            $curl = curl_init();
            $data = json_encode($apiData);
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $headers = [
                "Content-Type: application/json",
                'accept: application/json',
                'api-key: ' . get_theme_setting('brevo-api-key')
            ];
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            $resp = curl_exec($curl);
            curl_close($curl);

            $resp = json_decode($resp, true);
            return $resp;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function enquiryLeadCaptureToMeritto($enquiry){
        $institute = Institute::where('code', $enquiry->center_id)->first();
        if(!$institute) {
            return redirect()->back()->with('error', 'Unable to find institute code. Please Rescan the QR for Open Fresh Enquiry Form.');
        }
        $apiData = [
            "name" => $enquiry->name,
            "cf_date_of_birth" => date("d/m/Y", strtotime($enquiry->dob)),
            "mobile" => $enquiry->mobile,
            "email" => $enquiry->email,
            "cf_pink_form_state"=> $enquiry->state,
            "cf_pink_form_city"=> $enquiry->city,
            "cf_student_address" => $enquiry->address,
            "cf_pincode" => $enquiry->pincode,
            "cf_pink_form_occupation"=> $enquiry->occupation,
            "cf_pink_form_organisation"=> $enquiry->organisation,
            "cf_guardian_name"=> $enquiry->guardian_name,
            "cf_guardian_mobile"=> $enquiry->guardian_contact,
            "cf_pink_form_guardian_occupation"=> $enquiry->guardian_occupation,
            "cf_pink_form_guardian_organisation"=> $enquiry->guardian_organisation,
            "cf_pink_form_annual_income"=> $enquiry->annual_income,
            "cf_pink_form_academic"=> $enquiry->academic,
            "cf_pink_form_computer_skills"=>$enquiry->computer_skills,
            "cf_pink_form_experience"=> $enquiry->has_experience,
            "cf_pink_form_total_yrs_of_experience"=> $enquiry->total_exp_years.'Years '.$enquiry->total_exp_months.'Months',
            "cf_pink_form_company_name"=> $enquiry->company_name,
            "cf_pink_form_designation"=> $enquiry->designation,
            "cf_pink_form_why_digital_marketing"=> $enquiry->why_digital_marketing,
            "cf_pink_form_interested_for_job"=> $enquiry->interested_for_job,
            "cf_pink_form_source"=> $enquiry->lead_source,
            "cf_pink_form_preferred_joining_date"=> date("d/m/Y", strtotime($enquiry->preferred_joining_date)),
            "cf_pink_form_slot_day_type"=> $enquiry->slot_day_type,
            "source" => 'LAM & Activity',
            "medium" => 'Enquiry Form',
            "campaign" => 'E - Pink Form',
            "cf_campaign_name" => 'E - Pink Form',
            "cf_zone" => $institute->zone,
            "cf_city" => getCityById($institute->city_id)->name,
            "cf_center" => $institute->name,
            "lead_stage" => "5 - Walkin",
            "search_criteria"=> "mobile",
            "email_verification_status"=> true,
        ];
        $url = "https://api.nopaperforms.io/lead/v1/createOrUpdate";
        $headers = [
            "Content-Type: application/json",
            "secret-key: 9e7b6f2ae42648cb807dcd90b1915395",
            "access-key: 299e72aadf904ba99fc204c2d741de14",
        ];

        return $merrito = curl_post_function($url, $apiData, $headers);
    }

    public function enquiryLeadCaptureToAgnyx($enquiry){
        try{
            $institute = Institute::where('code', $enquiry->center_id)->first();
            $apiData = [
                "center_email" => $institute->email,
                'name'                  => $enquiry->first_name . ' ' . $enquiry->last_name,
                'dob'                   => $enquiry->date_of_birth,
                'mobile'                => $enquiry->mobile,
                'email'                 => $enquiry->email,
                'address'               => $enquiry->student_address,
                'pincode'               => $enquiry->pincode,
                'occupation'            => $enquiry->occupation,
                'organisation'          => $enquiry->organisation,
                'guardian_name'         => $enquiry->guardian_name,
                'guardian_contact'      => $enquiry->guardian_mobile,
                'guardian_occupation'   => $enquiry->guardian_occupation,
                'guardian_organisation' => $enquiry->guardian_organisation,
                'annual_income'         => $enquiry->annual_income,
                'academic'              => $enquiry->academic,
                'computer_skills'       => $enquiry->computer_skills,
                'has_experience'        => $enquiry->experience,
                'total_exp_years'       => $enquiry->total_yrs_of_experience,
                'company_name'          => $enquiry->company_name,
                'designation'           => $enquiry->designation,
                'why_digital_marketing' => $enquiry->why_digital_marketing,
                'interested_for_job'    => $enquiry->interested_for_job,
                'lead_source'           => $enquiry->lead_source,
                'preferred_joining_date'=> $enquiry->preferred_joining_date,
                'slot_day_type'         => $enquiry->slot_day_type,
            ];
            $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/pinkForm";
            $headers = array(
                "Content-Type: application/json",
                "access-key: ak_970b42b4a28a8f02f777477f",
                "secret-key: sk_fOoZoWJ__2JDNbEiwa_vR4u4yxBXQNHHxMsutPAw",
            );
            return $merrito = curl_post_function($url, $apiData, $headers);
        }catch(\Exception $e){
            return [
                'status' => false,
                'message' => 'Failed to capture lead to meritto',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ];
        }
    }   
}