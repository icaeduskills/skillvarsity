<?php

namespace App\Trait;
use App\Models\Lead;

trait afterLeadSubmit
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function leadCaptureLeadToMerrito($lead)
    {
        $apiData = [
            "name" => $lead->first_name . ' ' . $lead->last_name,
            "email" => $lead->email,
            "country_dial_code" => "+91",
            "mobile" => $lead->mobile,
            "source" => $lead->lead_type,
            "medium" => $lead->utm_source,
            "campaign" => $lead->utm_campaign,
            "cf_campaign_name" => $lead->utm_campaign,
            "cf_zone" => 'East',
            "cf_city" => $lead->city,
            "cf_university" => $lead->university,
            "cf_pincode" => '',
            "cf_page_url" => $lead->source_url,
            "cf_keyword" => $lead->utm_term,
            'cf_device' => ($lead->utm_device) ? $lead->utm_device : 'Not Known',
            'cf_adgroup_id' => $lead->utm_adgroup,
            'cf_ad_id' => $lead->utm_content,
            'cf_creative' => $lead->utm_creative,
            'cf_placement' => '',
            'cf_devicemodel' => '',
            "lead_stage" => "1 - Fresh"
        ];
        $url = "https://api.nopaperforms.io/lead/v1/create";
        $headers = [
            'secret-key: ded61d1bc17545ceb3d4b7c939ad5a5e',
            'access-key: 9aa0d295f698484486cb530daa5d99af',
            "Content-Type: application/json"
        ];
        return curl_post_function($url, $apiData, $headers);
    }
    
    public function leadCaptureLeadToIcaunipro($lead)
    {
        $apiData = [
            'AuthToken' => 'ICAUNIPRO-17-10-2018',
            'Source' => "icaunipro",
            'FirstName' => $lead->first_name,
            'LastName' => $lead->last_name,
            'Email' => $lead->email,
            'MobileNumber' => $lead->mobile,
            'Center' => $lead->city,
            'address' => $lead->city,
            'Location' => isset($lead->university) ? $lead->university : '',
            'LeadType' => $lead->lead_type,
            'LeadSource' => $lead->utm_source,
            'LeadName' => $lead->utm_campaign,
            'textb1' => $lead->source_url,
            'textb2' => $lead->utm_term,
            'textb3' => $lead->utm_content,
            'textb4' => $lead->utm_adgroup,
            'field5' => $lead->utm_device
        ];
        $url = "https://prodivrapi.extraaedge.com/api/WebHook/addLead";
        $headers = [
            "Content-Type: application/json",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    public function b2cLeadCaptureLeadToAgnyx($lead)
    {
        $apiData = [
            "name" => $lead->first_name . ' ' . $lead->last_name,
            "email" => $lead->email,
            "country_dial_code" => "+91",
            "mobile" => $lead->mobile,
            "source" => $lead->utm_source,
            "lcm" => $lead->lead_type,
            "campaign" => $lead->utm_campaign,
            "city" => $lead->city,
            "center" => $lead->city,
            "page_url" => $lead->source_url,
            "keyword" => $lead->utm_term,
            'device' => $lead->utm_device,
            'adgroup_id' => $lead->utm_adgroup,
            'ad_id' => $lead->utm_content,
            'creative' => $lead->utm_creative,
        ];
        $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/create";
        $headers = [
            "Content-Type: application/json",
            "access-key: ak_417144ad2a0e8c90ae4577f4",
            "secret-key: sk__VQMOKp1CE3tdzbUBQViIpT4H6-HOhTXnJNuSsgS",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    public function leadCaptureToSKillVarsityonline($lead)
    {
        $apiData = [
            "AuthToken" => "skillvarsityonline_02-06-2026",
            "Source" => "skillvarsityonline",
            "FirstName" => $lead->first_name . ' ' . $lead->last_name,
            "Email" => $lead->email,
            "MobileNumber" => $lead->mobile,
            "Course" => $lead->zone,
            "Center" => $lead->city,
            "Location" => $lead->state,
            "Entity4" => isset($lead->university) ? $lead->university : '',
            "Field3" => $lead->code,
            "field1" => $lead->grp,
            "field2" => $lead->state,
            "leadChannel" => "Reference",
            "LeadSource" => "Consultant",
            "PinCode" => $lead->pincode,
            "leadCampaign" => "Consultant Lead"
        ];
        $url = "https://publisher.extraaedge.com/api/Webhook/addPublisherLead";
        $headers = [
            "Content-Type: application/json",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    public function consultantLeadCapture($lead)
    {
        $apiData = [
            "AuthToken" => "skillvarsityonline_02-06-2026",
            "Source" => "skillvarsityonline",
            "FirstName" => $lead['full_name'],
            "Email" => $lead['email'],
            "MobileNumber" => $lead['mobile'],
            "Course" => $lead['zone'],
            "Center" => $lead['state'],
            "Location" => $lead['city'],
            "Entity4" => isset($lead['university']) ? $lead['university'] : '',
            "Field3" => $lead['code'],
            "field1" => $lead['grp'],
            "field2" => $lead['course'],
            "leadChannel" => "Reference",
            "LeadSource" => "Consultant",
            "PinCode" => $lead['pincode'],
            "leadCampaign" => "Consultant Lead"
        ];
        $url = "https://publisher.extraaedge.com/api/Webhook/addPublisherLead";
        $headers = [
            "Content-Type: application/json",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    public function consultantLeadCaptureMerrito($lead){
        $apiData = [
            "name" => $lead['first_name'].' '.$lead['last_name'],
            "email" => $lead['email'],
            "mobile" => $lead['mobile'],
            "state" => $lead['state'],
            "city" => $lead['city'],
            "campus" => $lead['grp'],
            "course" => $lead['course'],
            "specialization" => "DIGITAL MARKETING",
            "lead_stage" => "Warm",
            "mobile_verification_status" => "Verified",
            "email_verification_status" => "Verified",
            "country_dial_code" => "+91",
            "source" => "ICA",
            "medium" => "Organic",
            "campaign" => "Admission2026",
            "cf_ica_status" => "Yes"
        ];
        $url = "https://api.nopaperforms.io/lead/v1/create";
        $headers = [
            'secret-key: e2dc0df9f4be4efa92f6f02a2018d615',
            'access-key: 84ea9ff3367a463a9ba2e87d758063cc',
            "Content-Type: application/json"
        ];
        $response = curl_post_function($url, $apiData, $headers);
        dd($response);

        return $response;
    }

    public function consultantLeadCaptureEdmissioncrm($lead){
        $apiData = [
            "first_name" => $lead['full_name'],
            "last_name" => '',
            "email" => $lead['email'],
            "Programmes" => "3",
            "phone" => $lead['mobile'],
            "country" => "India",
            "state" => '',
            "city" => ''
        ];
        $url = "https://api.edmissioncrm.com/leads/webhook?api_key=pi_46819ac332000ec81ea982e09d860624575f56ee5585db99012715669c04f32f";
        $headers = [
            "Content-Type: application/json"
        ];
        $response = curl_post_function($url, $apiData, $headers);
        return $response['leads_status'][0]['is_primary_lead'];
    }

    public function captureLeadToDB($leadData)
    {
        try {
            $data = array(
                'first_name' => $leadData['first_name'],
                'last_name' => $leadData['last_name'],
                'email' => $leadData['email'],
                'mobile' => $leadData['mobile'],
                'university_id' => (isset($leadData['university'])) ? $leadData['university'] : '',
                'city' => (isset($leadData['city'])) ? $leadData['city'] : '',
                'utm_source' => $leadData['utm_source'],
                'utm_campaign' => $leadData['utm_campaign'],
                'source_url' => $leadData['source_url'],
                'utm_term' => $leadData['utm_term'],
                'utm_adgroup' => $leadData['utm_adgroup'],
                'utm_content' => $leadData['utm_content'],
                'utm_device' => $leadData['utm_device'],
                'utm_creative' => $leadData['utm_creative'],
                'utm_placement' => $leadData['utm_placement'],
                'utm_devicemodel' => $leadData['utm_devicemodel'],
            );

            $lead = Lead::create($data);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function thankyouNotication($postData)
    {
        try {

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=SKLVAR&to=" . $postData["lead_mobile_number"] . "&text=Hi+" . $postData["lead_first_name"] . "%2C+Thank+you+for+your+interest+in+our+graduation+programs.+We+have+received+your+details+and+will+be+in+touch+soon.+Thanks+%26+Regards%2C+SkillVarsity&dltContentId=1207174505809479896&dltPrincipalEntityId=1201159245568554682";

            $response = curl_function($url);
            return $response;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }
}