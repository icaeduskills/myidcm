<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Institute;
use App\Models\Course;
use Carbon\Carbon;
use Google\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReviewController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $redirectUri = "https://www.myidcm.com/google-reviews/callback";

    /**
     * The 5 Google Business Profile Account IDs
     */
    public static $accountIds = [
        '107302671819230113265' => 'IDCM',
    ];

    /**
     * Google Sheet configuration for Locations & Reviews
     */
    const SHEET_ID = '1KMw3Q_7wersdy1n2dtXj2X0rtot579oS30KFeUIBUWQ';
    const GID_LOCATIONS = '1877709986';
    const GID_SUMMARY   = '491052329';
    const GID_REVIEWS   = '871829348';

    /**
     * Resolve Google Review OAuth Client ID from theme settings.
     */
    private function getClientId(): string
    {
        if ($this->clientId === null) {
            $value = get_theme_setting('google_review_client_id');
            $this->clientId = ($value && $value !== 'null') ? $value : '';
        }

        return $this->clientId;
    }

    /**
     * Resolve Google Review OAuth Client Secret from theme settings.
     */
    private function getClientSecret(): string
    {
        if ($this->clientSecret === null) {
            $value = get_theme_setting('google_review_client_secret');
            $this->clientSecret = ($value && $value !== 'null') ? $value : '';
        }

        return $this->clientSecret;
    }
    
    /**
     * Initialize configured Google Client
     */
    public function getClient()
    {
        if (!class_exists(Client::class)) {
            return null;
        }

        $client = new Client();
        $client->setClientId($this->getClientId());
        $client->setClientSecret($this->getClientSecret());
        $client->setRedirectUri($this->redirectUri);
        $client->addScope('https://www.googleapis.com/auth/business.manage');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setIncludeGrantedScopes(true);

        return $client;
    }

    /**
     * Get authenticated Google Client instance or null
     */
    public function getAuthenticatedClient()
    {
        $client = $this->getClient();
        if (!$client) {
            return null;
        }

        $tokenPath = storage_path('app/google_token.json');
        $tokenData = null;

        if (file_exists($tokenPath)) {
            $tokenData = json_decode(file_get_contents($tokenPath), true);
        } elseif (session()->has('google_access_token')) {
            $sessionToken = session('google_access_token');
            $tokenData = is_array($sessionToken) ? $sessionToken : ['access_token' => $sessionToken];
        }

        if (!empty($tokenData)) {
            $client->setAccessToken($tokenData);
            if ($client->isAccessTokenExpired()) {
                $refreshToken = $client->getRefreshToken() ?? ($tokenData['refresh_token'] ?? null);
                if ($refreshToken) {
                    $newToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);
                    if (is_array($newToken) && !isset($newToken['error']) && !empty($newToken['access_token'])) {
                        $merged = array_merge($tokenData, $newToken);
                        if (empty($merged['refresh_token'])) {
                            $merged['refresh_token'] = $refreshToken;
                        }
                        $merged['created'] = time();
                        if (!file_exists(storage_path('app'))) {
                            mkdir(storage_path('app'), 0755, true);
                        }
                        file_put_contents($tokenPath, json_encode($merged, JSON_PRETTY_PRINT));
                        session(['google_access_token' => $merged]);
                        return $client;
                    }
                }
                return null;
            }
            return $client;
        }
        return null;
    }

    public function getAccessToken()
    {
        $authClient = $this->getAuthenticatedClient();
        if ($authClient) {
            $token = $authClient->getAccessToken();
            if (!empty($token['access_token'])) {
                return $token['access_token'];
            }
        }

        // Direct fallback: storage token JSON
        $tokenPath = storage_path('app/google_token.json');
        if (file_exists($tokenPath)) {
            $tokenData = json_decode(file_get_contents($tokenPath), true);
            if (!empty($tokenData['access_token'])) {
                $created = $tokenData['created'] ?? 0;
                $expiresIn = $tokenData['expires_in'] ?? 3600;
                if ($created && (time() - $created > ($expiresIn - 60))) {
                    if (!empty($tokenData['refresh_token'])) {
                        $refreshed = $this->refreshAccessTokenCurl($tokenData['refresh_token']);
                        if (!empty($refreshed['access_token'])) {
                            $merged = array_merge($tokenData, $refreshed);
                            if (empty($merged['refresh_token'])) {
                                $merged['refresh_token'] = $tokenData['refresh_token'];
                            }
                            $merged['created'] = time();
                            file_put_contents($tokenPath, json_encode($merged, JSON_PRETTY_PRINT));
                            return $merged['access_token'];
                        }
                    }
                    return null;
                }
                return $tokenData['access_token'];
            }
        }

        $sessionToken = session('google_access_token');
        if (is_array($sessionToken)) {
            $created = $sessionToken['created'] ?? 0;
            $expiresIn = $sessionToken['expires_in'] ?? 3600;
            if ($created && (time() - $created > ($expiresIn - 60))) {
                return null;
            }
            return $sessionToken['access_token'] ?? null;
        }

        return is_string($sessionToken) ? $sessionToken : null;
    }

    /**
     * Refresh OAuth access token directly via cURL
    */

    private function refreshAccessTokenCurl($refreshToken)
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'client_id'     => $this->getClientId(),
            'client_secret' => $this->getClientSecret(),
            'refresh_token' => $refreshToken,
            'grant_type'    => 'refresh_token',
        ]));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $res = curl_exec($ch);
        curl_close($ch);

        return json_decode($res, true) ?: [];
    }

    /**
     * Redirect to Google OAuth authorization consent screen
     */
    public function auth(Request $request)
    {
        $client = $this->getClient();
        if ($client) {
            $authUrl = $client->createAuthUrl();
            return redirect()->away($authUrl);
        }

        $params = [
            'client_id'              => $this->getClientId(),
            'redirect_uri'           => $this->redirectUri,
            'response_type'          => 'code',
            'scope'                  => 'https://www.googleapis.com/auth/business.manage',
            'access_type'            => 'offline',
            'prompt'                 => 'consent',
            'include_granted_scopes' => 'true',
        ];

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    }

    /**
     * Handle Google OAuth Callback
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');
        $error = $request->get('error');

        if ($error) {
            return redirect()->route('admin-reviews')->withErrors(['error' => 'Google authorization error: ' . $error]);
        }

        if (!$code) {
            return redirect()->route('admin-reviews')->withErrors(['error' => 'No authorization code provided.']);
        }

        $tokenPath = storage_path('app/google_token.json');
        $tokenData = null;

        $client = $this->getClient();
        if ($client) {
            $tokenData = $client->fetchAccessTokenWithAuthCode($code);
        }

        if(empty($tokenData) || isset($tokenData['error'])) {
            $ch = curl_init('https://oauth2.googleapis.com/token');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'code'          => $code,
                'client_id'     => $this->getClientId(),
                'client_secret' => $this->getClientSecret(),
                'redirect_uri'  => $this->redirectUri,
                'grant_type'    => 'authorization_code',
            ]));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $res = curl_exec($ch);
            curl_close($ch);
            $tokenData = json_decode($res, true);
        }

        if (!empty($tokenData) && empty($tokenData['error'])) {
            if (empty($tokenData['refresh_token']) && file_exists($tokenPath)) {
                $existingToken = json_decode(file_get_contents($tokenPath), true);
                if (!empty($existingToken['refresh_token'])) {
                    $tokenData['refresh_token'] = $existingToken['refresh_token'];
                }
            }
            if (!isset($tokenData['created'])) {
                $tokenData['created'] = time();
            }
            if (!file_exists(storage_path('app'))) {
                mkdir(storage_path('app'), 0755, true);
            }
            file_put_contents($tokenPath, json_encode($tokenData, JSON_PRETTY_PRINT));
            session(['google_access_token' => $tokenData]);

            return redirect()->route('admin-reviews')->with('message', 'Successfully authenticated with Google Business Profile!');
        }

        $msg = $tokenData['error_description'] ?? $tokenData['error'] ?? 'Unknown token exchange error';
        return redirect()->route('admin-reviews')->withErrors(['error' => 'Token exchange failed: ' . $msg]);
    }

 
    public function getLocations($fresh = false)
    {
        $cachePath = storage_path('app/google_locations.json');

        if (!$fresh && file_exists($cachePath)) {
            $cached = json_decode(file_get_contents($cachePath), true);
            if (!empty($cached)) {
                return $cached;
            }
        }

        $locations = [];

        // 2. Fallback: Google Business Information API if authenticated
        if (empty($locations)) {
            $token = $this->getAccessToken();
            if ($token) {
                $accountList = array_keys(self::$accountIds);

                // Discover GBP accounts dynamically if configured IDs yield no locations
                $fetchLocationsForAccount = function ($acc) use ($token) {
                    $found = [];
                    $pt = '';
                    do {
                        $url = "https://mybusinessbusinessinformation.googleapis.com/v1/accounts/{$acc}/locations?readMask=name,title,storefrontAddress,metadata&pageSize=100"
                             . ($pt ? '&pageToken=' . urlencode($pt) : '');
                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            'Authorization: Bearer ' . $token,
                            'Content-Type: application/json'
                        ]);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        $res = curl_exec($ch);
                        curl_close($ch);
                        $data = json_decode($res, true);
                        if (!empty($data['locations'])) {
                            foreach ($data['locations'] as $l) {
                                $m = $l['metadata'] ?? [];
                                $a = $l['storefrontAddress'] ?? [];
                                $found[] = [
                                    'account_id'  => $acc,
                                    'location_id' => basename($l['name'] ?? ''),
                                    'centre'      => $l['title'] ?? '',
                                    'place_id'    => $m['placeId'] ?? '',
                                    'status'      => ($m['hasVoiceOfMerchant'] ?? true) ? 'VERIFIED' : 'UNVERIFIED',
                                    'city'        => implode(', ', array_filter([$a['locality'] ?? '', $a['administrativeArea'] ?? ''])),
                                    'maps_url'    => $m['mapsUri'] ?? '',
                                ];
                            }
                        }
                        $pt = $data['nextPageToken'] ?? '';
                    } while ($pt);
                    return $found;
                };

                foreach ($accountList as $acc) {
                    $locations = array_merge($locations, $fetchLocationsForAccount($acc));
                }

                if (empty($locations)) {
                    $ch = curl_init('https://mybusinessaccountmanagement.googleapis.com/v1/accounts');
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Authorization: Bearer ' . $token,
                        'Content-Type: application/json'
                    ]);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $accRes = curl_exec($ch);
                    curl_close($ch);
                    $accData = json_decode($accRes, true);
                    if (!empty($accData['accounts'])) {
                        foreach ($accData['accounts'] as $accObj) {
                            $discoveredAcc = basename($accObj['name'] ?? '');
                            if ($discoveredAcc && !in_array($discoveredAcc, $accountList, true)) {
                                $locations = array_merge($locations, $fetchLocationsForAccount($discoveredAcc));
                            }
                        }
                    }
                }
            }
        }

        if (!empty($locations)) {
            if (!file_exists(storage_path('app'))) {
                mkdir(storage_path('app'), 0755, true);
            }
            file_put_contents($cachePath, json_encode($locations, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        return $locations;
    }

    /**
     * Fetch all reviews for a single location using GBP API v4.
     */
    public function fetchReviewsForLocation($accountId, $locationId, $accessToken)
    {
        $reviews = [];
        $nextPageToken = '';
        $starMap = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

        do {
            $url = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/reviews?pageSize=50"
                 . ($nextPageToken ? '&pageToken=' . urlencode($nextPageToken) : '');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($response === false || !empty($curlError)) {
                $errMsg = "GBP Reviews cURL error for Account {$accountId}, Location {$locationId}: {$curlError}";
                Log::warning($errMsg);
                throw new \RuntimeException($errMsg);
            }

            $data = json_decode($response, true);

            if ($httpCode !== 200) {
                $apiMsg = $data['error']['message'] ?? substr((string) $response, 0, 200);
                $errMsg = "GBP Reviews API HTTP {$httpCode} for Account {$accountId}, Location {$locationId}: {$apiMsg}";
                Log::warning($errMsg);
                throw new \RuntimeException($errMsg);
            }

            if (!empty($data['reviews'])) {
                foreach ($data['reviews'] as $rv) {
                    $reviews[] = [
                        'google_review_id'  => $rv['reviewId'] ?? basename($rv['name'] ?? ''),
                        'author_name'       => $rv['reviewer']['displayName'] ?? 'Google User',
                        'profile_photo_url' => $rv['reviewer']['profilePhotoUrl'] ?? null,
                        'rating'            => $starMap[$rv['starRating'] ?? ''] ?? (is_numeric($rv['starRating'] ?? null) ? (float)$rv['starRating'] : 5),
                        'review_text'       => $rv['comment'] ?? '',
                        'comment'           => $rv['comment'] ?? '',
                        'review_time'       => !empty($rv['createTime']) ? Carbon::parse($rv['createTime']) : now(),
                        'response_from_owner' => $rv['reviewReply']['comment'] ?? null,
                        'response_time'     => !empty($rv['reviewReply']['updateTime']) ? Carbon::parse($rv['reviewReply']['updateTime']) : null,
                    ];
                }
            }

            $nextPageToken = $data['nextPageToken'] ?? '';
            if ($nextPageToken) {
                usleep(350000); // 350ms delay
            }

        } while ($nextPageToken);

        return $reviews;
    }

    /**
     * Insert or update a single Review record and link to Institute and Course
     */
    public function saveReviewRecord(array $data, array $locationTarget = [])
    {
        $reviewId = $data['google_review_id'] ?? $data['review_id'] ?? null;
        if (empty($reviewId)) {
            return null;
        }

        $placeId = $data['place_id'] ?? ($locationTarget['place_id'] ?? null);
        $centreName = $data['centre'] ?? ($locationTarget['centre'] ?? '');

        static $instHasPlaceId = null;
        static $instHasTitle = null;
        static $reviewHasName = null;

        if ($instHasPlaceId === null) {
            $instHasPlaceId = Schema::hasColumn('institutes', 'place_id');
            $instHasTitle = Schema::hasColumn('institutes', 'title');
            $reviewHasName = Schema::hasColumn('reviews', 'name');
        }

        // Resolve Institute
        $center = null;
        if (!empty($placeId) && $instHasPlaceId) {
            $center = Institute::where('place_id', $placeId)->first();
        }

        if (!$center && !empty($centreName)) {
            $cleanName = trim(preg_replace('/^(IDCM|ICA Edu Skills)\s*\|\s*/i', '', $centreName));
            $parts = array_map('trim', explode('|', $cleanName));
            $keyword = end($parts) ?: $cleanName;
            $cityKeyword = preg_replace('/^.*\bin\s+/i', '', $keyword);

            $center = Institute::where(function ($q) use ($keyword, $cityKeyword, $instHasTitle) {
                $q->where('name', 'like', "%{$keyword}%");
                if ($instHasTitle) {
                    $q->orWhere('title', 'like', "%{$keyword}%");
                }
                if ($cityKeyword && strcasecmp($cityKeyword, $keyword) !== 0) {
                    $q->orWhere('name', 'like', "%{$cityKeyword}%");
                    if ($instHasTitle) {
                        $q->orWhere('title', 'like', "%{$cityKeyword}%");
                    }
                }
            })->first();

            if ($center && $instHasPlaceId && empty($center->place_id) && !empty($placeId)) {
                $center->place_id = $placeId;
                $center->save();
            }
        }

        $centerId = $center ? $center->id : ($data['institute_id'] ?? null);
        // Resolve Course
        $courseId = $data['course_id'] ?? null;
        if (!$courseId && $center && !empty($center->courses)) {
            $courses = is_array($center->courses) ? $center->courses : json_decode($center->courses, true);
            if (is_array($courses) && count($courses) > 0) {
                $firstCourse = reset($courses);
                $courseId = is_numeric($firstCourse) ? (int)$firstCourse : null;
            }
        }

        // Map star rating
        $star = $data['rating'] ?? $data['star'] ?? 5;
        if (is_string($star)) {
            $starMap = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];
            $star = $starMap[$star] ?? (is_numeric($star) ? (float)$star : 5);
        }

        // Parse review_time
        $reviewTime = null;
        $rawTime = $data['review_time'] ?? $data['create_time'] ?? null;
        if ($rawTime) {
            try {
                $reviewTime = Carbon::parse($rawTime);
            } catch (\Exception $e) {
                $reviewTime = now();
            }
        } else {
            $reviewTime = now();
        }

        // Parse response_time
        $responseTime = null;
        $rawReplyTime = $data['response_time'] ?? $data['reply_time'] ?? null;
        if ($rawReplyTime) {
            try {
                $responseTime = Carbon::parse($rawReplyTime);
            } catch (\Exception $e) {
                $responseTime = null;
            }
        }

        $comment = $data['review_text'] ?? $data['comment'] ?? '';
        $authorName = $data['author_name'] ?? $data['reviewer'] ?? 'Google User';

        $review = Review::withTrashed()->firstOrNew(['google_review_id' => $reviewId]);
        $review->fill([
            'place_id'            => $placeId,
            'institute_id'        => $centerId,
            'course_id'           => $courseId,
            'model'               => $center ? 'Institute' : null,
            'model_id'            => $centerId,
            'author_name'         => $authorName,
            'profile_photo_url'   => $data['profile_photo_url'] ?? null,
            'rating'              => (float)$star,
            'review_text'         => $comment,
            'comment'             => $comment,
            'review_time'         => $reviewTime,
            'response_from_owner' => $data['response_from_owner'] ?? $data['owner_reply'] ?? null,
            'response_time'       => $responseTime,
            'source'              => 'google',
            'status'              => '1',
        ]);

        if ($reviewHasName && empty($review->getAttribute('name'))) {
            $review->setAttribute('name', $authorName);
        }

        if ($review->trashed()) {
            $review->deleted_at = null;
        }

        $review->save();

        return $review;
    }

    /**
     * Sync Live Google Reviews across all 5 accounts or a specific account / location
     */
    public function syncReviews(Request $request)
    {
        $accessToken = $this->getAccessToken();

        if (empty($accessToken)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'   => 'error',
                    'message'  => 'Not authenticated with Google. Please authenticate first.',
                    'auth_url' => route('admin-google-auth'),
                ], 401);
            }
            return redirect()->route('admin-google-auth')->with('message', 'Please connect with Google Business Profile to sync reviews.');
        }

        $filterAccountId  = $request->input('account_id');
        $filterLocationId = $request->input('location_id');

        $locations = $this->getLocations($request->boolean('fresh'));

        if ($filterAccountId) {
            $locations = array_values(array_filter($locations, fn($l) => ($l['account_id'] ?? '') == $filterAccountId));
        }
        if ($filterLocationId) {
            $locations = array_values(array_filter($locations, fn($l) => ($l['location_id'] ?? '') == $filterLocationId));
        }

        if (empty($locations)) {
            $noLocMsg = 'No Google Business Profile locations found to sync. Check Google account connection or refresh locations.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'              => 'error',
                    'message'             => $noLocMsg,
                    'synced_reviews'      => 0,
                    'processed_locations' => 0,
                    'total_locations'     => 0,
                    'errors'              => [$noLocMsg],
                ], 422);
            }
            return redirect()->route('admin-reviews')->withErrors(['error' => $noLocMsg]);
        }

        $offset = (int)$request->input('offset', 0);
        $limit  = (int)$request->input('limit', 0);

        $locationsToProcess = ($limit > 0) ? array_slice($locations, $offset, $limit) : $locations;

        $totalLocations = count($locations);
        $processedLocations = 0;
        $totalReviewsSynced = 0;
        $errors = [];

        foreach ($locationsToProcess as $loc) {
            $accId = $loc['account_id'];
            $locId = $loc['location_id'];
            $locCentre = $loc['centre'] ?? $locId;

            try {
                $reviews = $this->fetchReviewsForLocation($accId, $locId, $accessToken);
                foreach ($reviews as $rev) {
                    $this->saveReviewRecord($rev, $loc);
                    $totalReviewsSynced++;
                }
                $processedLocations++;
            } catch (\Throwable $e) {
                Log::error("Error syncing GBP reviews for Account {$accId}, Location {$locId}: " . $e->getMessage());
                $errors[] = "Location {$locCentre} ({$locId}): " . $e->getMessage();
            }

            usleep(200000); // 200ms delay between locations
        }

        $nextOffset = ($limit > 0 && ($offset + $limit) < $totalLocations) ? ($offset + $limit) : null;

        if ($request->has('dd') || $request->has('debug')) {
            dd([
                'status'              => empty($errors) ? 'success' : ($processedLocations > 0 ? 'partial_success' : 'error'),
                'synced_reviews'      => $totalReviewsSynced,
                'processed_locations' => $processedLocations,
                'total_locations'     => $totalLocations,
                'errors'              => $errors,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $status = empty($errors) ? 'success' : ($processedLocations > 0 ? 'partial_success' : 'error');
            return response()->json([
                'status'              => $status,
                'message'             => "Synced {$totalReviewsSynced} live reviews across {$processedLocations} of {$totalLocations} locations.",
                'synced_reviews'      => $totalReviewsSynced,
                'processed_locations' => $processedLocations,
                'total_locations'     => $totalLocations,
                'next_offset'         => $nextOffset,
                'errors'              => $errors,
            ], $status === 'error' ? 500 : 200);
        }

        $msg = "Synced {$totalReviewsSynced} live Google reviews across {$processedLocations} of {$totalLocations} locations!";
        if ($nextOffset) {
            $msg .= " Next batch available at offset {$nextOffset}.";
        }

        $redirect = redirect()->route('admin-reviews');
        if ($processedLocations > 0 || empty($errors)) {
            $redirect->with('message', $msg);
        }
        if (!empty($errors)) {
            $redirect->withErrors(['error' => implode(' | ', $errors)]);
        }

        return $redirect;
    }

    /**
     * Sync a single location's reviews on demand
     */
    public function syncLocation(Request $request, $locationId)
    {
        $locations = $this->getLocations();
        $targetLoc = null;

        foreach ($locations as $l) {
            if ($l['location_id'] == $locationId) {
                $targetLoc = $l;
                break;
            }
        }

        if (!$targetLoc) {
            return redirect()->back()->withErrors(['error' => "Location ID {$locationId} not found in locations list."]);
        }

        $accessToken = $this->getAccessToken();
        if (empty($accessToken)) {
            return redirect()->route('admin-google-auth');
        }

        try {
            $reviews = $this->fetchReviewsForLocation($targetLoc['account_id'], $locationId, $accessToken);
            $count = 0;
            foreach ($reviews as $rv) {
                $this->saveReviewRecord($rv, $targetLoc);
                $count++;
            }
        } catch (\Throwable $e) {
            Log::error("Error syncing single location {$locationId}: " . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->withErrors(['error' => "Failed to sync {$targetLoc['centre']}: " . $e->getMessage()]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'   => 'success',
                'message'  => "Synced {$count} reviews for {$targetLoc['centre']}",
                'count'    => $count,
                'location' => $targetLoc,
            ]);
        }

        return redirect()->back()->with('message', "Synced {$count} reviews for {$targetLoc['centre']}!");
    }

    /**
     * Admin Reviews Dashboard
     */
    public function index(Request $request)
    {
        $token = $this->getAccessToken();
        $isConnected = !empty($token);

        $locations = $this->getLocations();
        $accounts = self::$accountIds;

        $stats = [
            'total_reviews'   => Review::where('source', 'google')->count(),
            'avg_rating'      => round((float)Review::where('source', 'google')->avg('rating'), 1),
            'five_star'       => Review::where('source', 'google')->where('rating', '>=', 4.5)->count(),
            'four_star'       => Review::where('source', 'google')->whereBetween('rating', [3.5, 4.49])->count(),
            'with_comments'   => Review::where('source', 'google')->whereNotNull('comment')->where('comment', '!=', '')->count(),
            'total_locations' => count($locations),
            'total_accounts'  => count($accounts),
        ];

        $query = Review::with(['institute', 'course'])->where('source', 'google');

        if ($request->has('rating') && $request->rating != '') {
            $query->where('rating', (float)$request->rating);
        }

        $filterInstituteId = $request->input('institute_id') ?: $request->input('center_id');
        if (!empty($filterInstituteId)) {
            $query->where('institute_id', $filterInstituteId);
        }

        if ($request->has('search') && $request->search != '') {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('author_name', 'like', "%{$term}%")
                  ->orWhere('comment', 'like', "%{$term}%")
                  ->orWhere('review_text', 'like', "%{$term}%");
            });
        }

        $reviews = $query->orderBy('review_time', 'desc')->paginate(25);
        $centers = Institute::select('id', 'name', 'place_id')->orderBy('name', 'asc')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'is_connected' => $isConnected,
                'stats'        => $stats,
                'reviews'      => $reviews,
                'locations'    => $locations,
            ]);
        }

        return view('administrator.reviews.index', compact('isConnected', 'stats', 'reviews', 'locations', 'accounts', 'centers'));
    }
}
