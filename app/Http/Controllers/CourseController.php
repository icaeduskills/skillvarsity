<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\University;

class CourseController extends Controller
{
    //
    
    public function view($slug)
    {
        try {
            
            $contentMain = Course::where('slug', $slug)->first();
            $template = 'old';
            if($contentMain->template){
                $template = $contentMain->template;
            }
           // Filter universities that contain this specific course ID
            $courseUniversities = University::where('status', '1')
            ->whereJsonContains('courses', (string) $contentMain->id)
            ->get();

            
            return view('course.'.$template,compact('contentMain','courseUniversities'));
        } catch(\Illuminate\Database\QueryException $e){
            
        }
    }
}
