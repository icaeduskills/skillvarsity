<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\Course;
use App\Models\Recruiter;
class TestimonialController extends Controller
{
    //
    public function index()
    {
        try {
            $testimonials = Testimonial::all();
            return view('administrator.testimonials.index', compact('testimonials'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function trash()
    {
        try {
            $testimonials = Testimonial::onlyTrashed()->get();
            return view('administrator.testimonials.trash', compact('testimonials'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        try {

            $courses = Course::all();
            $recruiters = Recruiter::all();
            return view('administrator.testimonials.add', compact('courses', 'recruiters'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show($uuid)
    {
        try {
            $testimonial = Testimonial::where('uuid', $uuid)->first();
            $courses = Course::all();
            $recruiters = Recruiter::all();
            return view('administrator.testimonials.show', compact('testimonial', 'courses', 'recruiters'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'comment' => 'required',
                'course_id' => 'required',
            ]);
            if (!Testimonial::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create new record']);
            }
            return redirect()->back()->with('message', 'Testimonial created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'comment' => 'required',
                'course_id' => 'required',
                'uuid' => 'required|exists:testimonials,uuid',
            ]);
            $testimonial = Testimonial::where('uuid', $data['uuid'])->first();
            if (!$testimonial->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record']);
            }
            return redirect()->back()->with('message', 'Testimonial updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:testimonials,uuid',
            ]);
            $testimonial = Testimonial::where('uuid', $request->input('uuid'))->first();
            if (!$testimonial->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
            }
            return redirect()->back()->with('message', 'Testimonial deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:testimonials,uuid',
            ]);
            $testimonial = Testimonial::where('uuid', $request->input('uuid'))->first();
            if ($testimonial) {
                $testimonial->restore();
            }
            return redirect()->back()->with('message', 'Record restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreAll(Request $request)
    {
        try {
            $testimonials = Testimonial::onlyTrashed()->get();
            if (!$testimonials->restore()) {
                return redirect()->back()->withErrors(['error' => 'Failed to restore all records']);
            }
            return redirect()->back()->with('message', 'All testimonials restored successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
