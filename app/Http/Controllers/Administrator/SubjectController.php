<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        try {
            $subjects = Subject::all();
            return view('administrator.subjects.index', compact('subjects'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function add()
    {
        try {
            return view('administrator.subjects.add');
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function show($uuid)
    {
        try {
            $subject = Subject::where('uuid', $uuid)->first();
            $subjects = Subject::all();

            return view('administrator.subjects.show', compact('subject', 'subjects'));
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

            if (!Subject::create($data)) {
                return redirect()->back()->with('error', 'Failed to create record!');
            }
            return redirect()->back()->with('message', 'Subject created successfully!');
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
                'uuid' => 'required|exists:subjects,uuid',
            ]);

            $subject = Subject::where('uuid', $data['uuid'])->first();
            if (!$subject->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Subject updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:subjects,uuid',
            ]);
            $subject = Subject::where('uuid', $request->input('uuid'))->first();
            if (!$subject->delete()) {
                return redirect()->back()->with('error', 'Failed to delete record!');
            }
            return redirect()->back()->with('message', 'Subject deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $subjects = Subject::onlyTrashed()->get();
            return view('administrator.subjects.trash', compact('subjects'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:subjects,uuid',
        ]);
        $subject = Subject::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$subject->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record!');
        }
        return redirect()->back()->with('message', 'Subject restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedSubjects = Subject::onlyTrashed()->get();
            foreach ($trashedSubjects as $subject) {
                $subject->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
