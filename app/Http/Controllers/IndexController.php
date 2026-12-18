<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Trait\afterLeadSubmit;
use App\Models\Contact;
use App\Models\University;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\City;

class IndexController extends Controller
{
    use afterLeadSubmit;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function index(Request $request)
    {
        try {
            $contentMain = (object) [
                'enable_otp' => 1,
                'faqs' => get_theme_setting('faqs'),
                'courses' => null,
            ];
            return view("index", compact("contentMain"));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function insertLeadRecord(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'full_name' => ['required', 'regex:/^[A-Za-z]+ [A-Za-z]+$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'university' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                ],
                [
                    'full_name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'university' => 'Please select a valid university.',
                ]
            );

            $nameArray = explode(" ", $postData["full_name"]);
            $postData["first_name"] = current(explode(" ", $postData["full_name"]));
            unset($nameArray["0"]);
            $postData["last_name"] = implode(" ", $nameArray);
            $university = getUniversity('name', $postData['university']);
            $postData["city"] = getCityById($university->city)->name;
            $postData['state'] = getStateById($university->state)->name;
            $postData['zone'] = ucfirst($university->zone);
            $postData['crm'] = $university->crm;
            $lead = Lead::create($postData);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function submitMobileOtp(Request $request)
    {
        try {
            $data = $request->all();
            $otpvalue = rand(1111, 9999);
            $lastdigit = substr($_POST['mobile'], -4);

            $curl = curl_init();
            $tel = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=SKLVAR&to=" . $_POST["mobile"] . "&text=" . $otpvalue . "+is+your+One+Time+Password+%28OTP%29+for+graduation+course+enquiry+at+SkillVarsity+for+the+mobile+number+xxxxxx" . $lastdigit . ".+Thank+you+for+your+enquiry.&dltContentId=1207174505626246408&dltPrincipalEntityId=1201159245568554682";

            curl_setopt_array($curl, array(
                CURLOPT_URL => $tel,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            $data = array(
                "lastdigit" => $lastdigit,
                "otp_value" => $otpvalue,
            );

            if ($response) {
                $data['status'] = "success";
            } else {
                $data['status'] = "failed";
            }

            return response()->json($data, $this->_statusOK);

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function captureLead(Request $request)
    {
        try {

            $postData = $request->all();
            if ($postData['lead_id']) {
                $lead = Lead::find($postData['lead_id']);
            }
            $updateData['otp_status'] = "1";
            switch ($lead->crm) {
                case 'meritto':
                    $merrito = $this->leadCaptureLeadToMerrito($lead);
                    $updateData['crm_status'] = ($merrito['status'] == "true") ? '1' : '0';
                    $updateData['crm_response'] = $merrito['message'];
                    break;
                case 'icaunipro':
                    $ee = $this->leadCaptureLeadToIcaunipro($lead);
                    $updateData['crm_status'] = ($ee['result'] == "Success") ? '1' : '0';
                    $updateData['crm_response'] = json_encode($ee);
                    break;
                case 'skillvarsityonline':
                    $ee = $this->leadCaptureToSKillVarsityonline($lead);
                    $updateData['crm_status'] = ($ee['result'] == "Success") ? '1' : '0';
                    $updateData['crm_response'] = json_encode($ee);
                    break;
                default:
                    break;
            }

            // //$cogno = $this->cognoai_api_calling($lead);
            // $updateData['whatsapp_status'] = "0"; //($cogno['status'] == "200")?'1':'0';

            // $thankYou = $this->thankyouNotication($lead);
            // $updateData['message_status'] = ($thankYou['statusCode'] == "200")?'1':'0';

            // $brevo = $this->sendEmailBrochureByBrevo($lead);
            // $updateData['mail_status'] = (isset($brevo['messageId']))?'1':'0';
            $lead->update($updateData);
            return redirect()->route('page', 'thank-you');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }
    public function saveContact(Request $request)
    {
        try {
            $postData = $request->all();
            $validatedData = $request->validate([
                "contact_first_name" => "required",
                "contact_last_name" => "required",
                "contact_email" => "required",
                "contact_subject" => "required",
                "contact_message" => "required",
            ]);

            Contact::create($postData);

            return redirect()->back()->with('message', 'Request has been submitted successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }

    }

    public function tempSaveLead(Request $request)
    {
        try {

            $postData = $request->all();

            $request->validate(
                [
                    "mobile" => ['required', 'regex:/^[6-9]\d{9}$/'],
                    "first_name" => ['required'],
                    "last_name" => ['required'],
                    "email" => ['required', 'email:rfc,dns'],
                ],
                [
                    'mobile' => 'Enter your valid mobile number.',
                    'first_name' => 'Enter your full name properly',
                    'last_name' => 'Enter your last name properly.',
                    'email' => 'Enter your valid Email.',
                ]
            );

            $university = University::where("id", $postData['university_id'])->first();
            $city = DB::table('cities')->where('id', $university->city)->first()->name;
            $postData['city'] = $city;
            //$this->captureLeadToDB($postData);
            return redirect('/thank-you');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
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
