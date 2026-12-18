<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\App;
use App\Trait\afterLeadSubmit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    use afterLeadSubmit;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function primaryMenu()
    {
        $primaryMenu = App::make('primaryMenu');
        return response()->json($primaryMenu, $this->_statusOK);
    }

    public function footerMenu()
    {
        $footerMenu = App::make('footerMenu');
        return response()->json($footerMenu, $this->_statusOK);
    }

    public function universities()
    {
        $categories = App::make('universities');
        return response()->json($categories, $this->_statusOK);
    }

    public function courses()
    {
        $courses = App::make('courses');
        return response()->json($courses, $this->_statusOK);
    }

    public function setting($key)
    {
        $setting = get_theme_setting($key);
        return response()->json($setting, $this->_statusOK);
    }

    public function vguFormSubmit(Request $request)
    {
        try{
            $request->validate([
                'name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                'email' => ['required', 'email:rfc,dns'],
                'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                'state' => 'required',
                'city' => 'required',
                'program_level' => 'required',
                'program' => 'required',
            ]);
            $data = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'mobile' => $request->input('mobile'),
                'state' => $request->input('state'),
                'city' => $request->input('city'),
                'program_level' => $request->input('program_level'),
                'program' => $request->input('program'),
                'utm_source' => $request->input('utm_source'),
                'utm_campaign' => $request->input('utm_campaign'),
                'utm_term' => $request->input('utm_term'),
                "gclid" => $request->input('gclid'),
                "fbclid" => $request->input('fbclid'),
            ];

            $lead = DB::table('depricated_vgu_lead')->insert($data);
            if ($lead) {
                // EE
                $apiData = [
                    "AuthToken" => "skillvarsityonline_02-06-2026",
                    "Source" => "skillvarsityonline",
                    "FirstName" => $request->input('name'),
                    "Email" => $request->input('email'),
                    "MobileNumber" => $request->input('mobile'),
                    "Course" => "North",
                    "Center" => $request->input('state'),
                    "Location" => $request->input('city'),
                    "Entity4" => "Vivekananda Global University",
                    "field1" => $request->input('program_level'),
                    "field2" => $request->input('program'),
                    "leadChannel" => "DM",
                    "LeadSource" => $request->input('utm_source'),
                    "leadCampaign" => $request->input('utm_campaign'),
                    "Textb5" => $request->input('utm_term'),
                    "LeadStatus" => "Fresh",
                    "ReasonCode" => "Fresh",
                    "EESourceId" => "24",
                    "textb7" => $request->input('gclid'),
                    "textb8" => $request->input('fbclid'),
                ];
                $url = "https://publisher.extraaedge.com/api/Webhook/addPublisherLead";
                $headers = [
                    "Content-Type: application/json",
                ];
                $ee = curl_post_function($url, $apiData, $headers);
                // Meritto

                $merritoData = [
                    "name" => $request->input('name'),
                    "email" => $request->input('email'),
                    "mobile" => $request->input('mobile'),
                    "state" => $request->input('state'),
                    "city" => $request->input('city'),
                    "campus" => $request->input('program_level'),
                    "course" => $request->input('program'),
                    "specialization" => "DIGITAL MARKETING",
                    "lead_stage" => "New",
                    "country_dial_code" => "+91",
                    "source" => "ICA",
                    "medium" => "Organic",
                    "campaign" => "Admission2026",
                ];
                $url = "https://api.nopaperforms.io/lead/v1/create";
                $headers = [
                    'secret-key: e2dc0df9f4be4efa92f6f02a2018d615',
                    'access-key: 84ea9ff3367a463a9ba2e87d758063cc',
                    "Content-Type: application/json"
                ];
                $merrito = curl_post_function($url, $merritoData, $headers);
                return redirect()->back()->with('message', 'Request has been submitted successfully!');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['message' => $e->getMessage()]);
        }
    }

    public function abtuFormSubmit(Request $request)
    {
        try{
            $request->validate([
                'name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                'email' => ['required', 'email:rfc,dns'],
                'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                'state' => 'required',
                'city' => 'required',
                'program_level' => 'required',
                'program' => 'required',
            ]);
            $data = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'mobile' => $request->input('mobile'),
                'state' => $request->input('state'),
                'city' => $request->input('city'),
                'program_level' => $request->input('program_level'),
                'program' => $request->input('program'),
                'utm_source' => $request->input('utm_source'),
                'utm_campaign' => $request->input('utm_campaign'),
                'utm_term' => $request->input('utm_term'),
                "gclid" => $request->input('gclid'),
                "fbclid" => $request->input('fbclid'),
            ];

            $lead = DB::table('depricated_vgu_lead')->insert($data);
            if ($lead) {
                // EE
                $apiData = [
                    "AuthToken" => "skillvarsityonline_02-06-2026",
                    "Source" => "skillvarsityonline",
                    "FirstName" => $request->input('name'),
                    "Email" => $request->input('email'),
                    "MobileNumber" => $request->input('mobile'),
                    "Course" => "North",
                    "Center" => $request->input('state'),
                    "Location" => $request->input('city'),
                    "Entity4" => "Assam Down Town University",
                    "field1" => $request->input('program_level'),
                    "field2" => $request->input('program'),
                    "leadChannel" => "DM",
                    "LeadSource" => $request->input('utm_source'),
                    "leadCampaign" => $request->input('utm_campaign'),
                    "Textb5" => $request->input('utm_term'),
                    "LeadStatus" => "Fresh",
                    "ReasonCode" => "Fresh",
                    "EESourceId" => "24",
                    "textb7" => $request->input('gclid'),
                    "textb8" => $request->input('fbclid'),
                ];
                $url = "https://publisher.extraaedge.com/api/Webhook/addPublisherLead";
                $headers = [
                    "Content-Type: application/json",
                ];
                $ee = curl_post_function($url, $apiData, $headers);
                // Meritto

                $merritoData = [
                    "name" => $request->input('name'),
                    "email" => $request->input('email'),
                    "mobile" => $request->input('mobile'),
                    "state" => $request->input('state'),
                    "city" => $request->input('city'),
                    "campus" => $request->input('program_level'),
                    "course" => $request->input('program'),
                    "specialization" => "DIGITAL MARKETING",
                    "lead_stage" => "New",
                    "country_dial_code" => "+91",
                    "source" => "ICA",
                    "medium" => "Organic",
                    "campaign" => "Admission2026",
                ];
                $url = "https://api.nopaperforms.io/lead/v1/create";
                $headers = [
                    'secret-key: e2dc0df9f4be4efa92f6f02a2018d615',
                    'access-key: 84ea9ff3367a463a9ba2e87d758063cc',
                    "Content-Type: application/json"
                ];
                $merrito = curl_post_function($url, $merritoData, $headers);
                return redirect()->back()->with('message', 'Request has been submitted successfully!');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['message' => $e->getMessage()]);
        }
    }

    public function merittoleads(Request $request) {
        $url = "https://api.nopaperforms.io/lead/v1/list";
        $headers = [
            "Content-Type: application/json",
            "secret-key: ded61d1bc17545ceb3d4b7c939ad5a5e",
            "access-key: 9aa0d295f698484486cb530daa5d99af",
        ];
        $apiData = [
            'page_size' => $request->input('per_page') ?? 1,
            'fields' => [
                'email',
                'mobile',
                'lead_stage',
                'owner',
                'user_registration_date',
                'name',
                'state',
                'city',
                'source',
                'medium',
                'campaign',
                'cf_university',
                'cf_keyword',
                'cf_course',
                'cf_device',
                'cf_ad_id',
                'cf_adgroup_id',
                'cf_campaign_name',
                
            ],
            'filter' => [
                'date_range' => [
                    'to_date' => strtotime($request->input('to_date')),
                    'from_date' => strtotime($request->input('from_date')),
                ],
            ],
        ];
        $merrito = curl_post_function($url, $apiData, $headers);
        return response()->json($merrito, $this->_statusOK);
    }
}
