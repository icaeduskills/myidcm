<?php

use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Facades\Agent;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use App\Models\Setting;
use App\Models\Course;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\State;
use App\Models\City;
use App\Models\StudentMeta;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Review;
use App\Models\Placement;
use App\Models\Institute;
use App\Models\Post;


if (!function_exists('check_device')) {
    function check_device($param = null)
    {
        $device = "";
        switch ($param) {
            case 'desktop':
                $device = Agent::isDesktop();
                break;
            case 'tablet':
                $device = Agent::isTablet();
            case 'mobile':
                $device = Agent::isPhone();
                break;
            case 'os':
                $device = Agent::device();
                break;
        }

        return $device;
    }
}

if (!function_exists('getSizedImage')) {
    function getSizedImage($id, $size = null)
    {
        $size = ($size) ? $size . '_' : "";
        $media = DB::table('media')->where('id', $id)->first();
        if ($media) {
            $filename = env('APP_URL') . $media->path . '/' . $size . $media->filename;
            return $filename;
            //return $filename = env('APP_URL').$media->path.'/'.$size.$media->filename;
        } else {
            return false;
        }
    }
}

if (!function_exists('getAttachmentUrl')) {
    function getAttachmentUrl($id)
    {
        $media = DB::table('media')->where('id', $id)->first();
        if ($media) {
            return $filename = env('APP_URL') . $media->path . '/' . $media->filename;
        } else {
            return false;
        }
    }
}

if (!function_exists('thousandsCurrencyFormat')) {
    function thousandsCurrencyFormat($num)
    {
        if ($num > 1000) {
            $x = round($num);
            $x_number_format = number_format($x);
            $x_array = explode(',', $x_number_format);
            $x_parts = array('k', 'm', 'b', 't');
            $x_count_parts = count($x_array) - 1;
            $x_display = $x;
            $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
            $x_display .= $x_parts[$x_count_parts - 1];
            return $x_display;
        }
        return $num;
    }
}

if (!function_exists('get_theme_setting')) {
    function get_theme_setting($value)
    {
        $media = Setting::where('key', $value)->first();
        return (isset($media->value)) ? $media->value : "null";
    }
}

if (!function_exists('get_courses')) {
    function get_courses()
    {
        $value = Course::where('status', '1')->get();
        return (isset($value)) ? $value : "null";
    }
}

if (!function_exists('getCourseById')) {
    function getCourseById($id)
    {
        $value = Course::where('id', $id)->first();
        return (isset($value)) ? $value : "null";
    }
}

if (!function_exists('getSubjects')) {
    function getSubjects()
    {
        $value = Subject::where('status', '1')->get();
        return (isset($value)) ? $value : "null";
    }
}

if (!function_exists('getSubjectsByCourseId')) {
    function getSubjectsByCourseId($subjects)
    {
        $value = Subject::whereIn('id', json_decode($subjects))->where('status', '1')->get();
        return (isset($value)) ? $value : "null";
    }
}

if (!function_exists('getTopicsBySubjectId')) {
    function getSubjectsBySubjectId($subject_id)
    {
        $value = Topic::where('subject_id', $subject_id)->where('status', '1')->get();
        return (isset($value)) ? $value : "null";
    }
}

if (!function_exists('getAllFaqs')) {
    function getAllFaqs()
    {
        $faq = Faq::where('status', "1")->get();
        return $faq;
    }
}

if (!function_exists('getFaqsById')) {
    function getFaqsById($faqs)
    {
        $faq = Faq::whereIn('id', json_decode($faqs))->where('status', "1")->get();
        return $faq;
    }
}

if (!function_exists('getFaqs')) {
    function getFaqs($category_ids = null, $limit = 10)
    {
        if ($category_ids == null) {
            return false;
        }

        $faqs = [];
        foreach (json_decode($category_ids) as $key => $value) {
            $categoryName = FaqCategory::select('name', 'id')->where('id', $value)->first();
            if ($categoryName) {
                $faqs[$key]['name'] = $categoryName->name;
                $faqs[$key]['value'] = Faq::where('category_id', 'like', '%"' . $value . '"%')->where('status', "1")->get();
            }
        }
        return $faqs;
    }
}

if (!function_exists('getTestimonials')) {
    function getTestimonials()
    {
        $testimonials = DB::table('testimonials')->where('status', "1")->get();
        return $testimonials;
    }
}


if (!function_exists('getGoogleReviews')) {
    function getGoogleReviews($instituteId = null, $courseId = null, $limit = 27, $offset = 0, $filters = [])
    {
        if (empty($instituteId) && request()->filled('institute_id')) {
            $instituteId = request('institute_id');
        }

        $review = Review::with('institute')->where('status', 1)->whereHas('institute', function ($query) {
            $query->whereNot('status', '-1');
        });

        if (!empty($instituteId)) {
            if ($instituteId instanceof \App\Models\Institute) {
                $resolvedCenterId = $instituteId->id;
            } elseif (is_numeric($instituteId)) {
                $resolvedCenterId = (int) $instituteId;
            } else {
                $institute = Institute::where('uuid', $instituteId)->first();
                $resolvedCenterId = $institute ? $institute->id : null;
            }

            if ($resolvedCenterId) {
                $review->where('institute_id', $resolvedCenterId);
            } else {
                $review->whereRaw('1 = 0');
            }
        }

        if (!empty($courseId)) {
            $review->where('course_id', $courseId);
        }

        $filterType = $filters['filter'] ?? null;
        $ratingVal  = $filters['rating'] ?? null;
        $keyword    = $filters['keyword'] ?? null;

        if ($filterType === '5star') {
            $review->whereRaw('ROUND(rating) = 5');
        } elseif (!empty($ratingVal)) {
            $review->whereRaw('ROUND(rating) = ?', [(int) $ratingVal]);
        }

        if ($filterType === 'photos') {
            $review->withPhotos();
        }

        if (!empty($keyword)) {
            $kw = trim($keyword);
            $review->where(function ($q) use ($kw) {
                $q->where('author_name', 'like', "%{$kw}%")
                  ->orWhere('review_text', 'like', "%{$kw}%")
                  ->orWhere('comment', 'like', "%{$kw}%")
                  ->orWhere('course_tag', 'like', "%{$kw}%");
            });
        }

        $total = (clone $review)->count();
        $starCountsinPercents = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        if ($total > 0) {
            $starCounts = (clone $review)
                ->selectRaw('ROUND(rating) as star, COUNT(*) as cnt')
                ->groupByRaw('ROUND(rating)')
                ->get();

            foreach ($starCounts as $row) {
                $star = (int) $row->star;
                if (isset($starCountsinPercents[$star])) {
                    $starCountsinPercents[$star] = round(($row->cnt / $total) * 100);
                }
            }
        }
        $avgRating = $total > 0
            ? number_format((float) (clone $review)->avg('rating'), 1, '.', '')
            : '0.0';

        $reviews = (clone $review)
            ->latest('review_time')
            ->latest('id')
            ->skip(max(0, (int) $offset))
            ->take(max(1, (int) $limit))
            ->get();

        $reviewParams = [
            'total'                => $total,
            'reviews'              => $reviews,
            'rating'               => $avgRating,
            'starCountsinPercents' => $starCountsinPercents,
            'has_more'             => ((int) $offset + $reviews->count()) < $total,
        ];
        return $object = (object) $reviewParams;
    }
}

if (!function_exists('getCenterPosts')) {
    function getCenterPosts($centerId = null, $limit = 10)
    {
        try {
            $query = Post::where('status', 1);

            if (!empty($centerId)) {
                $institute = Institute::find($centerId);
                $placeId = $institute ? $institute->place_id : null;

                $query->where(function ($q) use ($centerId, $placeId) {
                    $q->where('institute_id', $centerId);
                    if (!empty($placeId)) {
                        $q->orWhere('place_id', $placeId);
                    }
                });
            }

            $posts = $query->orderByDesc('create_time')->orderByDesc('id')->take($limit)->get();
            if ($posts->isNotEmpty()) {
                return $posts;
            }
        } catch (\Exception $e) {
            // DB not available or exception
        }

        return collect();
    }
}

if (!function_exists('formatGmbEventSchedule')) {
    function formatGmbEventSchedule($schedule)
    {
        if (empty($schedule) || !is_array($schedule)) {
            return '';
        }

        $formatDatePart = function ($dateArr, $timeArr = null) {
            if (empty($dateArr) || !is_array($dateArr) || empty($dateArr['year']) || empty($dateArr['month']) || empty($dateArr['day'])) {
                return '';
            }

            try {
                $dt = \Carbon\Carbon::create(
                    (int)$dateArr['year'],
                    (int)$dateArr['month'],
                    (int)$dateArr['day'],
                    (int)($timeArr['hours'] ?? 0),
                    (int)($timeArr['minutes'] ?? 0),
                    0
                );
                $hasTime = is_array($timeArr) && isset($timeArr['hours']);
                return $hasTime ? $dt->format('d M Y, g:i A') : $dt->format('d M Y');
            } catch (\Exception $e) {
                return '';
            }
        };

        $start = $formatDatePart($schedule['startDate'] ?? null, $schedule['startTime'] ?? null);
        $end   = $formatDatePart($schedule['endDate'] ?? null, $schedule['endTime'] ?? null);

        if ($start && $end && $start !== $end) {
            return $start . ' - ' . $end;
        }

        return $start ?: $end;
    }
}

if (!function_exists('getInitials')) {
    function getInitials($name)
    {
        $words = preg_split('/\s+/', trim($name));
        if (empty($words) || empty($words[0])) {
            return '';
        }
        if (count($words) >= 2) {
            return strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1));
        }
        return strtoupper(mb_substr($words[0], 0, 1));
    }
}

if (!function_exists('getAvatarBgColor')) {
    function getAvatarBgColor($name)
    {
        $colors = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#A142F4', '#00897B', '#E65100'];
        $index = abs(crc32((string)$name)) % count($colors);
        return $colors[$index];
    }
}

if (!function_exists('getStates')) {
    function getStates()
    {
        try {
            $states = State::where('status', 1)->orderBy("name", "asc")->get();
            return $states;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getStateById')) {
    function getStateById($id)
    {
        try {
            $state = State::findOrFail($id);
            return $state;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCityById')) {
    function getCityById($id)
    {
        try {
            $city = DB::table('cities')->where('id', $id)->first();
            return $city;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCitiesByStateName')) {
    function getCitiesByStateName($state)
    {
        try {
            $cities = DB::table('cities')
                ->join('states', 'cities.state_id', '=', 'states.id')
                ->where('states.name', $state)
                ->select('cities.*')
                ->get();
            return $cities;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getInstitutes')) {
    function getInstitutes($course_id = null, $institute_id = null)
    {
        $institutes = DB::table('institutes')->orderBy("name", "asc")->where('status', "1")->get();
        return $institutes;
    }
}

if (!function_exists('getCenterByCityId')) {
    function getCenterByCityId($city = null, $centername = null)
    {
        $center = DB::table('centers')
            ->join('cities', 'cities.id', '=', 'centers.city_id')
            ->select('centers.id', 'centers.name');
        if ($city) {
            $center->where('cities.name', $city);
        }

        if ($centername) {
            $center->where('centers.name', $centername);
        }

        $center->where('centers.status', '1');
        $center = $center->get();
        return $center;
    }
}

if (!function_exists('getCenterById')) {
    function getCenterById($center_id = null)
    {
        $center = DB::table('centers');
        if ($center_id) {
            $center->where('id', $center_id);
        }
        $center = $center->first();
        return $center;
    }
}

if (!function_exists('getCenterByStateId')) {
    function getCenterByStateId($state = null, $centername = null)
    {
        $center = DB::table('centers')
            ->join('states', 'states.id', '=', 'centers.state_id')
            ->select('centers.id', 'centers.name');
        if ($state) {
            $center->where('states.name', $state);
        }

        if ($centername) {
            $center->where('centers.name', $centername);
        }

        $center->where('centers.status', '1');
        $center = $center->orderBy('name', 'asc')->get();
        return $center;
    }
}

if (!function_exists('getZones')) {
    function getZones()
    {
        $zones = DB::table('zones')->orderBy('name', 'asc')->get();
        return $zones;
    }
}

if (!function_exists('getGallery')) {
    function getGallery($course_id = null, $center_id = null)
    {
        $gallery = DB::table('gallery');
        if ($center_id) {
            $gallery->where("center_id", $center_id);
        }
        $gallery = $gallery->get();
        return $gallery;
    }
}

if (!function_exists('getRecruters')) {
    function getRecruiters()
    {
        $recruiters = DB::table('recruiters')->get();
        return $recruiters;
    }
}

if (!function_exists('getPlacements')) {
    function getPlacements($course = null, $limit = 1000)
    {
      
        $placements = Placement::where('status','1');
        if($course != null){
            $placements = $placements->where('course_id', $course);
        }
        $placements = $placements->inRandomOrder()->limit($limit)->get();
        return $placements;
    }
}

if (!function_exists('getAllBlogs')) {
    function getAllBlogs($limit = "100")
    {
        // Get Post
        $url = "https://myidcm.com/blog/wp-json/wp/v2/posts?per_page=10&_fields=id,title,date";
        $post = curl_function($url);
        dd($post);
        return $post;
    }
}

if (!function_exists('getBlogs')) {
    function getBlogs($ids = null, $limit = 100, $offset = 0)
    {
        try {

            $post = array();
            $includes = '';
            if ($ids != null) {
                $ids = implode(",", json_decode($ids, true));
                $includes = "include=" . $ids;
            }
            $url = env("APP_URL") . "/blog/wp-json/wp/v2/posts?" . $includes . "&per_page=" . $limit . "&offset=" . $offset . "&_fields=&_fields=title,excerpt,featured_media,date,link,author,categories&date&order=desc";
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            curl_close($curl);
            $post = json_decode($resp);
            dd($post);
            foreach ($post as $key => $value) {

                $url = "https://www.icajobguarantee.com/blog/wp-json/wp/v2/media/" . $value->featured_media;

                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                //for debug only!
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                $resp = curl_exec($curl);
                curl_close($curl);
                $media = json_decode($resp);
                $post[$key]->source_url = ($media->source_url) ? $media->source_url : "";
            }

            return $post;
        } catch (\Throwable $th) {
            var_dump($th);
        }
    }
}

if (!function_exists('getBlogCategories')) {
    function getBlogCategories($ids = null, $limit = 100, $offset = 0)
    {
        try {
            $categories = array();
            $includes = '';
            if ($ids != null) {
                $ids = implode(",", json_decode($ids, true));
                $includes = "include=" . $ids;
            }
            $url = "https://www.myidcm.com/blog/wp-json/wp/v2/categories";
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            curl_close($curl);
            $categories = json_decode($resp);
            dd($categories);
            return $categories;
        } catch (\Throwable $th) {
            var_dump($th);
        }
    }
}
if (!function_exists('getUtmCampaign')) {
    function getUtmCampaign($params = null)
    {
        if (request()->has('utm_campaign')) {
            return request()->get('utm_campaign');
        }
        return ($params) ? $params : get_theme_setting('utm_campaign');
    }
}

if (!function_exists('getUtmSource')) {
    function getUtmSource($params = null)
    {
        if (request()->has('utm_source')) {
            return request()->get('utm_source');
        }
        return ($params) ? $params : get_theme_setting('utm_source');
    }
}

if (!function_exists('getCommunicationMedium')) {
    function getCommunicationMedium($params = null)
    {
        if (request()->has('lead_type')) {
            return request()->get('lead_type');
        }
        return ($params) ? $params : get_theme_setting('lead_type');
    }
}

if (!function_exists('get_student_meta')) {
    function get_student_meta($student_id, $value)
    {
        $student_meta = StudentMeta::where('student_id', $student_id)->where('key', $value)->first();
        return (isset($student_meta->value)) ? $student_meta->value : null;
    }
}

if (!function_exists('random_strings')) {
    function random_strings($length_of_string)
    {

        // String of all alphanumeric character
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // Shuffle the $str_result and returns substring
        // of specified length
        return substr(
            str_shuffle($str_result),
            0,
            $length_of_string
        );
    }
}

if (!function_exists('curl_function')) {
    function curl_function($url, $data = null)
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        return json_decode($resp, true);
    }
}

if (!function_exists('curl_post_function')) {
    function curl_post_function($url, $data = null, $headers = null)
    {
        $data = json_encode($data);
       // dd($headers,$data);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        return json_decode($resp, true);
    }
}
function timeAgo($datetime)
{
    $diff = time() - strtotime($datetime);

    $units = [
        31536000 => 'year',
        2592000  => 'month',
        604800   => 'week',
        86400    => 'day',
        3600     => 'hour',
        60       => 'minute',
        1        => 'second'
    ];

    foreach ($units as $seconds => $unit) {
        if ($diff >= $seconds) {
            $value = floor($diff / $seconds);
            return $value . ' ' . $unit . ($value > 1 ? 's' : '') . ' ago';
        }
    }

    return 'Just now';
}