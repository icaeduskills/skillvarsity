<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            $leads = Lead::select();

            // Global search
            if ($request->filled('search')) {
                $search = $request->input('search');
                $leads = $leads->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('university', 'like', "%{$search}%")
                        ->orWhere('utm_source', 'like', "%{$search}%")
                        ->orWhere('utm_campaign', 'like', "%{$search}%")
                        ->orWhere('source_url', 'like', "%{$search}%");
                });
            }

            // Column-specific filters
            if ($request->filled('first_name')) {
                $leads = $leads->where('first_name', 'like', "%" . $request->input('first_name') . "%");
            }
            if ($request->filled('last_name')) {
                $leads = $leads->where('last_name', 'like', "%" . $request->input('last_name') . "%");
            }
            if ($request->filled('email')) {
                $leads = $leads->where('email', 'like', "%" . $request->input('email') . "%");
            }
            if ($request->filled('mobile')) {
                $leads = $leads->where('mobile', 'like', "%" . $request->input('mobile') . "%");
            }
            if ($request->filled('city')) {
                $leads = $leads->where('city', 'like', "%" . $request->input('city') . "%");
            }
            if ($request->filled('university')) {
                $leads = $leads->where('university', 'like', "%" . $request->input('university') . "%");
            }
            if ($request->filled('utm_source')) {
                $leads = $leads->where('utm_source', 'like', "%" . $request->input('utm_source') . "%");
            }
            if ($request->filled('utm_campaign')) {
                $leads = $leads->where('utm_campaign', 'like', "%" . $request->input('utm_campaign') . "%");
            }
            if ($request->filled('source_url')) {
                $leads = $leads->where('source_url', 'like', "%" . $request->input('source_url') . "%");
            }
            if ($request->filled('otp_status') && $request->input('otp_status') !== '') {
                $leads = $leads->where('otp_status', $request->input('otp_status'));
            }
            if ($request->filled('crm_status') && $request->input('crm_status') !== '') {
                $leads = $leads->where('crm_status', $request->input('crm_status'));
            }
            if ($request->filled('whatsapp_status') && $request->input('whatsapp_status') !== '') {
                $leads = $leads->where('whatsapp_status', $request->input('whatsapp_status'));
            }
            if ($request->filled('store_area') && $request->input('store_area') !== '') {
                $leads = $leads->where('store_area', $request->input('store_area'));
            }
            if ($request->filled('created_from')) {
                $leads = $leads->whereDate('created_at', '>=', $request->input('created_from'));
            }
            if ($request->filled('created_to')) {
                $leads = $leads->whereDate('created_at', '<=', $request->input('created_to'));
            }

            // CSV Export
            if ($request->input('export') === 'csv') {
                $fileName = 'leads_all' . '_' . date('Y-m-d_H-i-s') . '.csv';
                $headers = array(
                    "Content-type" => "text/csv",
                    "Content-Disposition" => "attachment; filename=$fileName",
                    "Pragma" => "no-cache",
                    "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                    "Expires" => "0"
                );

                $columns = array(
                    'ID',
                    'First Name',
                    'Last Name',
                    'Email',
                    'Mobile',
                    'City',
                    'Pincode',
                    'UTM Source',
                    'UTM Campaign',
                    'Source URL',
                    'OTP Status',
                    'CRM Status',
                    'Whatsapp Status',
                    'Store Area',
                    'Created At'
                );

                $leadsQuery = clone $leads;

                $callback = function () use ($leadsQuery, $columns) {
                    $file = fopen('php://output', 'w');
                    fputcsv($file, $columns);

                    $leadsQuery->orderBy("id", "desc")->chunk(500, function ($leadsChunk) use ($file) {
                        foreach ($leadsChunk as $lead) {
                            $row = [
                                $lead->id,
                                $lead->first_name,
                                $lead->last_name,
                                $lead->email,
                                $lead->mobile,
                                $lead->city,
                                $lead->pincode,
                                $lead->utm_source,
                                $lead->utm_campaign,
                                $lead->source_url,
                                $lead->otp_status,
                                $lead->crm_status,
                                $lead->whatsapp_status,
                                $lead->store_area,
                                $lead->created_at
                            ];
                            fputcsv($file, $row);
                        }
                    });
                    fclose($file);
                };
                return response()->stream($callback, 200, $headers);
            }

            $leads = $leads->orderBy("id", "desc")->paginate(100)->withQueryString();

            return view('administrator.leads.index', compact('leads'));

        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }
}
