<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdPage;
use App\Models\University;
use App\Models\Course;
use App\Models\FaqCategory;

class AdPageController extends Controller
{
    public function index()
    {
        try {
            $adPages = AdPage::all();

            return view('administrator.adPages.index', compact('adPages'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $universities = University::all();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.adPages.add', compact('universities', 'courses', 'faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        try {
            $courses = Course::all();
            $universities = University::all();
            $adPage = AdPage::where('uuid', $uuid)->first();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.adPages.show', compact('adPage', 'universities', 'courses', 'faqs'));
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
            ]);

            if (isset($data['course_id']) && $data['course_id'] != '') {
                $data['course_id'] = json_encode($data['course_id']);
            }
            if (isset($data['faqs']) && $data['faqs'] != '') {
                $data['faqs'] = json_encode($data['faqs']);
            }
            if (!AdPage::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record');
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
                'uuid' => 'required|exists:adpages,uuid',
            ]);

            $adPage = AdPage::where('uuid', $data['uuid'])->first();
            if ($adPage) {
                $adPage->update($data);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $adPage = AdPage::where('uuid', $request->input('uuid'))->first();
        $adPage->delete();
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $adPages = AdPage::onlyTrashed()->get();
            return view('administrator.adPages.trash', compact('adPages'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $adPage = AdPage::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$adPage->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Ad Page restored successfully!');
    }
}
