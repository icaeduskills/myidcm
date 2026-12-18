<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FaqCategory;

class FaqCategoryController extends Controller
{
    public function index(){
        try {
            $all_categories = FaqCategory::all();
            return view('administrator.faq-categories.index', compact('all_categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function add(){
        try {
            return view('administrator.faq-categories.add');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function show($uuid){
        try {
            $all_categories = FaqCategory::all();
            $category = FaqCategory::where('uuid', $uuid)->first();
            return view('administrator.faq-categories.show', compact('category','all_categories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function create(Request $request){
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);
            if(!FaqCategory::create($data)){
                return redirect()->back()->withErrors(['error' => 'Failed to create new record!']);
            }
            return redirect()->back()->with('message', 'New record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function update(Request $request){
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:faq_categories,uuid',
            ]);
            $category = FaqCategory::where('uuid', $data['uuid'])->first();
            if ($category) {
                $category->update($data);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function delete(Request $request){
        $request->validate([
            'uuid' => 'required|exists:faq_categories,uuid',
        ]);
        $category = FaqCategory::where('uuid', $request->input('uuid'))->first();
        if (!$category->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record');
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }
    public function trash(){
        try {
            $trashedCategories = FaqCategory::onlyTrashed()->get();
            return view('administrator.faq-categories.trash', compact('trashedCategories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function restore(Request $request){
        $request->validate([
            'uuid' => 'required|exists:faq_categories,uuid',
        ]);
        $category = FaqCategory::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($category) {
            $category->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }
    public function restoreAll(){
        try {
            $trashedCategories = FaqCategory::onlyTrashed()->get();
            foreach ($trashedCategories as $category) {
                $category->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
