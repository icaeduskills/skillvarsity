<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Semester;

class SemesterController extends Controller
{
    //
    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'name' => 'required|string|max:255',
                'duration' => 'required|string|max:255',
                'subjects' => 'required',
            ]);


            if (isset($data['subjects']) && $data['subjects'] != '') {
                $data['subjects'] = json_encode($data['subjects']);
            }

            if (!Semester::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to add record']);
            }

            return redirect()->back()->with('message', 'Semester added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function update(Request $request)
    {
        try {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'name' => 'required|string|max:255',
                'duration' => 'required|string|max:255',
                'uuid' => 'required|exists:semesters,uuid',
            ]);

            $semester = Semester::where('uuid', $request->input('uuid'))->first();
            if (!$semester->update($request->all())) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record']);
            }
            return redirect()->back()->with('message', 'Semester updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:semesters,uuid',
            ]);
            $semester = Semester::where('uuid', $request->input('uuid'))->first();
            if (!$semester->delete()) {
                return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
            }
            return redirect()->back()->with('message', 'Semester deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
