<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FaqCategory;

class FaqCategoryController extends Controller
{
    //
    public function index()
    {
        try {

            $faqCategory = FaqCategory::all();
            return view('administrator.faq-categories.index', compact('faqCategory'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        return view('administrator.faq-categories.add');
    }

    public function show($uuid)
    {
        try {
            $faqCategory = FaqCategory::where('uuid', $uuid)->first();
            $listCategory = FaqCategory::all();
            return view('administrator.faq-categories.show', compact('faqCategory', 'listCategory'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'description' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);

            if (!FaqCategory::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record']);
            }
            return redirect()->back()->with('message', 'New record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'description' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
                'uuid' => 'required|exists:faq_categories,uuid',
            ]);

            $faqCategory = FaqCategory::where('uuid', $data['uuid'])->first();
            if (!$faqCategory->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record']);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:faq_categories,uuid',
            ]);
            $faqCategory = FaqCategory::where('uuid', $request->input('uuid'))->first();
            if (!$faqCategory->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $faqCategories = FaqCategory::onlyTrashed()->get();
            return view('administrator.faq-categories.trash', compact('faqCategories'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:faq_categories,uuid',
        ]);
        $faqCategory = FaqCategory::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$faqCategory->restore()) {
            return redirect()->back()->withErrors(['error' => 'Failed to restore record']);
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedFaqCategories = FaqCategory::onlyTrashed()->get();
            foreach ($trashedFaqCategories as $faqCategory) {
                $faqCategory->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
