<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\FaqCategory;

class FaqController extends Controller
{
    public function index()
    {
        try {
            $faqs = Faq::all();
            return view('administrator.faqs.index', compact('faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function trash()
    {
        try {
            $faqs = Faq::onlyTrashed()->get();
            return view('administrator.faqs.trash', compact('faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function add()
    {
        $listCategory = FaqCategory::all();
        return view('administrator.faqs.add', compact('listCategory'));
    }
    public function show($uuid)
    {
        try {
            $faq = Faq::where('uuid', $uuid)->first();
            $listCategory = FaqCategory::all();
            return view('administrator.faqs.show', compact('faq', 'listCategory'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'question' => 'required',
                'answer' => 'required',
                'category_id' => 'required',
                'status' => 'required',
            ]);

            if (!Faq::create($data)) {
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
                'question' => 'required',
                'answer' => 'required',
                'category_id' => 'required',
                'status' => 'required',
                'uuid' => 'required|exists:faqs,uuid',
            ]);

            $faq = Faq::where('uuid', $data['uuid'])->first();
            if (!$faq->update($data)) {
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
                'uuid' => 'required|exists:faqs,uuid',
            ]);
            $faq = Faq::where('uuid', $request->input('uuid'))->first();
            if (!$faq->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:faqs,uuid',
        ]);
        $faq = Faq::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$faq->restore()) {
            return redirect()->back()->withErrors(['error' => 'Failed to restore record']);
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedFaqs = Faq::onlyTrashed()->get();
            foreach ($trashedFaqs as $faq) {
                $faq->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
