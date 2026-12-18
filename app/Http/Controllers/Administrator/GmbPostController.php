<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Institute;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class GmbPostController extends ReviewController
{
    /**
     * Admin GMB Posts Dashboard & Listing
     */
    public function index(Request $request)
    {
        $token = $this->getAccessToken();
        $isConnected = !empty($token);

        $locations = $this->getLocations();
        $accounts = self::$accountIds;

        // Statistics
        $stats = [
            'total_posts'     => 0,
            'active_posts'    => 0,
            'draft_posts'     => 0,
            'total_offers'    => 0,
            'total_events'    => 0,
            'total_standard'  => 0,
            'total_locations' => count($locations),
            'total_accounts'  => count($accounts),
        ];

        $institutes = collect();
        $posts = null;

        try {
            $stats['total_posts']    = Post::count();
            $stats['active_posts']   = Post::where('status', 1)->where('state', '!=', 'DRAFT')->count();
            $stats['draft_posts']    = Post::where(function ($q) {
                $q->where('state', 'DRAFT')->orWhere('status', 0);
            })->count();
            $stats['total_offers']   = Post::where('topic_type', 'OFFER')->count();
            $stats['total_events']   = Post::where('topic_type', 'EVENT')->count();
            $stats['total_standard'] = Post::where('topic_type', 'STANDARD')->count();

            $query = Post::with('institute');

            // Quick Filter Tabs (drafts, published, offers, events)
            $tab = $request->input('tab');
            if ($tab === 'drafts') {
                $query->where(function ($q) {
                    $q->where('state', 'DRAFT')->orWhere('status', 0);
                });
            } elseif ($tab === 'published') {
                $query->where('status', 1)->where('state', '!=', 'DRAFT');
            } elseif ($tab === 'offers') {
                $query->where('topic_type', 'OFFER');
            } elseif ($tab === 'events') {
                $query->where('topic_type', 'EVENT');
            }

            // Filter by topic type
            if ($request->filled('topic_type') && strtolower($request->topic_type) !== 'all') {
                $query->where('topic_type', strtoupper($request->topic_type));
            }

            // Filter by Institute
            if ($request->filled('institute_id')) {
                $query->where(function ($q) use ($request) {
                    $q->where('institute_id', $request->institute_id)
                      ->orWhere('place_id', $request->institute_id);
                });
            }

            // Filter by Status / State
            if ($request->filled('status')) {
                if ($request->status === 'draft') {
                    $query->where(function ($q) {
                        $q->where('state', 'DRAFT')->orWhere('status', 0);
                    });
                } else {
                    $query->where('status', (int)$request->status);
                }
            }

            // Search filter
            if ($request->filled('search')) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('summary', 'like', "%{$term}%")
                      ->orWhere('centre_title', 'like', "%{$term}%")
                      ->orWhere('post_id', 'like', "%{$term}%")
                      ->orWhere('account_id', 'like', "%{$term}%")
                      ->orWhere('location_id', 'like', "%{$term}%")
                      ->orWhereHas('institute', function ($cq) use ($term) {
                          $cq->where('name', 'like', "%{$term}%")
                            ->orWhere('title', 'like', "%{$term}%");
                      });
                });
            }

            $dbPosts = $query->latest('create_time')->latest('id')->paginate(20);

            if ($dbPosts->total() > 0 || $request->hasAny(['search', 'topic_type', 'institute_id', 'status', 'tab'])) {
                $posts = $dbPosts;

                // Auto-heal any loaded post whose search_url is empty in the database
                foreach ($dbPosts as $p) {
                    if (empty($p->getAttributes()['search_url'])) {
                        try {
                            $p->search_url = $this->generateGoogleSearchUrl($p);
                            $p->save();
                        } catch (\Exception $e) {
                            // Non-fatal if offline/read-only
                        }
                    }
                }
            }

            $institutes = Institute::select('id', 'name', 'place_id', 'city', 'state_id')->orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            Log::warning("GmbPostController DB query notice: " . $e->getMessage());
        }
        // Build unified Business Places list for the Bulk Post Popup
        $businessPlaces = $this->buildBusinessPlacesList($institutes, $locations);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'is_connected'    => $isConnected,
                'stats'           => $stats,
                'posts'           => $posts,
                'locations'       => $locations,
                'business_places' => $businessPlaces,
            ]);
        }

        return view('administrator.posts.index', compact(
            'isConnected',
            'stats',
            'posts',
            'locations',
            'accounts',
            'institutes',
            'businessPlaces'
        ));
    }

    /**
     * Build unified list of business places from Institutes DB table & Google Locations
     */
    private function buildBusinessPlacesList($institutes, $locations)
    {
        $places = [];
        $addedKeys = [];

        // 1. Add Institutes from Database
        if ($institutes && $institutes->count() > 0) {
            foreach ($institutes as $c) {
                $key = $c->place_id ?: ('institute_' . $c->id);
                if (!isset($addedKeys[$key])) {
                    $places[] = [
                        'type'        => 'institute',
                        'id'          => $c->id,
                        'place_id'    => $c->place_id,
                        'name'        => $c->name,
                        'city'        => $c->city ?: 'Kolkata',
                        'zone'        => 'ICA Institute',
                        'account_id'  => null,
                        'location_id' => null,
                    ];
                    $addedKeys[$key] = true;
                }
            }
        }

        // 2. Add or complement with Google Sheet / GBP Locations
        if (!empty($locations) && is_array($locations)) {
            foreach ($locations as $loc) {
                $placeId = $loc['place_id'] ?? '';
                $key = $placeId ?: ('loc_' . ($loc['location_id'] ?? ''));

                if (!empty($key) && !isset($addedKeys[$key])) {
                    $accId = $loc['account_id'] ?? '';
                    $zoneName = self::$accountIds[$accId] ?? 'Google Profile';

                    $places[] = [
                        'type'        => 'gmb_location',
                        'id'          => null,
                        'place_id'    => $placeId,
                        'name'        => $loc['centre'] ?? 'ICA Institute',
                        'city'        => $loc['city'] ?? '',
                        'zone'        => $zoneName,
                        'account_id'  => $accId,
                        'location_id' => $loc['location_id'] ?? '',
                    ];
                    $addedKeys[$key] = true;
                }
            }
        }

        // Fallback sample places if empty
        if (empty($places)) {
            $places = [
                ['type' => 'institute', 'id' => 2, 'place_id' => 'ChIJDelhiInstituteSample', 'name' => 'ICA Edu Skills - Delhi South Ext', 'city' => 'Delhi', 'zone' => 'ICA North Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'institute', 'id' => 3, 'place_id' => 'ChIJMumbaiInstituteSample', 'name' => 'ICA Edu Skills - Mumbai Andheri', 'city' => 'Mumbai', 'zone' => 'ICA West Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'institute', 'id' => 4, 'place_id' => 'ChIJBengaluruInstituteSample', 'name' => 'ICA Edu Skills - Bengaluru Institute', 'city' => 'Bengaluru', 'zone' => 'ICA South Zone', 'account_id' => null, 'location_id' => null],
                ['type' => 'institute', 'id' => 5, 'place_id' => 'ChIJPuneInstituteSample', 'name' => 'ICA Edu Skills - Pune Shivaji Nagar', 'city' => 'Pune', 'zone' => 'ICA West Zone', 'account_id' => null, 'location_id' => null],
            ];
        }

        return $places;
    }

    /**
     * Create Bulk GMB Posts as DRAFT for all selected business places
     */
    public function bulkCreateDraft(Request $request)
    {
        $request->validate([
            'places'     => 'required|array|min:1',
            'topic_type' => 'required|in:STANDARD,OFFER,EVENT',
            'summary'    => 'required|string|max:3000',
        ], [
            'places.required' => 'Please select at least one business place / institute.',
            'summary.required' => 'Please enter post summary / body text.',
        ]);

        $selectedPlaces = $request->input('places', []);
        $topicType      = strtoupper($request->input('topic_type', 'STANDARD'));
        $summary        = trim($request->input('summary'));

        // Handle Image Upload or Image URL
        $featuredImage = null;
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $uploadFolder = public_path('upload/' . date('Y-m-d'));
            if (!File::isDirectory($uploadFolder)) {
                File::makeDirectory($uploadFolder, 0755, true, true);
            }
            $filename = 'gmb_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadFolder, $filename);
            $featuredImage = url('public/upload/' . date('Y-m-d') . '/' . $filename);
        } elseif ($request->filled('featured_image_url')) {
            $featuredImage = trim($request->input('featured_image_url'));
        }

        // Call to action
        $ctaActionType = $request->input('cta_action_type');
        $ctaUrl        = $this->sanitizePublicUrl($request->input('cta_url'), '/courses');
        $callToAction  = null;
        if ($ctaActionType && $ctaActionType !== 'NONE') {
            $callToAction = [
                'actionType' => $ctaActionType,
                'url'        => $ctaUrl,
            ];
        }

        // Special Offer payload
        $offerData = null;
        if ($topicType === 'OFFER') {
            $offerData = [
                'couponCode'      => trim($request->input('coupon_code', '')),
                'redeemOnlineUrl' => $ctaUrl ?: url('/courses'),
                'termsConditions' => trim($request->input('terms_conditions', '')),
                'validFrom'       => $request->input('offer_valid_from'),
                'validTo'         => $request->input('offer_valid_to'),
            ];
        }

        // Special Event payload
        $eventData = null;
        if ($topicType === 'EVENT') {
            $eventData = [
                'title'    => trim($request->input('event_title', 'Special Workshop / Event')),
                'schedule' => [
                    'startDate' => $request->input('event_start_date'),
                    'endDate'   => $request->input('event_end_date'),
                ],
            ];
        }

        $allInstitutes = Institute::all()->keyBy('id');
        $allInstitutesByPlace = Institute::all()->keyBy('place_id');
        $locations = collect($this->getLocations())->keyBy('place_id');

        $resolvedPlaces = [];
        foreach ($selectedPlaces as $placeIdentifier) {
            $instituteId    = null;
            $placeId     = null;
            $centreTitle = null;
            $accountId   = null;
            $locationId  = null;

            // Place identifier can be institute ID (numeric) or place_id string
            if (is_numeric($placeIdentifier)) {
                $instituteId = (int)$placeIdentifier;
                if (isset($allInstitutes[$instituteId])) {
                    $c = $allInstitutes[$instituteId];
                    $placeId = $c->place_id;
                    $centreTitle = $c->name;
                }
            } elseif (is_string($placeIdentifier)) {
                $placeId = $placeIdentifier;
                if (isset($allInstitutesByPlace[$placeId])) {
                    $c = $allInstitutesByPlace[$placeId];
                    $instituteId = $c->id;
                    $centreTitle = $c->name;
                } elseif (isset($locations[$placeId])) {
                    $loc = $locations[$placeId];
                    $centreTitle = $loc['centre'] ?? 'ICA Institute';
                    $accountId = $loc['account_id'] ?? null;
                    $locationId = $loc['location_id'] ?? null;
                }
            }

            if (!$centreTitle) {
                $centreTitle = 'ICA Edu Skills';
            }

            // Ensure account_id / location_id are resolved if available in Google locations
            if (empty($accountId) || empty($locationId)) {
                if (!empty($placeId) && isset($locations[$placeId])) {
                    $accountId = $locations[$placeId]['account_id'] ?? null;
                    $locationId = $locations[$placeId]['location_id'] ?? null;
                }
            }

            $resolvedPlaces[] = [
                'identifier'   => $placeIdentifier,
                'institute_id'    => $instituteId,
                'place_id'     => $placeId,
                'centre_title' => $centreTitle,
                'account_id'   => $accountId,
                'location_id'  => $locationId,
            ];
        }

        $placesCount = count($resolvedPlaces);
        if ($placesCount === 0) {
            return redirect()->back()->withErrors(['error' => 'Please select at least one valid business place / institute.']);
        }

        $isGroup = ($placesCount > 1);

        if ($isGroup) {
            $firstTitle = $resolvedPlaces[0]['centre_title'];
            $displayTitle = "{$placesCount} Business Places ({$firstTitle} + " . ($placesCount - 1) . " more)";
            $uniquePostId = 'draft_group_' . time() . '_' . Str::lower(Str::random(8));
        } else {
            $displayTitle = $resolvedPlaces[0]['centre_title'];
            $uniquePostId = 'draft_' . time() . '_' . Str::lower(Str::random(8));
        }

        $firstPlace = $resolvedPlaces[0];
        $initialSearchUrl = $this->generateGoogleSearchUrl((object)[
            'place_id'     => $firstPlace['place_id'],
            'centre_title' => $firstPlace['centre_title'],
            'institute_id'    => $firstPlace['institute_id'],
        ]);

        $rawPayload = [
            'is_group'         => $isGroup,
            'target_places'    => $selectedPlaces,
            'places_count'     => $placesCount,
            'places_details'   => $resolvedPlaces,
            'first_place_name' => $firstPlace['centre_title'],
        ];

        try {
            Post::create([
                'post_id'         => $uniquePostId,
                'google_post_id'  => $uniquePostId,
                'topic_type'      => $topicType,
                'state'           => 'DRAFT',
                'status'          => 0, // 0 = draft / proofreading pending
                'summary'         => $summary,
                'centre_title'    => $displayTitle,
                'institute_id'       => $firstPlace['institute_id'],
                'place_id'        => $firstPlace['place_id'],
                'account_id'      => $firstPlace['account_id'],
                'location_id'     => $firstPlace['location_id'],
                'search_url'      => $initialSearchUrl,
                'featured_image'  => $featuredImage,
                'media'           => $featuredImage ? [['media_format' => 'PHOTO', 'google_url' => $featuredImage]] : [],
                'call_to_action'  => $callToAction,
                'cta_action_type' => $ctaActionType && $ctaActionType !== 'NONE' ? $ctaActionType : null,
                'cta_url'         => $ctaUrl,
                'offer'           => $offerData,
                'event'           => $eventData,
                'raw'             => $rawPayload,
                'source'          => 'admin_draft',
                'create_time'     => Carbon::now(),
            ]);

            $msg = "Successfully created Draft post for {$placesCount} business place(s)! You can now proofread it once and publish directly across all selected Google Business Profiles.";
            return redirect()->route('admin-gmb-posts', ['tab' => 'drafts'])->with('message', $msg);
        } catch (\Exception $e) {
            Log::error("Failed to create draft GMB post: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to create draft GMB post: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk Publish selected posts or all draft posts (syncs with Google GBP API if connected)
     */
    public function bulkPublish(Request $request)
    {
        $selectedIds = $request->input('selected_posts', []);
        $publishAllDrafts = $request->boolean('all_drafts', false);

        try {
            $query = Post::query();

            if ($publishAllDrafts) {
                $query->where(function ($q) {
                    $q->where('state', 'DRAFT')->orWhere('status', 0);
                });
            } elseif (!empty($selectedIds)) {
                $query->whereIn('id', $selectedIds);
            } else {
                return redirect()->back()->withErrors(['error' => 'Please select at least one post to publish.']);
            }

            $postsToPublish = $query->get();
            if ($postsToPublish->isEmpty()) {
                return redirect()->back()->withErrors(['error' => 'No matching posts found to publish.']);
            }

            $accessToken = $this->getAccessToken();
            $isConnected = !empty($accessToken);

            $publishedGbpCount = 0;
            $localCount        = 0;
            $gbpErrors         = [];

            foreach ($postsToPublish as $post) {
                // If this is a grouped draft post, publish to all selected business places directly
                if ($post->is_group && $post->places_count > 1) {
                    $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                    $localCount += $groupRes['total'];
                    $publishedGbpCount += $groupRes['google_count'];
                    if (!empty($groupRes['google_errors'])) {
                        $gbpErrors = array_merge($gbpErrors, $groupRes['google_errors']);
                    }
                    continue;
                }

                // If Google Account is connected, attempt to publish directly to Google Business Profile!
                if ($isConnected) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $publishedGbpCount++;
                    } else {
                        $gbpErrors[] = ($post->centre_title ?: 'Institute') . ': ' . ($gbpResult['error'] ?? 'API Error');
                    }
                }

                // Ensure search_url is never null
                if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                    $post->search_url = $this->generateGoogleSearchUrl($post);
                }

                $post->state       = 'LIVE';
                $post->status      = 1;
                $post->update_time = Carbon::now();
                $post->save();

                $localCount++;
            }

            $msg = "Successfully published {$localCount} post(s) live.";
            if ($isConnected) {
                if ($publishedGbpCount > 0) {
                    $msg .= " ({$publishedGbpCount} posted directly to Google Business Profile!).";
                }
                if (!empty($gbpErrors)) {
                    $msg .= " Note: Some posts could not be synced to Google: " . implode('; ', array_slice($gbpErrors, 0, 2)) . " (fallback search links were generated).";
                }
            } else {
                $msg .= " (Note: Google Account is disconnected, so posts were published on the web portal with Google Maps links. Please connect your Google account in the top bar to push posts directly to Google Business Profile).";
            }

            return redirect()->route('admin-gmb-posts')->with('message', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Error publishing posts: ' . $e->getMessage()]);
        }
    }

    /**
     * Unified Bulk Actions handler (publish, draft, delete)
     */
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $selectedIds = $request->input('selected_posts', []);

        if (empty($selectedIds)) {
            return redirect()->back()->withErrors(['error' => 'Please select at least one post to perform this action.']);
        }

        try {
            if ($action === 'publish') {
                return $this->bulkPublish($request);
            } elseif ($action === 'draft') {
                $count = Post::whereIn('id', $selectedIds)->update([
                    'state'       => 'DRAFT',
                    'status'      => 0,
                    'update_time' => Carbon::now(),
                ]);
                $msg = "Successfully marked {$count} post(s) as Draft.";
            } elseif ($action === 'delete') {
                $postsToDelete = Post::whereIn('id', $selectedIds)->get();
                $deletedGoogleCount = 0;
                $accessToken = $this->getAccessToken();

                foreach ($postsToDelete as $p) {
                    $isGooglePost = (!empty($p->name) && str_contains($p->name, 'localPosts'))
                        || (!empty($p->google_post_id) && !str_starts_with($p->google_post_id, 'draft_'))
                        || ($p->source === 'google')
                        || ($p->is_google_synced);

                    if ($isGooglePost && !empty($accessToken)) {
                        $delRes = $this->deletePostFromGoogle($p, $accessToken);
                        if ($delRes['success']) {
                            $deletedGoogleCount++;
                        }
                    }

                    $p->delete();
                }

                $msg = "Successfully deleted " . count($postsToDelete) . " post(s).";
                if ($deletedGoogleCount > 0) {
                    $msg .= " ({$deletedGoogleCount} post(s) also automatically removed from live Google Business Profile).";
                }
            } else {
                return redirect()->back()->withErrors(['error' => 'Invalid bulk action selected.']);
            }

            return redirect()->back()->with('message', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Bulk action failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Publish a grouped draft post directly to all of its targeted Google Business Profiles
     */
    public function publishGroupedPostToGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        $isConnected = !empty($accessToken);

        $raw = is_array($post->raw) ? $post->raw : json_decode($post->raw ?? '[]', true);
        $placesDetails = $raw['places_details'] ?? [];

        // If places_details is missing, attempt to reconstruct from target_places or institute/place_id
        if (empty($placesDetails)) {
            $targetPlaces = $raw['target_places'] ?? [];
            if (empty($targetPlaces)) {
                $targetPlaces = array_filter([$post->place_id ?: $post->institute_id]);
            }

            $allInstitutes = Institute::all()->keyBy('id');
            $allInstitutesByPlace = Institute::all()->keyBy('place_id');
            $locations = collect($this->getLocations())->keyBy('place_id');

            foreach ($targetPlaces as $pId) {
                $cId = null; $plId = null; $cTitle = null; $aId = null; $lId = null;
                if (is_numeric($pId) && isset($allInstitutes[$pId])) {
                    $c = $allInstitutes[$pId];
                    $cId = $c->id; $plId = $c->place_id; $cTitle = $c->name;
                } elseif (is_string($pId)) {
                    $plId = $pId;
                    if (isset($allInstitutesByPlace[$plId])) {
                        $c = $allInstitutesByPlace[$plId];
                        $cId = $c->id; $cTitle = $c->name;
                    } elseif (isset($locations[$plId])) {
                        $cTitle = $locations[$plId]['centre'] ?? 'ICA Institute';
                        $aId = $locations[$plId]['account_id'] ?? null;
                        $lId = $locations[$plId]['location_id'] ?? null;
                    }
                }
                $placesDetails[] = [
                    'identifier'   => $pId,
                    'institute_id'    => $cId,
                    'place_id'     => $plId,
                    'centre_title' => $cTitle ?: 'ICA Edu Skills',
                    'account_id'   => $aId,
                    'location_id'  => $lId,
                ];
            }
        }

        if (empty($placesDetails)) {
            $placesDetails[] = [
                'identifier'   => $post->place_id ?: $post->institute_id,
                'institute_id'    => $post->institute_id,
                'place_id'     => $post->place_id,
                'centre_title' => $post->centre_title ?: 'ICA Edu Skills',
                'account_id'   => $post->account_id,
                'location_id'  => $post->location_id,
            ];
        }

        $createdPosts = [];
        $publishedGbpCount = 0;
        $gbpErrors = [];

        foreach ($placesDetails as $pDetail) {
            $uniquePostId = 'live_' . time() . '_' . Str::lower(Str::random(8));
            $plId   = $pDetail['place_id'] ?? null;
            $cTitle = $pDetail['centre_title'] ?? 'ICA Edu Skills';
            $cId    = $pDetail['institute_id'] ?? null;
            $aId    = $pDetail['account_id'] ?? null;
            $lId    = $pDetail['location_id'] ?? null;

            $initialSearchUrl = $this->generateGoogleSearchUrl((object)[
                'place_id'     => $plId,
                'centre_title' => $cTitle,
                'institute_id'    => $cId,
            ]);

            try {
                $newPost = Post::create([
                    'post_id'         => $uniquePostId,
                    'google_post_id'  => $uniquePostId,
                    'topic_type'      => $post->topic_type,
                    'state'           => 'LIVE',
                    'status'          => 1,
                    'summary'         => $post->summary,
                    'centre_title'    => $cTitle,
                    'institute_id'       => $cId,
                    'place_id'        => $plId,
                    'account_id'      => $aId,
                    'location_id'     => $lId,
                    'search_url'      => $initialSearchUrl,
                    'featured_image'  => $post->featured_image,
                    'media'           => $post->media,
                    'call_to_action'  => $post->call_to_action,
                    'cta_action_type' => $post->cta_action_type,
                    'cta_url'         => $post->cta_url,
                    'offer'           => $post->offer,
                    'event'           => $post->event,
                    'source'          => 'admin_publish',
                    'create_time'     => Carbon::now(),
                    'update_time'     => Carbon::now(),
                ]);

                // Directly publish to Google Business Profile if connected
                if ($isConnected) {
                    $gbpResult = $this->sendPostToGoogle($newPost, $accessToken);
                    if ($gbpResult['success']) {
                        $publishedGbpCount++;
                    } else {
                        $gbpErrors[] = "{$cTitle}: " . ($gbpResult['error'] ?? 'API Notice');
                    }
                }

                // Ensure search_url is never null
                if (empty($newPost->search_url) || !str_contains($newPost->search_url, 'http')) {
                    $newPost->search_url = $this->generateGoogleSearchUrl($newPost);
                    $newPost->save();
                }

                $createdPosts[] = $newPost;
            } catch (\Exception $e) {
                Log::error("Failed creating live post for institute {$cTitle}: " . $e->getMessage());
            }
        }

        // Delete the master draft group post now that live records have been created and published
        try {
            $post->delete();
        } catch (\Exception $e) {}

        return [
            'success'       => true,
            'total'         => count($createdPosts),
            'google_count'  => $publishedGbpCount,
            'google_errors' => $gbpErrors,
            'posts'         => $createdPosts,
        ];
    }

    /**
     * Publish a single post directly to Google Business Profile on demand
     */
    public function publishSingleToGoogle(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors(['error' => "Post #{$id} was not found in the database."]);
            }

            $accessToken = $this->getAccessToken();

            // If this is a grouped draft post, publish to all selected business places directly
            if ($post->is_group && $post->places_count > 1) {
                $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                $msg = "Group post successfully published live across all {$groupRes['total']} Google Business Profiles!";
                if (!empty($accessToken)) {
                    if ($groupRes['google_count'] > 0) {
                        $msg .= " ({$groupRes['google_count']} posted directly to Google Business Profile!).";
                    }
                    if (!empty($groupRes['google_errors'])) {
                        $msg .= " Note: Some sync notices: " . implode('; ', array_slice($groupRes['google_errors'], 0, 2));
                    }
                } else {
                    $msg .= " (Note: Google account is disconnected; posts were published on website portal with Google search links).";
                }
                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', $msg);
            }

            // Ensure search_url is generated so it is never null
            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }

            if (empty($accessToken)) {
                $post->state = 'LIVE';
                $post->status = 1;
                $post->save();

                return redirect()->back()->withErrors([
                    'error' => "Google account is currently not connected! The post is now published on your website portal (Search link: {$post->search_url}). To push directly to your live Google Business Profile, please click 'Connect Google Account' at the top of the page."
                ]);
            }

            $res = $this->sendPostToGoogle($post, $accessToken);

            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }
            $post->state  = 'LIVE';
            $post->status = 1;
            $post->save();

            if ($res['success']) {
                $liveUrl = $post->search_url ?: ($res['search_url'] ?? 'Available');
                return redirect()->back()->with('message', "Post #{$id} has been published directly to Google Business Profile! Live link: {$liveUrl}");
            }

            $errMsg = $res['error'] ?? 'Google API error';
            return redirect()->back()->withErrors(['error' => "Google Business Profile sync notice: {$errMsg}. (Post updated locally with fallback Google link: {$post->search_url})."]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Publish failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Send / Publish a single post directly to Google Business Profile API v4
     */
    public function sendPostToGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        if (empty($accessToken)) {
            return [
                'success' => false,
                'error'   => 'Google account is not connected or access token is missing.',
            ];
        }

        // Ensure account_id and location_id are resolved
        $locations = $this->getLocations();
        $this->resolvePostLocationAndAccount($post, $locations);

        if (empty($post->account_id) || empty($post->location_id)) {
            return [
                'success' => false,
                'error'   => "Google Account ID or Location ID not found for '{$post->centre_title}'.",
            ];
        }

        $accountId  = $post->account_id;
        $locationId = $post->location_id;
        $apiUrl     = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/localPosts";

        // Build fully validated Google LocalPost payload
        $payload = $this->buildLocalPostPayload($post);

        // Attempt 1: Execute primary post request to Google
        $res = $this->executeGbpCurlPost($apiUrl, $payload, $accessToken);
        $httpCode = $res['http_code'];
        $data     = $res['data'];

        if ($httpCode === 200 || $httpCode === 201) {
            $post->name           = $data['name'] ?? $post->name;
            $post->google_post_id = basename($data['name'] ?? $post->post_id);
            $post->post_id        = $post->google_post_id ?: $post->post_id;
            $post->search_url     = $data['searchUrl'] ?? $this->generateGoogleSearchUrl($post);
            $post->state          = $data['state'] ?? 'LIVE';
            $post->status         = 1;
            $post->raw            = $data;
            $post->update_time    = Carbon::now();
            $post->save();

            return [
                'success'    => true,
                'search_url' => $post->search_url,
                'data'       => $data,
            ];
        }

        // Extract detailed error description from Google's response
        $errMsg = $this->parseGoogleErrorDetails($data, $res['curl_err'], $httpCode);
        Log::warning("Google GBP LocalPost API Error for Account {$accountId}, Location {$locationId} (HTTP {$httpCode}): " . $res['response']);

        // Attempt 2: Smart Auto-Fallback Retry
        // If Google returned 400 Bad Request (often due to rejected local image, invalid CTA URL, or offer/event schedule mismatch),
        // automatically retry with a clean, verified STANDARD post payload.
        if ($httpCode === 400) {
            $retryPayload = [
                'languageCode' => 'en-US',
                'summary'      => mb_substr(trim($post->summary ?: 'Special update from ICA Edu Skills.'), 0, 1490),
                'topicType'    => 'STANDARD',
            ];

            // If CTA was set and not NONE/CALL, provide safe production URL
            $actType = strtoupper($post->cta_action_type ?: '');
            if (!empty($actType) && $actType !== 'NONE') {
                if ($actType === 'CALL') {
                    $retryPayload['callToAction'] = ['actionType' => 'CALL'];
                } else {
                    $validActions = ['BOOK', 'ORDER', 'SHOP', 'LEARN_MORE', 'SIGN_UP'];
                    $actType = in_array($actType, $validActions) ? $actType : 'LEARN_MORE';
                    $retryPayload['callToAction'] = [
                        'actionType' => $actType,
                        'url'        => 'https://www.myidcm.com/courses',
                    ];
                }
            }

            // Only attach media in retry if it is an absolute valid public HTTPS URL
            $imgUrl = $post->featured_image;
            if ($this->isValidPublicImageUrl($imgUrl)) {
                $retryPayload['media'] = [
                    [
                        'mediaFormat' => 'PHOTO',
                        'sourceUrl'   => $imgUrl,
                    ]
                ];
            }

            $retryRes = $this->executeGbpCurlPost($apiUrl, $retryPayload, $accessToken);
            if ($retryRes['http_code'] === 200 || $retryRes['http_code'] === 201) {
                $rData = $retryRes['data'];
                $post->name           = $rData['name'] ?? $post->name;
                $post->google_post_id = basename($rData['name'] ?? $post->post_id);
                $post->post_id        = $post->google_post_id ?: $post->post_id;
                $post->search_url     = $rData['searchUrl'] ?? $this->generateGoogleSearchUrl($post);
                $post->state          = $rData['state'] ?? 'LIVE';
                $post->status         = 1;
                $post->raw            = $rData;
                $post->update_time    = Carbon::now();
                $post->save();

                return [
                    'success'    => true,
                    'search_url' => $post->search_url,
                    'data'       => $rData,
                    'note'       => 'Post successfully published live to Google Business Profile (auto-optimized for Google requirements).',
                ];
            }
        }

        // Ensure search_url is always populated even on error
        if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
            $post->search_url = $this->generateGoogleSearchUrl($post);
            try {
                $post->save();
            } catch (\Exception $e) {}
        }

        return [
            'success'   => false,
            'http_code' => $httpCode,
            'error'     => $errMsg,
            'response'  => $data,
        ];
    }

    /**
     * Execute HTTP POST to Google Business Profile API
     */
    protected function executeGbpCurlPost($apiUrl, array $payload, $accessToken)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        $data = json_decode($response, true) ?: [];

        return [
            'http_code' => $httpCode,
            'response'  => $response,
            'data'      => $data,
            'curl_err'  => $curlErr,
        ];
    }

    /**
     * Construct a strictly valid Google My Business LocalPost payload
     */
    protected function buildLocalPostPayload(Post $post)
    {
        $topicType = strtoupper($post->topic_type ?: 'STANDARD');
        if (!in_array($topicType, ['STANDARD', 'EVENT', 'OFFER', 'ALERT'])) {
            $topicType = 'STANDARD';
        }

        $summary = trim($post->summary ?: 'Special update from ICA Edu Skills.');
        if (mb_strlen($summary) > 1500) {
            $summary = mb_substr($summary, 0, 1495) . '...';
        }

        $payload = [
            'languageCode' => 'en-US',
            'summary'      => $summary,
            'topicType'    => $topicType,
        ];

        // Call to Action: Google GBP accepts CTA for STANDARD, EVENT, ALERT (NOT OFFER)
        $actType = strtoupper($post->cta_action_type ?: '');
        if ($topicType !== 'OFFER' && !empty($actType) && $actType !== 'NONE') {
            if ($actType === 'CALL') {
                $payload['callToAction'] = ['actionType' => 'CALL'];
            } else {
                $validActions = ['BOOK', 'ORDER', 'SHOP', 'LEARN_MORE', 'SIGN_UP'];
                $actType = in_array($actType, $validActions) ? $actType : 'LEARN_MORE';
                $payload['callToAction'] = [
                    'actionType' => $actType,
                    'url'        => $this->sanitizePublicUrl($post->cta_url, '/courses'),
                ];
            }
        }

        // Media: Google only accepts public, accessible image URL (max 1 photo)
        $imgUrl = $post->featured_image;
        if (empty($imgUrl) && !empty($post->media) && is_array($post->media)) {
            $imgUrl = $post->media[0]['google_url'] ?? ($post->media[0]['sourceUrl'] ?? null);
        }

        if ($this->isValidPublicImageUrl($imgUrl)) {
            $payload['media'] = [
                [
                    'mediaFormat' => 'PHOTO',
                    'sourceUrl'   => $imgUrl,
                ]
            ];
        }

        // Special Event OR Offer: both require an event object with schedule in Google GBP v4
        $now = Carbon::now();
        if ($topicType === 'EVENT' || $topicType === 'OFFER') {
            $rawEvent = $post->getAttributes()['event'] ?? ($post->event ?? null);
            $ev = is_array($rawEvent) ? $rawEvent : (is_string($rawEvent) ? json_decode($rawEvent, true) : []);
            $eventTitle = !empty($ev['title']) ? trim($ev['title']) : ($topicType === 'OFFER' ? 'Special Discount / Offer' : 'Workshop & Seminar');

            $st = $now->copy();
            $et = $now->copy()->addDays(7);

            $sched = $ev['schedule'] ?? [];
            if (!empty($sched['startDate'])) {
                try { $st = Carbon::parse($sched['startDate']); } catch (\Exception $e) {}
            }
            if (!empty($sched['endDate'])) {
                try { $et = Carbon::parse($sched['endDate']); } catch (\Exception $e) {}
            }
            if ($et->lt($st)) {
                $et = $st->copy()->addDays(1);
            }

            $payload['event'] = [
                'title'    => mb_substr($eventTitle, 0, 80),
                'schedule' => [
                    'startDate' => [
                        'year'  => (int)$st->year,
                        'month' => (int)$st->month,
                        'day'   => (int)$st->day,
                    ],
                    'endDate'   => [
                        'year'  => (int)$et->year,
                        'month' => (int)$et->month,
                        'day'   => (int)$et->day,
                    ],
                ],
            ];
        }

        // Special Offer payload
        if ($topicType === 'OFFER') {
            $rawOffer = $post->getAttributes()['offer'] ?? ($post->offer ?? null);
            $offer = is_array($rawOffer) ? $rawOffer : (is_string($rawOffer) ? json_decode($rawOffer, true) : []);
            $offerPayload = [];
            if (!empty($offer['couponCode'])) {
                $offerPayload['couponCode'] = trim($offer['couponCode']);
            }
            if (!empty($offer['redeemOnlineUrl']) || !empty($post->cta_url)) {
                $offerPayload['redeemOnlineUrl'] = $this->sanitizePublicUrl($offer['redeemOnlineUrl'] ?? $post->cta_url, '/courses');
            }
            if (!empty($offer['termsConditions'])) {
                $offerPayload['termsConditions'] = trim($offer['termsConditions']);
            }

            if (!empty($offerPayload)) {
                $payload['offer'] = $offerPayload;
            }
        }

        return $payload;
    }

    /**
     * Ensure a URL is a valid, secure public URL for Google Business Profile API
     */
    protected function sanitizePublicUrl($url, $defaultPath = '/courses')
    {
        $productionBase = 'https://www.myidcm.com';

        if (empty($url) || !is_string($url)) {
            return $productionBase . $defaultPath;
        }

        $url = trim($url);

        // If it starts with localhost, 127.0.0.1, or local domain, rewrite to production base
        if (preg_match('/^https?:\/\/(localhost|127\.0\.0\.1|192\.168\.|10\.|.*\.test|.*\.local)/i', $url)) {
            $parsed = parse_url($url);
            $path = $parsed['path'] ?? $defaultPath;
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            return $productionBase . $path . $query;
        }

        // If it's a relative path, prefix with production base
        if (str_starts_with($url, '/')) {
            return $productionBase . $url;
        }

        // Ensure https or http scheme
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : ($productionBase . $defaultPath);
    }

    /**
     * Check if an image URL is publicly accessible for Google API
     */
    protected function isValidPublicImageUrl($url)
    {
        if (empty($url) || !is_string($url)) {
            return false;
        }

        $url = trim($url);

        // Reject localhost, local IPs, and fake domains
        if (preg_match('/localhost|127\.0\.0\.1|192\.168\.|10\.|172\.(1[6-9]|2[0-9]|3[0-1])|\.test|\.local|\.example/i', $url)) {
            return false;
        }

        // Must be http:// or https://
        if (!preg_match('/^https?:\/\//i', $url)) {
            return false;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Parse structured error details returned by Google My Business API
     */
    protected function parseGoogleErrorDetails($data, $curlErr, $httpCode)
    {
        $baseMsg = $data['error']['message'] ?? $curlErr ?? ("Google API HTTP " . $httpCode);
        $reasons = [];

        if (!empty($data['error']['details']) && is_array($data['error']['details'])) {
            foreach ($data['error']['details'] as $detail) {
                if (!empty($detail['fieldViolations']) && is_array($detail['fieldViolations'])) {
                    foreach ($detail['fieldViolations'] as $fv) {
                        $reasons[] = ($fv['field'] ?? 'field') . ': ' . ($fv['description'] ?? '');
                    }
                }
                if (!empty($detail['errorDetails']) && is_array($detail['errorDetails'])) {
                    foreach ($detail['errorDetails'] as $ed) {
                        $reasons[] = ($ed['field'] ?? '') . ': ' . ($ed['message'] ?? '');
                    }
                }
            }
        }

        if (!empty($reasons)) {
            return $baseMsg . ' (' . implode('; ', $reasons) . ')';
        }

        return $baseMsg;
    }

    /**
     * Resolve account_id and location_id from locations master list
     */
    public function resolvePostLocationAndAccount(Post $post, $locations = null)
    {
        if (!empty($post->account_id) && !empty($post->location_id)) {
            return;
        }

        $locations = $locations ?: $this->getLocations();

        // 1. Match by place_id
        if (!empty($post->place_id)) {
            foreach ($locations as $loc) {
                if (!empty($loc['place_id']) && $loc['place_id'] === $post->place_id) {
                    $post->account_id   = $loc['account_id'];
                    $post->location_id  = $loc['location_id'];
                    $post->centre_title = $post->centre_title ?: ($loc['centre'] ?? null);
                    return;
                }
            }
        }

        // 2. Match by institute_id
        if (!empty($post->institute_id)) {
            $c = Institute::find($post->institute_id);
            if ($c && !empty($c->place_id)) {
                $post->place_id = $c->place_id;
                foreach ($locations as $loc) {
                    if (!empty($loc['place_id']) && $loc['place_id'] === $c->place_id) {
                        $post->account_id   = $loc['account_id'];
                        $post->location_id  = $loc['location_id'];
                        $post->centre_title = $post->centre_title ?: $c->name;
                        return;
                    }
                }
            }
        }

        // 3. Match by centre_title
        if (!empty($post->centre_title)) {
            $cleanTitle = strtolower(trim(preg_replace('/^(ICA Edu Skills)\s*\|\s*/i', '', $post->centre_title)));
            foreach ($locations as $loc) {
                $locCentre = strtolower($loc['centre'] ?? '');
                if ($cleanTitle && (strpos($locCentre, $cleanTitle) !== false || strpos($cleanTitle, $locCentre) !== false)) {
                    $post->account_id  = $loc['account_id'];
                    $post->location_id = $loc['location_id'];
                    $post->place_id    = $post->place_id ?: ($loc['place_id'] ?? null);
                    return;
                }
            }
        }

        // 4. Default to first location if available
        if (empty($post->account_id) && !empty($locations[0]['account_id'])) {
            $post->account_id  = $locations[0]['account_id'];
            $post->location_id = $locations[0]['location_id'];
            $post->place_id    = $post->place_id ?: ($locations[0]['place_id'] ?? null);
        }
    }

    /**
     * Generate a valid Google Search / Maps URL fallback so search_url is never null
     */
    public function generateGoogleSearchUrl($post)
    {
        if (!empty($post->search_url) && str_contains($post->search_url, 'search.google.com/local/posts')) {
            return $post->search_url;
        }

        $placeId = is_object($post) ? ($post->place_id ?? null) : null;
        $title   = is_object($post) ? ($post->centre_title ?? null) : null;

        // 1. Look up in locations list for maps_url
        if (!empty($placeId)) {
            $locations = $this->getLocations();
            foreach ($locations as $loc) {
                if (!empty($loc['place_id']) && $loc['place_id'] === $placeId && !empty($loc['maps_url'])) {
                    return $loc['maps_url'];
                }
            }
        }

        // 2. Fallback to Google Place / Search URL
        $query = $title ?: 'ICA Edu Skills';
        if (!empty($placeId)) {
            return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query) . "&query_place_id=" . urlencode($placeId);
        }

        return "https://www.google.com/maps/search/?api=1&query=" . urlencode($query);
    }

    /**
     * Update/Proofread a single Post record
     */
    public function update(Request $request, $id)
    {
        try {
            // Find post by primary ID, post_id, google_post_id, or uuid (even if soft-deleted)
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors([
                    'error' => "Post #{$id} was not found. It may have already been published or deleted."
                ]);
            }

            // If accessed via GET, redirect back to dashboard
            if ($request->isMethod('GET') && !$request->hasAny(['summary', 'topic_type', 'publish_now', 'status'])) {
                return redirect()->route('admin-gmb-posts')->with('message', "Viewing post #{$post->id}: {$post->centre_title}. Use the Proofread button in the table to edit.");
            }

            $topicType = strtoupper($request->input('topic_type', $post->topic_type));
            $summary   = trim($request->input('summary', $post->summary));

            // Image handling
            $featuredImage = $post->featured_image;
            if ($request->hasFile('featured_image_file')) {
                $file = $request->file('featured_image_file');
                $uploadFolder = public_path('upload/' . date('Y-m-d'));
                if (!File::isDirectory($uploadFolder)) {
                    File::makeDirectory($uploadFolder, 0755, true, true);
                }
                $filename = 'gmb_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadFolder, $filename);
                $featuredImage = url('public/upload/' . date('Y-m-d') . '/' . $filename);
            } elseif ($request->filled('featured_image_url')) {
                $featuredImage = trim($request->input('featured_image_url'));
            }

            // CTA
            $ctaActionType = $request->input('cta_action_type', $post->cta_action_type);
            $ctaUrl        = $this->sanitizePublicUrl($request->input('cta_url', $post->cta_url), '/courses');
            $callToAction  = null;
            if ($ctaActionType && $ctaActionType !== 'NONE') {
                $callToAction = [
                    'actionType' => $ctaActionType,
                    'url'        => $ctaUrl,
                ];
            }

            // Offer
            $offerData = $post->offer;
            if ($topicType === 'OFFER') {
                $offerData = [
                    'couponCode'      => trim($request->input('coupon_code', $offerData['couponCode'] ?? '')),
                    'redeemOnlineUrl' => $ctaUrl ?: url('/courses'),
                    'termsConditions' => trim($request->input('terms_conditions', $offerData['termsConditions'] ?? '')),
                    'validFrom'       => $request->input('offer_valid_from', $offerData['validFrom'] ?? null),
                    'validTo'         => $request->input('offer_valid_to', $offerData['validTo'] ?? null),
                ];
            }

            // Event
            $eventData = $post->event;
            if ($topicType === 'EVENT') {
                $eventData = [
                    'title'    => trim($request->input('event_title', $eventData['title'] ?? 'Workshop / Event')),
                    'schedule' => [
                        'startDate' => $request->input('event_start_date', $eventData['schedule']['startDate'] ?? null),
                        'endDate'   => $request->input('event_end_date', $eventData['schedule']['endDate'] ?? null),
                    ],
                ];
            }

            $publishNow = $request->has('publish_now') || ($request->input('status') == 1);
            $status     = $publishNow ? 1 : 0;
            $state      = ($status == 1) ? 'LIVE' : 'DRAFT';

            // Ensure search_url is never null
            $searchUrl = $post->search_url;
            if (empty($searchUrl) || !str_contains($searchUrl, 'http')) {
                $searchUrl = $this->generateGoogleSearchUrl($post);
            }

            $post->topic_type      = $topicType;
            $post->summary         = $summary;
            $post->featured_image  = $featuredImage;
            if ($featuredImage) {
                $post->media = [['media_format' => 'PHOTO', 'google_url' => $featuredImage]];
            }
            $post->call_to_action  = $callToAction;
            $post->cta_action_type = $ctaActionType && $ctaActionType !== 'NONE' ? $ctaActionType : null;
            $post->cta_url         = $ctaUrl;
            $post->offer           = $offerData;
            $post->event           = $eventData;
            $post->search_url      = $searchUrl;
            $post->status          = $status;
            $post->state           = $state;
            $post->update_time     = Carbon::now();
            $post->save();

            $isGroup = $post->is_group && $post->places_count > 1;

            if ($publishNow) {
                $accessToken = $this->getAccessToken();

                // If this is a grouped post, publish across all target business places directly
                if ($isGroup) {
                    $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                    $msg = "Post proofread and successfully published live across all {$groupRes['total']} selected Google Business Profiles!";
                    if (!empty($accessToken)) {
                        if ($groupRes['google_count'] > 0) {
                            $msg .= " ({$groupRes['google_count']} posted directly to Google Business Profile!).";
                        }
                        if (!empty($groupRes['google_errors'])) {
                            $msg .= " Note: Some sync notices: " . implode('; ', array_slice($groupRes['google_errors'], 0, 2));
                        }
                    } else {
                        $msg .= " (Note: Google account is disconnected; posts were published on website portal with Google search links. Connect Google in top bar to sync directly to GBP).";
                    }

                    return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', $msg);
                }

                $googleNotice = '';
                if (!empty($accessToken)) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $googleNotice = ' and published live directly to Google Business Profile!';
                    } else {
                        $googleNotice = ' (Published to website portal; Google GBP notice: ' . ($gbpResult['error'] ?? 'API error') . ')';
                    }
                } else {
                    $googleNotice = ' (Published to website portal. Note: Google account is disconnected; connect Google in top bar to sync directly to GBP).';
                }

                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', "Post #{$post->id} has been proofread and published live{$googleNotice}");
            }

            $groupNote = $isGroup ? " for {$post->places_count} business places" : "";
            return redirect()->back()->with('message', "Post #{$post->id} proofread changes saved to Draft{$groupNote} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to update post: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle post status between Active / Draft
     */
    public function togglePostStatus(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }
            if (!$post) {
                $post = Post::withTrashed()->where('id', $id)->orWhere('post_id', $id)->orWhere('google_post_id', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->withErrors(['error' => "Post #{$id} was not found."]);
            }

            $newStatus = ($post->status == 1) ? 0 : 1;
            $newState  = ($newStatus == 1) ? 'LIVE' : 'DRAFT';
            $accessToken = $this->getAccessToken();

            // If draft group post being toggled to active, multi-publish to all selected places
            if ($post->status == 0 && $post->is_group && $post->places_count > 1) {
                $groupRes = $this->publishGroupedPostToGoogle($post, $accessToken);
                return redirect()->route('admin-gmb-posts', ['tab' => 'published'])->with('message', "Group post published live across all {$groupRes['total']} business places!");
            }

            $googleNotice = '';
            if ($newStatus == 1) {
                if (!empty($accessToken)) {
                    $gbpResult = $this->sendPostToGoogle($post, $accessToken);
                    if ($gbpResult['success']) {
                        $googleNotice = ' and published live to Google Business Profile!';
                    } else {
                        $googleNotice = ' (Published to portal; Google notice: ' . ($gbpResult['error'] ?? 'Notice') . ')';
                    }
                }
            }

            // Ensure search_url is never null
            if (empty($post->search_url) || !str_contains($post->search_url, 'http')) {
                $post->search_url = $this->generateGoogleSearchUrl($post);
            }

            $post->status = $newStatus;
            $post->state  = $newState;
            $post->update_time = Carbon::now();
            $post->save();

            $statusText = ($newStatus == 1) ? ('published (Live)' . $googleNotice) : 'moved to Draft';
            return redirect()->back()->with('message', "Post #{$post->id} has been {$statusText} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to toggle post status: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete a single post record and automatically delete from live Google Business Profile
     */
    public function deletePost(Request $request, $id)
    {
        try {
            $post = Post::find($id);
            if (!$post) {
                $post = Post::where('post_id', $id)->orWhere('google_post_id', $id)->orWhere('uuid', $id)->first();
            }

            if (!$post) {
                return redirect()->route('admin-gmb-posts')->with('message', "Post #{$id} already deleted or not found.");
            }

            $googleMsg = '';
            $isGooglePost = (!empty($post->name) && str_contains($post->name, 'localPosts'))
                || (!empty($post->google_post_id) && !str_starts_with($post->google_post_id, 'draft_'))
                || ($post->source === 'google')
                || ($post->is_google_synced);

            if ($isGooglePost) {
                $gRes = $this->deletePostFromGoogle($post);
                if ($gRes['success']) {
                    $googleMsg = ' and automatically deleted from live Google Business Profile.';
                } else {
                    $googleMsg = ' (Google deletion notice: ' . ($gRes['error'] ?? 'API notice') . ').';
                }
            }

            $post->delete();

            return redirect()->back()->with('message', "Post #{$id} has been deleted successfully{$googleMsg}");
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Unable to delete post: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete a single post directly from live Google Business Profile API v4
     */
    public function deletePostFromGoogle(Post $post, $accessToken = null)
    {
        $accessToken = $accessToken ?: $this->getAccessToken();
        if (empty($accessToken)) {
            return [
                'success' => false,
                'error'   => 'Google account is not connected.',
            ];
        }

        // Determine the Google resource name
        // Google expects: accounts/{accountId}/locations/{locationId}/localPosts/{localPostId}
        $resourceName = $post->name;

        if (empty($resourceName)) {
            $this->resolvePostLocationAndAccount($post);
            $googlePostId = $post->google_post_id ?: $post->post_id;

            if (!empty($post->account_id) && !empty($post->location_id) && !empty($googlePostId) && !str_starts_with($googlePostId, 'draft_')) {
                $resourceName = "accounts/{$post->account_id}/locations/{$post->location_id}/localPosts/{$googlePostId}";
            }
        }

        if (empty($resourceName) || str_starts_with($resourceName, 'draft_')) {
            return [
                'success' => false,
                'error'   => 'Post does not exist on Google Business Profile (draft or local only).',
            ];
        }

        $apiUrl = "https://mybusiness.googleapis.com/v4/" . ltrim($resourceName, '/');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        $data = json_decode($response, true) ?: [];

        // 200 OK means successfully deleted. 404 NOT_FOUND means it was already removed from Google.
        if ($httpCode === 200 || $httpCode === 404) {
            return [
                'success'   => true,
                'http_code' => $httpCode,
            ];
        }

        $errMsg = $this->parseGoogleErrorDetails($data, $curlErr, $httpCode);
        Log::warning("Google GBP LocalPost Delete Notice ({$apiUrl}): " . $response);

        return [
            'success'   => false,
            'http_code' => $httpCode,
            'error'     => $errMsg,
        ];
    }

    /**
     * Fetch all Google My Business (GBP) Local Posts for a single location using GBP API v4.
     */
    public function fetchPostsForLocation($accountId, $locationId, $accessToken)
    {
        $posts = [];
        $rawResponses = [];
        $nextPageToken = '';

        do {
            $url = "https://mybusiness.googleapis.com/v4/accounts/{$accountId}/locations/{$locationId}/localPosts?pageSize=100"
                 . ($nextPageToken ? '&pageToken=' . urlencode($nextPageToken) : '');

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            $data = json_decode($result, true) ?: [];

            $rawResponses[] = [
                'http_code'  => $httpCode,
                'url'        => $url,
                'response'   => $data,
                'curl_error' => $curlError ?: null,
            ];

            if ($httpCode !== 200) {
                Log::warning("GBP LocalPosts API HTTP {$httpCode} for Account {$accountId}, Location {$locationId}: " . substr($result, 0, 250));
                break;
            }

            if (!empty($data['localPosts'])) {
                foreach ($data['localPosts'] as $post) {
                    $mediaList = [];
                    if (!empty($post['media'])) {
                        foreach ($post['media'] as $m) {
                            $mediaList[] = [
                                'media_format' => $m['mediaFormat'] ?? 'PHOTO',
                                'google_url'   => $m['googleUrl'] ?? null,
                            ];
                        }
                    }

                    $posts[] = [
                        'post_id'        => basename($post['name'] ?? ''),
                        'name'           => $post['name'] ?? '',
                        'language_code'  => $post['languageCode'] ?? 'en',
                        'summary'        => $post['summary'] ?? '',
                        'topic_type'     => $post['topicType'] ?? 'STANDARD',
                        'state'          => $post['state'] ?? 'LIVE',
                        'create_time'    => $post['createTime'] ?? null,
                        'update_time'    => $post['updateTime'] ?? null,
                        'search_url'     => $post['searchUrl'] ?? null,
                        'call_to_action' => $post['callToAction'] ?? null,
                        'event'          => $post['event'] ?? null,
                        'offer'          => $post['offer'] ?? null,
                        'media'          => $mediaList,
                        'raw'            => $post,
                    ];
                }
            }

            $nextPageToken = $data['nextPageToken'] ?? '';
            if ($nextPageToken) {
                usleep(300000); // 300ms delay between pages
            }

        } while ($nextPageToken);

        return [
            'posts'         => $posts,
            'raw_responses' => $rawResponses,
        ];
    }

    /**
     * Save or update a single Google My Business Local Post with relation to Institute via place_id.
     */
    public function savePost($data, $placeId = null, $locationId = null)
    {
        $postId = $data['post_id'] ?? basename($data['name'] ?? '');
        if (empty($postId)) {
            return null;
        }

        $placeId = $placeId ?: ($data['place_id'] ?? null);

        // Resolve Institute via place_id
        $institute = null;
        if (!empty($placeId)) {
            $institute = Institute::where('place_id', $placeId)->first();
        }
        if (!$institute && !empty($data['centre'])) {
            $institute = Institute::where('name', 'like', '%' . $data['centre'] . '%')->first();
            if ($institute && empty($institute->place_id) && !empty($placeId)) {
                $institute->place_id = $placeId;
                $institute->save();
            }
        }

        $instituteId = $institute ? $institute->id : ($data['institute_id'] ?? null);

        // Parse timestamps
        $createTime = null;
        if (!empty($data['create_time'])) {
            try {
                $createTime = Carbon::parse($data['create_time']);
            } catch (\Exception $e) {
                $createTime = now();
            }
        }

        $updateTime = null;
        if (!empty($data['update_time'])) {
            try {
                $updateTime = Carbon::parse($data['update_time']);
            } catch (\Exception $e) {
                $updateTime = null;
            }
        }

        // Call to action
        $cta = $data['call_to_action'] ?? null;
        $ctaType = null;
        $ctaUrl = null;
        if (!empty($cta) && is_array($cta)) {
            $ctaType = $cta['actionType'] ?? null;
            $ctaUrl  = $cta['url'] ?? null;
        }

        // Featured image from media
        $media = $data['media'] ?? [];
        $featuredImage = null;
        if (!empty($media) && is_array($media) && count($media) > 0) {
            $featuredImage = $media[0]['google_url'] ?? null;
        }

        // Fallback search_url if Google API did not return one
        $searchUrl = $data['search_url'] ?? null;
        if (empty($searchUrl)) {
            $centreName = $institute ? $institute->name : ($data['centre'] ?? 'IDCM');
            if (!empty($placeId)) {
                $searchUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($centreName) . "&query_place_id=" . urlencode($placeId);
            } else {
                $searchUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($centreName);
            }
        }

        return Post::updateOrCreate(
            ['post_id' => $postId],
            [
                'google_post_id'  => $postId,
                'name'            => $data['name'] ?? null,
                'account_id'      => $data['account_id'] ?? null,
                'location_id'     => $locationId ?: ($data['location_id'] ?? null),
                'place_id'        => $placeId,
                'institute_id'    => $instituteId,
                'centre_title'    => $institute ? $institute->name : ($data['centre'] ?? null),
                'language_code'   => $data['language_code'] ?? 'en',
                'summary'         => $data['summary'] ?? '',
                'topic_type'      => $data['topic_type'] ?? 'STANDARD',
                'state'           => $data['state'] ?? 'LIVE',
                'search_url'      => $searchUrl,
                'call_to_action'  => $cta,
                'cta_action_type' => $ctaType,
                'cta_url'         => $ctaUrl,
                'event'           => $data['event'] ?? null,
                'offer'           => $data['offer'] ?? null,
                'media'           => $media,
                'featured_image'  => $featuredImage,
                'create_time'     => $createTime,
                'update_time'     => $updateTime,
                'raw'             => $data['raw'] ?? $data,
                'source'          => 'google',
                'status'          => 1,
            ]
        );
    }

    /**
     * Sync Google My Business (GBP) Local Posts same like reviews.
     * Inserts/updates posts into the posts table with relation to institutes via place_id.
     */
    public function syncPosts(Request $request)
    {
        $accessToken = $request->input('access_token') ?: $this->getAccessToken();
        $locations = $this->getLocations($request->boolean('fresh'));

        if (empty($accessToken)) {
            $response = [
                'status'          => 'error',
                'message'         => 'Not authenticated with Google. Access token is missing or expired.',
                'auth_url'        => route('admin-google-auth'),
                'total_locations' => count($locations),
                'hint'            => 'Authenticate via /administrator/reviews/auth, or pass ?access_token=YOUR_TOKEN as a query parameter.',
            ];
            dd($response);
        }

        $filterAccountId  = $request->input('account_id');
        $filterLocationId = $request->input('location_id') ?: $request->route('locationId');

        if ($filterAccountId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['account_id'] == $filterAccountId));
        }
        if ($filterLocationId) {
            $locations = array_values(array_filter($locations, fn($l) => $l['location_id'] == $filterLocationId));
        }

        $offset = (int)$request->input('offset', 0);
        $limit  = (int)$request->input('limit', 0);

        $locationsToProcess = ($limit > 0) ? array_slice($locations, $offset, $limit) : $locations;

        $totalLocations     = count($locations);
        $processedLocations = 0;
        $allPosts           = [];
        $savedPostCount     = 0;
        $locationsSummary   = [];
        $rawResponses       = [];
        $errors             = [];

        foreach ($locationsToProcess as $loc) {
            $accId = $loc['account_id'];
            $locId = $loc['location_id'];
            $centreTitle = $loc['centre'] ?? 'Unknown Centre';

            try {
                $fetchResult = $this->fetchPostsForLocation($accId, $locId, $accessToken);
                $posts = $fetchResult['posts'];
                $postCount = count($posts);

                if (!empty($fetchResult['raw_responses'])) {
                    $rawResponses[$locId] = $fetchResult['raw_responses'];
                }

                foreach ($posts as &$post) {
                    $post['account_id']  = $accId;
                    $post['location_id'] = $locId;
                    $post['centre']      = $centreTitle;
                    $post['place_id']    = $loc['place_id'] ?? null;

                    // Insert or update into Post model with relation to Institute via place_id
                    try {
                        $savedPost = $this->savePost($post, $loc['place_id'] ?? null, $locId);
                        if ($savedPost) {
                            $savedPostCount++;
                            $post['saved_post_id']        = $savedPost->id;
                            $post['matched_institute_id'] = $savedPost->institute_id;
                        }
                    } catch (\Exception $e) {
                        Log::warning("Could not persist GMB Post {$post['post_id']}: " . $e->getMessage());
                    }

                    $allPosts[] = $post;
                }
                unset($post);

                $locationsSummary[] = [
                    'account_id'  => $accId,
                    'location_id' => $locId,
                    'centre'      => $centreTitle,
                    'place_id'    => $loc['place_id'] ?? null,
                    'posts_count' => $postCount,
                ];

                $processedLocations++;
            } catch (\Exception $e) {
                Log::error("Error syncing GBP posts for Account {$accId}, Location {$locId}: " . $e->getMessage());
                $errors[] = [
                    'account_id'  => $accId,
                    'location_id' => $locId,
                    'centre'      => $centreTitle,
                    'error'       => $e->getMessage(),
                ];
            }

            usleep(200000); // 200ms delay between locations
        }

        $response = [
            'status'              => empty($errors) ? 'success' : 'partial_success',
            'message'             => "Fetched " . count($allPosts) . " GMB posts across {$processedLocations} locations. Inserted/Updated: {$savedPostCount}.",
            'total_locations'     => $totalLocations,
            'processed_locations' => $processedLocations,
            'total_posts_found'   => count($allPosts),
            'total_posts_saved'   => $savedPostCount,
            'filters_applied'     => [
                'account_id'  => $filterAccountId,
                'location_id' => $filterLocationId,
                'offset'      => $offset,
                'limit'       => $limit,
            ],
            'posts'               => $allPosts,
            'locations_summary'   => $locationsSummary,
            'raw_responses'       => $rawResponses,
            'errors'              => $errors,
        ];

        if ($request->has('dd') || $request->has('debug')) {
            dd($response);
        }

        return redirect()->route('admin-gmb-posts')->with('message', "Fetched " . count($allPosts) . " GMB posts across {$processedLocations} locations. Inserted/Updated: {$savedPostCount}.");
    }

    /**
     * Admin Google My Business (GMB) Posts Dashboard & Listing alias
     */
    public function adminGmbPosts(Request $request)
    {
        return $this->index($request);
    }

    public function bulkPostOnGoogle(Request $request)
    {

    }
}
