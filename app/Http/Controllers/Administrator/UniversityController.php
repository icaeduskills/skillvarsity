<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\University;
use App\Models\State;
use App\Models\City;
use App\Models\Course;
use App\Models\FaqCategory;
class UniversityController extends Controller
{

    public $_statusOK = 200;
    public $_statusErr = 500;

    public function index()
    {
        try {
            $allUniversities = University::all();
            return view('administrator.universities.index', compact('allUniversities'));

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function add()
    {
        $states = State::all();
        $courses = Course::all();
        $faqs = FaqCategory::where('status', '1')->get();
        return view('administrator.universities.add', compact('states', 'courses', 'faqs'));
    }

    public function show($uuid)
    {
        try {
            $university = University::where('uuid', $uuid)->first();
            $university->courses = json_decode($university->courses);
            $courses = Course::all();
            $states = State::all();
            $cities = City::where('state_id', $university->state)->orderBy('name', 'asc')->get();
            $faqs = FaqCategory::where('status', '1')->get();
            return view('administrator.universities.show', compact('university', 'states', 'cities', 'courses', 'faqs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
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

            $data['courses'] = isset($data['courses']) ? json_encode($data['courses']) : null;
            if (!University::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create university']);
            }
            return redirect()->back()->with('message', 'University created successfully!');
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
                'slug' => 'required',
                'uuid' => 'required|exists:universities,uuid',
            ]);

            $data['courses'] = isset($data['courses']) ? json_encode($data['courses']) : null;
            $data['faqs'] = isset($data['faqs']) ? json_encode($data['faqs']) : null;
            $university = University::where('uuid', $data['uuid'])->first();

            if (!$university->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update university']);
            }

            return redirect()->back()->with('message', 'University updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:universities,uuid',
            ]);
            $university = University::where('uuid', $request->input('uuid'))->first();
            if (!$university->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Page deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $trashUniversities = University::onlyTrashed()->get();
            return view('administrator.universities.trash', compact('trashUniversities'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:universities,uuid',
        ]);
        $university = University::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$university->restore()) {
            return redirect()->back()->withErrors(['error' => 'Failed to restore record']);
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedUniversities = University::onlyTrashed()->get();
            foreach ($trashedUniversities as $university) {
                $university->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getCitiesByStateId(Request $request)
    {
        try {
            $data = $request->all();
            $cities = City::where('state_id', $data['state_id'])->orderBy('name', 'asc')->get();
            return response()->json($cities, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
