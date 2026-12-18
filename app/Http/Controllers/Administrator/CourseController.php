<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Semester;
use App\Models\FaqCategory;

class CourseController extends Controller
{
    public function index()
    {
        try {
            $all_courses = Course::all();
            return view('administrator.courses.index', compact('all_courses'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        try {
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.courses.add', compact('faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function show($uuid, Request $request)
    {
        try {
            $course = Course::where('uuid', $uuid)->first();
            if ($course) {
                $course->subjects = json_decode($course->subjects);
                $course->faqs = json_decode($course->faqs);
            }
            $faqs = FaqCategory::where('status', '1')->get();

            $semister = $request->query('sem') ?? null;
            if ($semister) {
                $semister = Semester::where('uuid', $semister)->first();
            }
            return view('administrator.courses.show', compact('course', 'faqs', 'semister'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
            ]);

            if (isset($data['subjects']) && $data['subjects'] != '') {
                $data['subjects'] = json_encode($data['subjects']);
            }
            if (isset($data['faqs']) && $data['faqs'] != '') {
                $data['faqs'] = json_encode($data['faqs']);
            }

            if (!Course::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record');
            }
            return redirect()->back()->with('message', 'New record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
            return response()->json(['message' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'uuid' => 'required|exists:courses,uuid',
            ]);

            if (isset($data['subjects']) && $data['subjects'] != '') {
                $data['subjects'] = json_encode($data['subjects']);
            }
            if (isset($data['faqs']) && $data['faqs'] != '') {
                $data['faqs'] = json_encode($data['faqs']);
            }

            $course = Course::where('uuid', $data['uuid'])->first();
            if ($course) {
                $course->update($data);
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            return view('administrator.courses.trash', compact('trashedCourses'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
        ]);
        $course = Course::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($course) {
            $course->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            foreach ($trashedCourses as $course) {
                $course->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
