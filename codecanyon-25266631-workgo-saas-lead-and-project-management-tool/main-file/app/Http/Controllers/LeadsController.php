<?php

namespace App\Http\Controllers;

use App\Exports\leadExport;
use App\Imports\leadImport;
use App\Models\Leads;
use App\Models\Leadsource;
use App\Models\Leadstages;
use App\Models\User;
use App\Models\Webhook_settings;
use App\Models\Utility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class LeadsController extends Controller
{
    public function index()
    {
        if(\Auth::user()->can('manage lead'))
        {
            $stages = Leadstages::where('created_by', '=', \Auth::user()->creatorId())->orderBy('order')->get();

            return view('leads.index', compact('stages'));
        }
        else
        {
            if(\Auth::user()->type == 'client')
            {
                $leads = Leads::select('leads.*', 'leadstages.name as stage_name')->join('leadstages', 'leadstages.id', '=', 'leads.stage')->where('leads.client', \Auth::user()->id)->where('leadstages.created_by', \Auth::user()->creatorId())->get();

                return view('leads.client_index', compact('leads'));
            }

            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function create()
    {
        if(\Auth::user()->can('create lead'))
        {
            $stages  = Leadstages::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            $owners  = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '!=', 'client')->get()->pluck('name', 'id');
            $clients = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '=', 'client')->get()->pluck('name', 'id');
            $sources = Leadsource::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');

            return view('leads.create', compact('stages', 'owners', 'clients', 'sources'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {

        if(\Auth::user()->can('create lead'))
        {
            if(\Auth::user()->type == 'company')
            {
                $validator = \Validator::make(
                    $request->all(), [
                                       'name' => 'required|max:20',
                                       'price' => 'required',
                                       'stage' => 'required',
                                       'owner' => 'required',
                                       'client' => 'required',
                                       'source' => 'required',
                                       'notes' => 'required',
                                   ]
                );
            }
            else
            {
                $validator = \Validator::make(
                    $request->all(), [
                                       'name' => 'required|max:20',
                                       'price' => 'required',
                                       'stage' => 'required',
                                       'source' => 'required',
                                       'client' => 'required',
                                       'notes' => 'required'
                                   ]
                );
            }


            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->route('leads.index')->with('error', $messages->first());
            }
            $leads        = new Leads();
            $leads->name  = $request->name;
            $leads->price = $request->price;
            $leads->stage = $request->stage;
            if(\Auth::user()->type == 'company')
            {
                $leads->owner = $request->owner;
            }
            else
            {
                $leads->owner = \Auth::user()->id;
            }
            $leads->source     = $request->source;
            $leads->notes      = $request->notes;
            $leads->client     = $request->client;
            $leads->created_by = \Auth::user()->creatorId();
            $leads->save();

            $settings  = Utility::settings(Auth::user()->creatorId());
            if(isset($settings['lead_notificaation']) && $settings['lead_notificaation'] ==1){

                $uArr = [
                    'lead_company_name' => \Auth::user()->name,
                ];

                Utility::send_slack_msg('lead_create', $uArr);
            }

            if(isset($settings['telegram_lead_notificaation']) && $settings['telegram_lead_notificaation'] ==1){
            // $msg = "New Lead created by ".\Auth::user()->name.'.';

                $uArr = [
                    'lead_company_name' => \Auth::user()->name,
                ];
                Utility::send_telegram_msg('lead_create',$uArr);
            }

            $module = "New Lead";
            $webhook = Utility::webhookSetting($module);

            if($webhook)
            {
                $parameter = json_encode($leads);

                // 1 parameter is URL , 2  (Lead Data) parameter is data , 3 parameter is method
                $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

                if($status == true)
                {
                    return redirect()->back()->with('success', __('Lead successfully created.'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Lead call failed.'));
                }
            }

            return redirect()->route('leads.index')->with('success', __('Lead successfully created.'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        if(\Auth::user()->can('edit lead'))
        {
            $lead = Leads::findOrfail($id);

            if($lead->created_by == \Auth::user()->creatorId())
            {
                $stages = Leadstages::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');
                //                $owners  = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '=', 'employee')->get()->pluck('name', 'id');
                $owners  = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '!=', 'client')->get()->pluck('name', 'id');
                $clients = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '=', 'client')->get()->pluck('name', 'id');
                $sources = Leadsource::where('created_by', '=', \Auth::user()->creatorId())->get()->pluck('name', 'id');

                return view('leads.edit', compact('stages', 'owners', 'sources', 'lead', 'clients'));
            }
            else
            {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if(\Auth::user()->can('edit lead'))
        {
            $leads = Leads::findOrfail($id);
            if($leads->created_by == \Auth::user()->creatorId())
            {

                     if(\Auth::user()->type == 'company')
            {
                $validator = \Validator::make(
                    $request->all(), [
                                       'name' => 'required|max:20',
                                       'price' => 'required',
                                       'stage' => 'required',
                                       'owner' => 'required',
                                       'client' => 'required',
                                       'source' => 'required',
                                       'notes' => 'required',
                                   ]
                );
            }
            else
            {
                $validator = \Validator::make(
                    $request->all(), [
                                       'name' => 'required|max:20',
                                       'price' => 'required',
                                       'stage' => 'required',
                                       'source' => 'required',
                                       'client' => 'required',
                                       'notes' => 'required'
                                   ]
                );
            }
                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();

                    return redirect()->route('leads.index')->with('error', $messages->first());
                }
                $leads->name       = $request->name;
                $leads->price      = $request->price;
                $leads->stage      = $request->stage;
                if(\Auth::user()->type == 'company')
            {
                $leads->owner = $request->owner;
            }
            else
            {
                $leads->owner = \Auth::user()->id;
            }
                $leads->source     = $request->source;
                $leads->client     = $request->client;
                $leads->notes      = $request->notes;
                $leads->created_by = \Auth::user()->creatorId();
                $leads->save();

                return redirect()->route('leads.index')->with('success', __('Lead successfully updated.'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if(\Auth::user()->can('delete lead'))
        {
            $leads = Leads::findOrfail($id);
            if($leads->created_by == \Auth::user()->creatorId())
            {
                $leads->delete();
                $leads->removeProjectLead($id);

                return redirect()->route('leads.index')->with('success', __('Lead successfully deleted.'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function order(Request $request)
    {
        $post = $request->all();

        $lead  = Leads::find($post['lead_id']);
        $stage = Leadstages::find($post['stage_id']);

        if(!empty($stage))
        {
            $lead->stage = $post['stage_id'];
            $lead->save();
        }

        foreach($post['order'] as $key => $item)
        {
            $lead_order             = Leads::find($item);
            $lead_order->item_order = $key;
            $lead_order->stage      = $post['stage_id'];
            $lead_order->save();
        }
        return response()->json(['status'=>1,'message'=>'Order Change Successfully!']);
    }

    public function show($id)
    {
        $lead = Leads::findOrfail($id);

        return view('leads.show', compact('lead'));
    }

    public function leadexport(){
        return Excel::download(new leadExport(), 'lead_export.xlsx');
    }

    public function leadFileImport(){
        return view('leads.import');
    }

    public function leadImport(Request $request){
        $rules = [
            'file' => 'required|mimes:csv,txt',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $leads = (new leadImport())->toArray(request()->file('file'))[0];

        $totalLeads = count($leads) - 1;

        $errorArray = [];

        for($i = 1; $i <= count($leads) - 1; $i++){
            $lead = $leads[$i];

            $leadData = new Leads();

            $owner   = User::where('email', $lead[3])->where('created_by',\Auth::user()->creatorId())->first();
            $client  = User::where('email', $lead[4])->where('created_by',\Auth::user()->creatorId())->first();
            $stage   = Leadstages::where('name', $lead[2])->where('created_by',\Auth::user()->creatorId())->first();
            $source  = Leadsource::where('name', $lead[5])->where('created_by',\Auth::user()->creatorId())->first();

            $leadData->name         = $lead[0];
            $leadData->price        = $lead[1];
            $leadData->stage        = !empty($stage) ? $stage->id : 1;
            $leadData->owner        = !empty($owner) ? $owner->id : 3;
            $leadData->client       = !empty($client) ? $client->id : 4;
            $leadData->source       = !empty($source) ? $source->id : 1;
            $leadData->created_by   = \Auth::user()->creatorId();
            $leadData->notes        = $lead[6];

            if(empty($leadData))
            {
                $errorArray[] = $leadData;
            }
            else
            {
                $leadData->save();
            }

        }

        $errorRecord = [];
        if(empty($errorArray))
        {
            $data['status'] = 'success';
            $data['msg']    = __('Record successfully imported');
        }
        else
        {
            $data['status'] = 'error';
            $data['msg']    = count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalLeads . ' ' . 'record');
        }

        return redirect()->back()->with($data['status'], $data['msg']);

    }
}
