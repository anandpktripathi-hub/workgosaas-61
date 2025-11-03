<?php

namespace App\Http\Controllers;

use App\Models\Estimation;
use App\Models\EstimationProduct;
use App\Exports\EstimationExport;
use App\Models\Tax;
use App\Models\User;
use App\Models\Utility;
use App\Models\Webhook_settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class EstimationController extends Controller
{
    public function __construct()
    {
        $this->middleware(
            [
                'XSS'
            ]
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(\Auth::user()->can('manage estimation'))
        {
            if(Auth::user()->type == 'client')
            {

                $estimations = Estimation::where('client_id', '=', Auth::user()->id)->where('created_by', '=', Auth::user()->creatorId())->get();
                $curr_month  = Estimation::where('client_id', '=', Auth::user()->id)->where('created_by', '=', Auth::user()->creatorId())->whereMonth('issue_date', '=', date('m'))->get();
                $curr_week   = Estimation::where('client_id', '=', Auth::user()->id)->where('created_by', '=', Auth::user()->creatorId())->whereBetween(
                    'issue_date', [
                                    \Carbon\Carbon::now()->startOfWeek(),
                                    \Carbon\Carbon::now()->endOfWeek(),
                                ]
                )->get();
                $last_30days = Estimation::where('client_id', '=', Auth::user()->id)->where('created_by', '=', Auth::user()->creatorId())->whereDate('issue_date', '>', \Carbon\Carbon::now()->subDays(30))->get();
            }
            else
            {
                $estimations = Estimation::where('created_by', '=', Auth::user()->creatorId())->get();
                $curr_month  = Estimation::where('created_by', '=', Auth::user()->creatorId())->whereMonth('issue_date', '=', date('m'))->get();
                $curr_week   = Estimation::where('created_by', '=', Auth::user()->creatorId())->whereBetween(
                    'issue_date', [
                                    \Carbon\Carbon::now()->startOfWeek(),
                                    \Carbon\Carbon::now()->endOfWeek(),
                                ]
                )->get();
                $last_30days = Estimation::where('created_by', '=', Auth::user()->creatorId())->whereDate('issue_date', '>', \Carbon\Carbon::now()->subDays(30))->get();
            }

            // Estimation Summary
            $cnt_estimation                = [];
            $cnt_estimation['total']       = Estimation::getEstimationSummary($estimations);
            $cnt_estimation['this_month']  = Estimation::getEstimationSummary($curr_month);
            $cnt_estimation['this_week']   = Estimation::getEstimationSummary($curr_week);
            $cnt_estimation['last_30days'] = Estimation::getEstimationSummary($last_30days);

            return view('estimations.index', compact('estimations', 'cnt_estimation'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

   public function export()
    {
        $name = 'Estimation_' . date('Y-m-d i:h:s');
        $data = Excel::download(new EstimationExport(), $name . '.xlsx');

        return $data;
    }
    public function create()
    {
        if(Auth::user()->can('create estimation'))
        {
            $taxes  = Tax::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');
            $client = User::where('type', '=', 'Client')->where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');

            return view('estimations.create', compact('client', 'taxes'));
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $usr = Auth::user();

        if($usr->can('create estimation'))
        {
            $validator = Validator::make(
                $request->all(), [
                                   'client_id' => 'required',
                                   'issue_date' => 'required|date',
                                   'tax_id' => 'required',
                               ]
            );

            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->route('estimations.index')->with('error', $messages->first());
            }

            $estimation                = new Estimation();
            $estimation->estimation_id = $this->estimationNumber();
            $estimation->client_id     = $request->client_id;
            $estimation->status        = 0;
            $estimation->issue_date    = $request->issue_date;
            $estimation->discount      = 0;
            $estimation->tax_id        = $request->tax_id;
            $estimation->terms         = $request->terms;
            $estimation->created_by    = Auth::user()->creatorId();
            $estimation->save();

            $estimationArr = [
                'estimation_id'   => $estimation->id,
                'estimation_name' => Utility::estimateNumberFormat($estimation->estimation_id),
                'updated_by'      => $usr->id,
            ];

            $client = User::find($estimation->client_id);

            $eArr = [
                'estimation_name' => Utility::estimateNumberFormat($estimation->estimation_id),
                'estimation_client' => ucfirst($client->name),
                'estimation_status' => Estimation::$statues[$estimation->status],
            ];
            $settings  = Utility::settings(Auth::user()->creatorId());
            if(isset($settings['estimation_notificaation']) && $settings['estimation_notificaation'] ==1)
            {
                $uArr = [
                    'employee_name' => \Auth::user()->name,
                 ];

             Utility::send_slack_msg('new_estimation', $uArr);
           }

            if(isset($settings['telegram_estimation_notificaation']) && $settings['telegram_estimation_notificaation'] ==1){
            // $msg = "New Estimation created by ".\Auth::user()->name.'.';
            $uArr = [
                'employee_name' => \Auth::user()->name,
             ];
             Utility::send_telegram_msg('new_estimation', $uArr);
            }

            Utility::sendNotification('assign_estimation', $request->client_id, $estimationArr);
            $resp = Utility::sendEmailTemplate('Estimation Assigned', $request->client_id, $eArr);





            $module = "New Estimation";
            $webhook = Utility::webhookSetting($module);
            if($webhook)
            {
                $parameter = json_encode($estimation);

                // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
                $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

                if($status == true)
                {
                    return redirect()->back()->with('success', __('Estimation successfully created.'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Estimation call failed.'));
                }
            }



            return redirect()->route('estimations.show', $estimation->id)->with('success', __('Estimation successfully created!') . (($resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
        }

        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    function estimationNumber()
    {
        $latest = Estimation::where('created_by', '=', Auth::user()->creatorId())->latest()->first();
        if(!$latest)
        {
            return 1;
        }

        return $latest->estimation_id + 1;
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Estimation $estimation
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Estimation $estimation)
    {
        $usr = Auth::user();
        if($usr->can('show estimation'))
        {
            if($estimation)
            {
                if($estimation->created_by == $usr->creatorId())
                {
                    $settings = Utility::settings();
                    $client   = $estimation->client;

                    return view('estimations.show', compact('estimation', 'settings', 'client'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Permission Denied.'));
                }
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function showEstimation($estimationId)
    {
        $qr_estimation = 'on';
        $estimation = Estimation::find($estimationId);

        return view('your.view.name', compact('qr_estimation', 'estimation'));
    }


    public function payestimation($estimation_id)
    {
        $id=\Illuminate\Support\Facades\Crypt::decrypt($estimation_id);
        $estimation = Estimation::where('id',$id)->first();
        $usr = User::where('id', $estimation->created_by)->first();
        // $settings   = Utility::settings();


        // if($usr->can('view estimation'))
        // {
            if($estimation->created_by == $usr->creatorId())
            {
                $settings = Utility::settings();
                $client   = $estimation->client;

                return view('estimations.estimationpay', compact('estimation', 'settings', 'client','usr'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        // }
        // else
        // {
        //     return redirect()->back()->with('error', __('Permission Denied.'));
        // }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Estimation $estimation
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Estimation $estimation)
    {
        if(Auth::user()->can('edit estimation'))
        {
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $taxes  = Tax::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');
                $client = User::where('type', '=', 'Client')->where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');

                return view('estimations.edit', compact('estimation', 'client', 'taxes'));
            }
            else
            {
                return response()->json(['error' => __('Permission Denied.')], 401);
            }
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Estimation $estimation
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Estimation $estimation)
    {
        if(Auth::user()->can('edit estimation'))
        {
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $validator = Validator::make(
                    $request->all(), [
                                       'client_id' => 'required',
                                       'status' => 'required',
                                       'issue_date' => 'required',
                                       'tax_id' => 'required',
                                       'discount' => 'required|min:0',
                                   ]
                );

                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();

                    return redirect()->route('estimations.index')->with('error', $messages->first());
                }

                $estimation->client_id  = $request->client_id;
                $estimation->status     = $request->status;
                $estimation->issue_date = $request->issue_date;
                $estimation->tax_id     = $request->tax_id;
                $estimation->terms      = $request->terms;
                $estimation->discount   = $request->discount;
                $estimation->save();

                return redirect()->back()->with('success', __('Estimation successfully updated!'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Estimation $estimation
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Estimation $estimation)
    {
        if(Auth::user()->can('delete estimation'))
        {
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $estimation->delete();

                return redirect()->route('estimations.index')->with('success', __('Estimation successfully deleted!'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function productAdd($id)
    {
        if(Auth::user()->can('create estimation product'))
        {
            $estimation = Estimation::find($id);
            if($estimation->created_by == Auth::user()->creatorId())
            {
                return view('estimations.products', compact('estimation'));
            }
            else
            {
                return response()->json(['error' => __('Permission Denied.')], 401);
            }
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    public function productStore($id, Request $request)
    {
        if(Auth::user()->can('create estimation product'))
        {
            $estimation = Estimation::find($id);
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $validator = Validator::make(
                    $request->all(), [
                                       'name' => 'required',
                                       'price' => 'required|numeric|min:1',
                                       'quantity' => 'required|numeric|min:1',
                                   ]
                );

                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();

                    return redirect()->route('estimations.show', $estimation->id)->with('error', $messages->first());
                }

                EstimationProduct::create(
                    [
                        'estimation_id' => $estimation->id,
                        'name' => $request->name,
                        'price' => $request->price,
                        'quantity' => $request->quantity,
                        'description' => $request->description,
                    ]
                );

                return redirect()->route('estimations.show', $estimation->id)->with('success', __('Item successfully added!'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function productEdit($id, $product_id)
    {
        if(Auth::user()->can('edit estimation product'))
        {
            $estimation = Estimation::find($id);
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $product = EstimationProduct::find($product_id);

                return view('estimations.products', compact('estimation', 'product'));
            }
            else
            {
                return response()->json(['error' => __('Permission Denied.')], 401);
            }
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    public function productUpdate($id, $product_id, Request $request)
    {
        if(Auth::user()->can('edit estimation product'))
        {
            $estimation = Estimation::find($id);
            if($estimation->created_by == Auth::user()->creatorId())
            {
                $validator = Validator::make(
                    $request->all(), [
                                       'name' => 'required',
                                       'price' => 'required|numeric|min:1',
                                       'quantity' => 'required|numeric|min:1',
                                   ]
                );

                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();

                    return redirect()->route('estimations.show', $estimation->id)->with('error', $messages->first());
                }

                $estimationProduct              = EstimationProduct::find($product_id);
                $estimationProduct->name        = $request->name;
                $estimationProduct->price       = $request->price;
                $estimationProduct->quantity    = $request->quantity;
                $estimationProduct->description = $request->description;
                $estimationProduct->save();

                return redirect()->route('estimations.show', $estimation->id)->with('success', __('Item successfully updated!'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function productDelete($id, $product_id)
    {
        if(Auth::user()->can('edit estimation product'))
        {
            $estimation = Estimation::find($id);

            if($estimation->created_by == Auth::user()->creatorId())
            {
                $estimationProduct = EstimationProduct::find($product_id);
                $estimationProduct->delete();

                return redirect()->route('estimations.show', $estimation->id)->with('success', __('Item successfully deleted!'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function printEstimation($id)
    {
         $estimation = Estimation::findOrFail($id);
          $usr = User::where('id',$estimation ->created_by)->first();
        if($usr->can('manage estimation'))
        {

            $settings   = Utility::settings();
            $client     = User::where('id', '=', $estimation->client_id)->where('type', '=', 'Client')->first();

            //Set your logo
            // $logo            = asset(\Storage::url('logo/'));
            $logo=\App\Models\Utility::get_file('logo/');
            $logo_estimation=\App\Models\Utility::get_file('estimation_logo/');
            $company_logo    = Utility::getValByName('company_logo');
            $estimation_logo = Utility::getValByName('estimation_logo');
            if(isset($estimation_logo) && !empty($estimation_logo))
            {
                $img = $logo_estimation.$estimation_logo;
            }
            else
            {
                $img = asset($logo . '/' . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png'));
            }

            if($estimation)
            {
                $color      = '#' . $settings['estimation_color'];
                $font_color = Utility::getFontColor($color);


                return view('estimations.templates.' . $settings['estimation_template'], compact('estimation', 'color', 'settings', 'client', 'img', 'font_color','usr'));
            }
            else
            {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function previewEstimation($template, $color)
    {
        //  dd($template, $color);

        $settings   = Utility::settings();

        // estimation qr
        if (isset($settings['is_qr_estimation_enabled']) && $settings['is_qr_estimation_enabled'] == 'on') {
            $qr_estimation = 'on';
        } else {
            $qr_estimation = 'off';
        }

        $preview    = 1;
        $color = '#' . ($color != 'undefined' ? $color : 'ffffff');
        $font_color = Utility::getFontColor($color);

        $estimation    = new Estimation();
        $client        = new \stdClass();
        $tax           = new \stdClass();
        $client->name  = 'Client';
        $client->email = 'client@example.com';
        $tax->name     = 'GST';
        $tax->rate     = 10;

        $items = [];
        for($i = 1; $i <= 3; $i++)
        {
            $item       = new \stdClass();
            $item->name = 'Product ' . $i;;
            $item->price    = 100;
            $item->quantity = $i;
            $items[]        = $item;
        }

        $estimation->estimation_id = 1;
        $estimation->issue_date    = date('Y-m-d H:i:s');
        $estimation->discount      = 50;
        $estimation->getProducts   = $items;
        $estimation->tax           = $tax;

        //Set your logo
        // $logo = asset(\Storage::url('logo/'));
        $logo=\App\Models\Utility::get_file('logo/');
        $logo_estimation=\App\Models\Utility::get_file('/');
        $company_logo    = Utility::getValByName('company_logo');
        $estimation_logo = Utility::getValByName('estimation_logo');
        if(isset($estimation_logo) && !empty($estimation_logo))
        {
            $img = $logo_estimation.$estimation_logo;
        }
        else
        {
            $img = asset($logo . '' . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png'));
        }

        return view('estimations.templates.' . $template, compact('estimation', 'preview', 'color', 'settings', 'client', 'img', 'font_color','qr_estimation'));
    }
}
