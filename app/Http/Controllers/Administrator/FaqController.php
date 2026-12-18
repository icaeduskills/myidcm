<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    //
    public function index()
    {
        try {
            $faqs = Faq::all();
            return view('administrator.faqs.index',compact('faqs'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }        
    }

    public function add() {
        try {
            $categories = FaqCategory::all();
            return view('administrator.faqs.add',compact('categories'));
        } catch(\Illuminate\Database\QueryException $e){
           return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
        
    }

    public function show($uuid)
    {
        try {
            $faq = Faq::where('uuid', $uuid)->first();
            $categories = FaqCategory::all();
            return view('administrator.faqs.show',compact('faq','categories'));
        } catch(\Illuminate\Database\QueryException $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }        
    }

    public function create(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'question' => 'required',
                'answer' => 'required',
            ]);
            $data['category_id'] = $request->category_id ? json_encode($request->category_id) : null;

            if(!Faq::create($data)){
                return redirect()->back()->withErrors(['error' => 'Failed to create FAQ']);
            }
            return redirect()->back()->with('message', 'Faq Created successfully!');
        } catch(\Illuminate\Database\QueryException $e){
           return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request) {
        try {
            $data = $request->all();
            $validatedData = $request->validate([
                'question' => 'required',
                'answer' => 'required',
                'uuid' => 'required|exists:faqs,uuid',
            ]);
           
            $faq = Faq::where('uuid', $data['uuid'])->first();
            $data['category_id'] = $request->category_id ? json_encode($request->category_id) : null;
            if(!$faq->update($data)){
                return redirect()->back()->withErrors(['error' => 'Failed to update FAQ']);
            }
            return redirect()->back()->with('message', 'Faq Updated successfully!');
        } catch(\Illuminate\Database\QueryException $e){
           return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:faqs,uuid',
        ]);
        $faq = Faq::where('uuid', $request->input('uuid'))->first();
        $faq->delete();
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $faqs = Faq::onlyTrashed()->get();
            return view('administrator.faqs.trash', compact('faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:faqs,uuid',
        ]);
        $faq = Faq::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$faq->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Faq restored successfully!');
    }

    public function restoreAll(){
        try {
            $faqs = Faq::onlyTrashed()->get();
            foreach ($faqs as $faq) {
                $faq->restore();
            }
            return redirect()->back()->with('message', 'All Faqs restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }   
  
}
