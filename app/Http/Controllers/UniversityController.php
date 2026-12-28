<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UniversityController extends Controller
{
    //
    public function view($slug)
    {
        try {
            $contentMain = University::where('slug', $slug)->first();
            $universityName = $contentMain->name;
            $courses = json_decode($contentMain->courses);
            $universityCourses = Course::whereIn('id',$courses)->get();
            $directoryPath = public_path('university/'.$contentMain->slug.'/gallery');
            $galleryImg = [];
            if (File::isDirectory($directoryPath)) {
                $folders = File::directories($directoryPath);
                foreach($folders as $folder) {
                    $basename = basename($folder);
                    $folderName = ucwords(implode(" ", explode('-',$basename)));
                    $files = File::files($folder);
                    $fileNames = [];
                    foreach($files as $file) {
                        $fileNames[] = $contentMain->slug.'/gallery/'.$basename.'/'.pathinfo($file, PATHINFO_FILENAME).'.'.pathinfo($file, PATHINFO_EXTENSION);
                    }
                    $galleryImg[$basename]['name'] = $folderName;
                    $galleryImg[$basename]['images'] = $fileNames;
                }
            }
            $template = ($contentMain->university_template)?$contentMain->university_template:'old';
            return view('university.'.$template,compact('contentMain','universityName','universityCourses','galleryImg'));
        } catch(\Illuminate\Database\QueryException $e){
            
        }
    }
}