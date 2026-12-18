<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Enquiry;
class ApiController extends Controller
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function primaryMenu() {
        $primaryMenu = App::make('primaryMenu');
        return response()->json($primaryMenu, $this->_statusOK);
    }

    public function footerMenu() {
        $footerMenu = App::make('footerMenu');
        return response()->json($footerMenu, $this->_statusOK);
    }

    public function courses() {
        $courses = App::make('courses');
        return response()->json($courses, $this->_statusOK);
    }

    public function institutes() {
        $institutes = App::make('institutes');
        return response()->json($institutes, $this->_statusOK);
    }

    public function setting($key) {
        $setting = get_theme_setting($key);
        return response()->json($setting, $this->_statusOK);
    }

    public function merittoleads(Request $request) {
        $url = "https://api.nopaperforms.io/lead/v1/list";
        $headers = [
            "Content-Type: application/json",
            "secret-key: 9e7b6f2ae42648cb807dcd90b1915395",
            "access-key: 299e72aadf904ba99fc204c2d741de14",
        ];
        $apiData = [
            'page_size' => $request->input('per_page') ?? 1,
            'fields' => [
                'email',
                'mobile',
                'lead_stage',
                'owner',
                'user_registration_date',
                'name',
                'state',
                'city',
                'source',
                'medium',
                'campaign',
                'cf_keyword',
                'cf_course',
                'cf_device',
                'cf_ad_id',
                'cf_adgroup_id',
                'cf_campaign_name',
                
            ],
            'filter' => [
                'date_range' => [
                    'to_date' => strtotime($request->input('to_date')),
                    'from_date' => strtotime($request->input('from_date')),
                ],
            ],
        ];
        $merrito = curl_post_function($url, $apiData, $headers);
        return response()->json($merrito, $this->_statusOK);
    }
    
    public function getWalkinLeads(Request $request)
    {
        try {
            $postData = $request->all();
            $walkinLeads = Enquiry::getWalkinLeads($postData);
            return response()->json($walkinLeads, $this->_statusOK);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], $this->_statusErr ?? 500);
        }
    }
}

