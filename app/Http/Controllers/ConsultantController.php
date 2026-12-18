<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use App\Models\University;
use App\Models\Course;
use App\Models\Consultant;
use App\Models\Lead;

class ConsultantController extends Controller
{
    use afterLeadSubmit;
    public function view($code)
    {
        try {
            $contentMain = Consultant::where('code', $code)->first();
            return view('consultant.view', compact('contentMain', 'code'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function getCourseByUniversity(Request $request)
    {
        try {
            $data = $request->all();
            $html = '<option value="">Select course</option>';
            if (!$data['id']) {
                return response()->json($html);
            }
            $university = University::select('courses')->where('id', $data['id'])->first();
            $course_ids = $university->courses;
            $courses = Course::whereIn('id', json_decode($course_ids))->get();

            foreach ($courses as $course) {
                $html .= '<option value="' . $course->display_name . '">' . $course->name . '</option>';
            }
            return response()->json($html);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Error getting courses']);
        }
    }

    public function saveConsultantLead(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    "email" => ['required', 'email:rfc,dns'],
                    'pincode' => ['required', 'max:6', 'regex:/^[1-9][0-9]{5}$/'],
                    'university' => ['required'],
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'pincode' => 'Enter your Pincode properly',
                    'university' => 'Select your university properly',
                ]
            );
            $name = explode(' ', $data['full_name']);
            $data['first_name'] = current($name);
            $data['last_name'] = end($name);
            $university = getUniversity('id', $data['university']);
            $data['university'] = $university->name;
            $data['city'] = getCityById($university->city)->name;
            $data['state'] = getStateById($university->state)->name;
            $data['zone'] = ucfirst($university->zone);
            $course = Course::where('name', $data['course'])->first();
            $data['grp'] = $course->grp;
            if (!$lead = Lead::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Error saving lead']);
            }
            $crm = $this->consultantLeadCapture($lead);
            $meritto_response = null;
            $edmission_response = null;
            $responseMsg = '';
            if($university->id == 9){
                $meritto_response = $this->consultantLeadCaptureMerrito($lead);
            }
            if($university->id == 15){
                $edmission_response = $this->consultantLeadCaptureEdmissioncrm($lead);
                $responseMsg = ($edmission_response)?'Lead has been created successfully':'This Lead is already exists';
            }
            $lead->crm_status = ($crm['result'] == "Success") ? '1' : '0';
            $lead->crm_response = json_encode($crm);
            $lead->save();
            return redirect()->back()->with('message', $responseMsg);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => 'Error saving lead']);
        }
    }
}