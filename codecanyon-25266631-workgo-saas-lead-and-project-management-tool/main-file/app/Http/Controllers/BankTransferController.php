<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Utility;
use App\Models\UserCoupon;
use App\Models\Invoice;
use App\Models\InvoiceBankTransfer;
use App\Models\InvoicePayment;
use Illuminate\Support\Facades\Storage;

class BankTransferController extends Controller
{
    public $currancy;
    public function store(Request $request){

        $planID         = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $plan           = Plan::find($planID);
        $authuser       = Auth::user();
        $coupon_id      = '';
        $user = Auth::user();
        $orderID = time();

        $validator = Validator::make(
            $request->all(), [
                               'payment_receipt' => 'required',
                           ]
        );

        if($validator->fails())
        {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $check = Order::where('plan_id' , $plan->id)->where('payment_status' , 'Pending')->where('user_id', Auth::user()->id)->first();
        if($check){
            return redirect()->route('plans.index')->with('error', __('You already send Payment request to this plan.'));
        }

        $dir = storage_path() . '/' . 'payment_receipt';
        if (!is_dir($dir)) {
            File::makeDirectory($dir, $mode = 0777, true, true);
        }
        $file_path = $request->payment_receipt->getClientOriginalName();
        $file = $request->file('payment_receipt');
        $file->move($dir, $file_path);

        if($plan){
            $plan->discounted_price = false;
            $price                  = $plan->price;

            if(isset($request->coupon) && !empty($request->coupon))
            {
                $request->coupon = trim($request->coupon);
                $coupons         = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                if(!empty($coupons))
                {
                    $usedCoupun             = $coupons->used_coupon();
                    $discount_value         = ($price / 100) * $coupons->discount;
                    $plan->discounted_price = $price - $discount_value;

                    // $coupons = Coupon::find($request->coupon);
                    if(!empty($coupons))
                    {
                        $userCoupon         = new UserCoupon();
                        $userCoupon->user   = $user->id;
                        $userCoupon->coupon = $coupons->id;
                        $userCoupon->order  = $orderID;
                        $userCoupon->save();

                        $usedCoupun = $coupons->used_coupon();
                        if($coupons->limit <= $usedCoupun)
                        {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                    }

                    if($usedCoupun >= $coupons->limit)
                    {
                        return Utility::error_res( __('This coupon code has expired.'));
                    }
                    $price = $price - $discount_value;
                    $coupon_id = $coupons->id;
                }
                else
                {
                    return Utility::error_res( __('This coupon code is invalid or has expired.'));
                }
            }

            $order                 = new Order();
            $order->order_id       = $orderID;
            $order->name           = $user->name;
            $order->card_number    = '';
            $order->card_exp_month = '';
            $order->card_exp_year  = '';
            $order->plan_name      = $plan->name;
            $order->plan_id        = $plan->id;
            $order->price          = isset($coupons) ? $plan->discounted_price : $plan->price;
            $order->price_currency = $this->currancy;
            $order->txn_id         = isset($request->TXNID) ? $request->TXNID : '';
            $order->payment_type   = __('Bank Transfer');
            $order->payment_status = 'Pending';
            $order->receipt        = $file_path;
            $order->user_id        = $user->id;
            $order->save();

            return redirect()->route('plans.index')->with('success', __('Plan payment request send successfully!'));
        }
    }

    public function approve($id, $approval){
        if($approval == 1){
            $order = Order::find($id);
            $user = User::find($order->user_id);
            $pn       = Plan::find($order->plan_id);

            $user->plan = $order->plan_id;
            $user->save();

            $order->payment_status = 'Approval';
            $order->save();

            $assignPlan = $user->assignPlan($order->plan_id, $pn->duration);

            return redirect()->back()->with('success', 'Plan Assign Successfully');
        }
    }

    public function reject($id, $approval){
        if($approval == 0){
            $order = Order::find($id);

            $order->payment_status = 'Rejected';
            $order->save();

            return redirect()->back()->with('error', 'Plan Rejected Successfully');
        }
    }

    public function invoicepaywithbanktransfer(Request $request){
        $validator = Validator::make(
            $request->all(), [
                'payment_receipt' => 'required',
                'amount'         => 'required',
            ]
        );

        if($validator->fails()) {
            $message = $validator->getMessageBag();

            return redirect()->back()->with('error', $message->first());
        }

        $invoice = Invoice::find($request->invoice_id);
        $user    = User::find($invoice->created_by);
        $orderID = time();

        if($invoice){

            if(!empty($request->payment_receipt))
            {
                //storage limit
                $image_size = $request->file('payment_receipt')->getSize();
                $result = Utility::updateStorageLimit($user->id, $image_size);
                if($result==1)
                {
                $dir = storage_path() . '/uploads/' . 'payment_receipt';

                if (!is_dir($dir)) {
                    File::makeDirectory($dir, $mode = 0777, true, true);
                }

                $file_path = $request->payment_receipt->getClientOriginalName();
                $file = $request->file('payment_receipt');
                $file->move($dir, $file_path);

                // if($result==1)
                // {
                    // $fileName = time() . "_" . $request->payment_receipt->getClientOriginalName();
                    // $dir      = 'uploads/order';
                    // $path     = Utility::upload_file($request,'payment_receipt',$fileName,$dir,[]);
                // }
                // else
                // {
                    // $fileName ='';
                }
            }

            InvoiceBankTransfer::create(
                [
                    'invoice_id' => $invoice->id,
                    'order_id'   => $orderID,
                    'amount'     => $request->amount,
                    'status'     => 'Pending',
                    'date'       => date('Y-m-d'),
                    'receipt'    => $file_path,
                    'created_by' => $user->id,
                ]
            );

            return redirect()->back()->with('success', 'Invoice Payment request send successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Invoice Payment request not send.');
        }
    }

    public function action($id){

        $invoiceBankTransfer     = InvoiceBankTransfer::find($id);
        $invoice                 = Invoice::find($invoiceBankTransfer->invoice_id);
        $user                    = $invoiceBankTransfer->created_by;
        $company_payment_setting = Utility::invoice_payment_settings($user);

        return view('invoices.action', compact('invoiceBankTransfer', 'invoice', 'user', 'company_payment_setting'));
    }

    public function invoicechangestatus(Request $request, $invoice_id){
        $invoiceBankTransfer = InvoiceBankTransfer::find($request->order_id);
        $invoice             = Invoice::find($invoiceBankTransfer->invoice_id);
        $invoice_receipt = $invoiceBankTransfer->receipt;
        if(Auth::check())
        {
            $user = Auth::user();
        }
        else
        {
            $user=User::where('id',$invoice->created_by)->first();
        }

        if($request->status == 'Approval') {
            $invoiceBankTransfer->status = $request->status;
            $payments = InvoicePayment::create(
                [
                    'transaction_id' => app('App\Http\Controllers\InvoiceController')->transactionNumber($user->id),
                    'client_id'      => $user->id,
                    'invoice_id'     => $invoice->id,
                    'amount'         => $invoiceBankTransfer->amount,
                    'date'           => date('Y-m-d'),
                    'payment_id'     => 0,
                    'payment_type'   => __('Bank Transfer'),
                    'notes'          => '',
                    'receipt'        => $invoice_receipt,
                ]
            );
            
            $invoiceBankTransfer->delete();
        }
        else{
            $invoiceBankTransfer->status = 'Rejected';

            if (Storage::exists($invoice_receipt)) {
                Storage::delete('uploads/payment_receipt/' . $invoice_receipt);
            }

            $invoiceBankTransfer->save();
        }

        return redirect()->back()->with('success', 'Invoice Payment request status updated Successfully.');
    }

    public function banktransferdestroy($invoice_id, $bank_transfer_id){
        $bank = InvoiceBankTransfer::find($bank_transfer_id);
        $path = storage_path('uploads/payment_receipt/' . $bank->receipt);

        $result = Utility::changeStorageLimit(Auth::user()->creatorId(), $path);
        $bank->delete();

        return redirect()->back()->with('success', 'Invoice Payment request deleted successfully.');
    }
}
