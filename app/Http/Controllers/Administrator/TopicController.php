<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Topic;

class TopicController extends Controller
{
    //
    public function index()
    {

        try {
            $topics = Topic::all();
            return view('administrator.topics.index', compact('topics'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.topics.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function show($uuid)
    {
        try {
            $topic = Topic::where('uuid', $uuid)->first();
            return view('administrator.topics.show', compact('topic'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'duration' => 'required',
                'subject_id' => 'required',
                'status' => 'required',
            ]);

            if (!Topic::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record');
            }

            return redirect()->back()->with('message', 'Record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate(
                [
                    'name' => 'required',
                    'duration' => 'required',
                    'subject_id' => 'required',
                    'status' => 'required',
                    'uuid' => 'required|exists:topics,uuid',
                ],
                [
                    'uuid' => 'invalid token',
                ]
            );

            $topic = Topic::where('uuid', $data['uuid'])->first();
            if (!$topic->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function trash()
    {
        try {
            $topics = Topic::onlyTrashed()->get();
            return view('administrator.topics.trash', compact('topics'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:topics,uuid',
        ]);
        $topic = Topic::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($topic) {
            $topic->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $topics = Topic::onlyTrashed()->get();
            foreach ($topics as $topic) {
                $topic->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
