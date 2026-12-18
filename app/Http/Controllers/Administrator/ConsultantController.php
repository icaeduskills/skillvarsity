<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consultant;
use App\Models\University;
class ConsultantController extends Controller
{
    public function index()
    {
        $consultants = Consultant::all();
        return view('administrator.consultants.index', compact('consultants'));
    }

    public function trash()
    {
        $consultants = Consultant::onlyTrashed()->get();
        return view('administrator.consultants.trash', compact('consultants'));
    }

    public function add()
    {
        $allUniversity = University::orderBy('name', 'asc')->get();
        return view('administrator.consultants.add', compact('allUniversity'));
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                'email' => ['required', 'email:rfc,dns', 'unique:consultants,email'],
                'phone' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:consultants,phone'],
                'designation' => 'required',
                'status' => 'required',
            ]);

            if (!Consultant::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record']);
            }
            return redirect()->route('admin-consultants')->with('success', 'Consultant created successfully');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($uuid)
    {
        $consultant = Consultant::where('uuid', $uuid)->first();
        $allUniversity = University::orderBy('name', 'asc')->get();
        return view('administrator.consultants.show', compact('consultant', 'allUniversity'));
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $request->validate([
            'name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
            'email' => ['required', 'email:rfc,dns'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'designation' => 'required',
            'status' => 'required',
            'uuid' => 'required|exists:consultants,uuid',
        ]);

        $consultant = Consultant::where('uuid', $data['uuid'])->first();
        if (!$consultant->update($data)) {
            return redirect()->back()->withErrors(['error' => 'Failed to update record']);
        }
        return redirect()->back()->with('message', 'Record updated successfully!');
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:consultants,uuid',
        ]);
        $consultant = Consultant::where('uuid', $request->uuid)->first();
        if (!$consultant->delete()) {
            return redirect()->back()->withErrors(['error' => 'Failed to delete record']);
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:consultants,uuid',
        ]);
        $consultant = Consultant::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$consultant->restore()) {
            return redirect()->back()->withErrors(['error' => 'Failed to restore record']);
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        Consultant::onlyTrashed()->restore();
        return redirect()->route('admin-consultants')->with('success', 'All consultants restored successfully');
    }
}
