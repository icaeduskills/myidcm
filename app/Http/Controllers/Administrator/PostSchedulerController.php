<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PostScheduler;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PostSchedulerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $status = $request->query('status');
            $query = PostScheduler::latest();

            if ($status && in_array(strtolower($status), ['pending', 'scheduled', 'published', 'failed'])) {
                $query->where('status', strtolower($status));
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('topic', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('primary_keyword', 'like', "%{$search}%")
                      ->orWhere('type', 'like', "%{$search}%");
                });
            }

            $postSchedulers = $query->get();

            $stats = [
                'total'     => PostScheduler::count(),
                'pending'   => PostScheduler::where('status', 'pending')->count(),
                'scheduled' => PostScheduler::where('status', 'scheduled')->count(),
                'published' => PostScheduler::where('status', 'published')->count(),
                'failed'    => PostScheduler::where('status', 'failed')->count(),
                'trashed'   => PostScheduler::onlyTrashed()->count(),
            ];

            return view('administrator.post-schedulers.index', compact('postSchedulers', 'stats', 'status'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        return view('administrator.post-schedulers.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        $request->validate([
            'topic'             => 'required|string|max:255',
            'type'              => 'nullable|string|max:100',
            'category'          => 'nullable|string|max:100',
            'url'               => 'nullable|string|max:255',
            'image_type'        => 'nullable|in:single,carasol',
            'image_count'       => 'nullable|string|max:50',
            'primary_keyword'   => 'nullable|string|max:255',
            'secondary_keyword' => 'nullable|string|max:255',
            'final_prompt'      => 'nullable|string',
            'instruction'       => 'nullable|string',
            'audience'          => 'nullable|string',
            'hashtags'          => 'nullable|string',
            'pain_points'       => 'nullable|string',
            'competitor_url'    => 'nullable|string|max:255',
            'schedule_date'     => 'nullable|date',
            'status'            => 'nullable|in:pending,scheduled,published,failed',
        ]);

        try {
            $data = $request->except(['_token']);
            $data['status'] = $request->input('status', 'pending');
            $data['image_type'] = $request->input('image_type', 'single');

            if ($request->filled('settings_raw')) {
                $decoded = json_decode($request->input('settings_raw'), true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data['settings'] = $decoded;
                }
            }

            $created = PostScheduler::create($data);

            if (!$created) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Failed to create Post Scheduler record!']);
            }

            return redirect()->route('admin-post-schedulers')->with('message', 'Post Scheduler created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display or edit the specified resource.
     */
    public function show($uuid)
    {
        try {
            $postScheduler = PostScheduler::where('uuid', $uuid)->firstOrFail();
            return view('administrator.post-schedulers.show', compact('postScheduler'));
        } catch (\Exception $e) {
            return redirect()->route('admin-post-schedulers')->withErrors(['error' => 'Post Scheduler not found!']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'uuid'              => 'required|exists:post_schedulers,uuid',
            'topic'             => 'required|string|max:255',
            'type'              => 'nullable|string|max:100',
            'category'          => 'nullable|string|max:100',
            'url'               => 'nullable|string|max:255',
            'image_type'        => 'nullable|in:single,carasol',
            'image_count'       => 'nullable|string|max:50',
            'primary_keyword'   => 'nullable|string|max:255',
            'secondary_keyword' => 'nullable|string|max:255',
            'final_prompt'      => 'nullable|string',
            'instruction'       => 'nullable|string',
            'audience'          => 'nullable|string',
            'hashtags'          => 'nullable|string',
            'pain_points'       => 'nullable|string',
            'competitor_url'    => 'nullable|string|max:255',
            'schedule_date'     => 'nullable|date',
            'status'            => 'nullable|in:pending,scheduled,published,failed',
        ]);

        try {
            $postScheduler = PostScheduler::where('uuid', $request->input('uuid'))->firstOrFail();
            $data = $request->except(['_token', '_method']);

            if ($request->filled('settings_raw')) {
                $decoded = json_decode($request->input('settings_raw'), true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data['settings'] = $decoded;
                }
            }

            if (!$postScheduler->update($data)) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Failed to update record!']);
            }

            return redirect()->route('admin-post-schedulers')->with('message', 'Post Scheduler updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:post_schedulers,uuid',
        ]);

        try {
            $postScheduler = PostScheduler::where('uuid', $request->input('uuid'))->firstOrFail();
            if (!$postScheduler->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record!']);
            }
            return redirect()->back()->with('message', 'Post Scheduler moved to trash successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display a listing of trashed resources.
     */
    public function trash()
    {
        try {
            $postSchedulers = PostScheduler::onlyTrashed()->latest()->get();
            return view('administrator.post-schedulers.trash', compact('postSchedulers'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Restore the specified resource from trash.
     */
    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required',
        ]);

        try {
            $postScheduler = PostScheduler::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            $postScheduler->restore();
            return redirect()->back()->with('message', 'Post Scheduler restored successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Permanently delete the specified resource.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'uuid' => 'required',
        ]);

        try {
            $postScheduler = PostScheduler::onlyTrashed()->where('uuid', $request->input('uuid'))->firstOrFail();
            $postScheduler->forceDelete();
            return redirect()->back()->with('message', 'Post Scheduler permanently deleted!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
