<?php

namespace App\Http\Controllers;

use App\Models\ReferralTransaction;
use App\Models\RefferalSettings;
use App\Models\TransactionOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReferralController extends Controller
{
    public function index()
    {
        if (Auth::user()->type == 'super admin') {
            $refferral_setting = RefferalSettings::where('created_by', Auth::user()->id)->first();
            $payRequests = TransactionOrder::where('status', 1)->get();
            $transactions = ReferralTransaction::get();

            return view('refferal.index', compact('refferral_setting', 'payRequests', 'transactions'));
        } else {
            $refferral_setting = RefferalSettings::where('created_by', 1)->first();

            $objUser = Auth::user();

            $transactions = ReferralTransaction::where('referral_code', $objUser->referral_code)->get();

            $transactionsOrder = TransactionOrder::where('req_user_id', $objUser->id)->get();
            $paidAmount = $transactionsOrder->where('status', 2)->sum('req_amount');

            $paymentRequest = TransactionOrder::where('status', 1)->where('req_user_id', $objUser->id)->first();

            return view('refferal.index', compact('refferral_setting', 'transactions', 'paidAmount', 'transactionsOrder', 'paymentRequest'));
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'percentage' => 'required',
                'minimum_threshold_amount' => 'required',
                'guideline' => 'required',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->getMessageBag()->first());
        }

        $setting = RefferalSettings::where('created_by', Auth::user()->id)->first();

        if (!$setting) {
            $setting = new RefferalSettings();
        }

        $setting->percentage = $request->percentage;
        $setting->minimum_threshold_amount = $request->minimum_threshold_amount;
        $setting->guideline = $request->guideline;
        $setting->is_enable = $request->is_enable == 'on' ? 1 : 0;
        $setting->created_by = Auth::user()->id;
        $setting->save();

        return redirect()->back()->with('success', 'Refferral Setting Store Successfully,');
    }

    public function requestedAmountSent($id)
    {
        $id = \Illuminate\Support\Facades\Crypt::decrypt($id);
        $paidAmount = TransactionOrder::where('req_user_id', \Auth::user()->id)->where('status', 2)->sum('req_amount');
        $user = User::find(\Auth::user()->id);

        $netAmount = $user->commission_amount - $paidAmount;

        return view('refferal.request_amount', compact('id', 'netAmount'));
    }

    public function requestCancel($id)
    {
        $transaction = TransactionOrder::where('req_user_id', $id)->orderBy('id', 'desc')->first();
        $transaction->delete();

        return redirect()->route('refferral.program.index')->with('success', __('Request Cancel Successfully.'));
    }

    public function requestedAmountStore(Request $request, $id)
    {
        $order = new TransactionOrder();
        $order->req_amount = $request->request_amount;
        $order->req_user_id = \Auth::user()->id;
        $order->status = 1;
        $order->date = date('Y-m-d');
        $order->save();

        return redirect()->route('refferral.program.index')->with('success', __('Request Send Successfully.'));
    }

    public function requestedAmount($id, $status)
    {
        $setting = RefferalSettings::where('created_by',1)->first();

        $transaction = TransactionOrder::find($id);

        $paidAmount = TransactionOrder::where('req_user_id',$transaction->req_user_id)->where('status' , 2)->sum('req_amount');
        $user = User::find($transaction->req_user_id);

        $netAmount = $user->commission_amount - $paidAmount;

        if($transaction->req_amount > $netAmount && $status == 1)
        {
            $transaction->status = 0;

            $transaction->save();

            return redirect()->route('refferral.program.index')->with('error', __('This request cannot be accepted because it exceeds the commission amount.'));
        }
        elseif($transaction->req_amount < isset($setting) && $setting->minimum_threshold_amount && $status == 1)
        {
            $transaction->status = 0;

            $transaction->save();
            return redirect()->route('refferral.program.index')->with('error', __('This request cannot be accepted because it less than the threshold amount.'));
        }
        elseif($status == 0)
        {
            $transaction->status = 0;

            $transaction->save();

            return redirect()->route('refferral.program.index')->with('error', __('Request Rejected Successfully.'));
        }
        else
        {
            $transaction->status = 2;

            $transaction->save();
            return redirect()->route('refferral.program.index')->with('success', __('Request Aceepted Successfully.'));
        }
    }
}
