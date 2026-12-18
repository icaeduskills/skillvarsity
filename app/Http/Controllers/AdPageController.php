<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdPage;
use App\Models\University;
use App\Models\Contact;

class AdPageController extends Controller
{
    public function index($slug,Request $request)
    {
        try {

            $contentMain = AdPage::where('slug', $slug)->first();
            if(!$contentMain) {
                abort('404');
            }

            $universityName = '';
            if($contentMain->university_id != null){
                $university = University::find($contentMain->university_id);
                $universityName = $university->name;
            }
            return view("ad-page.".$contentMain->template,compact('contentMain','universityName'));
            
        } catch(\Illuminate\Database\QueryException $e){
            //throw $th;
        }
    }

}
