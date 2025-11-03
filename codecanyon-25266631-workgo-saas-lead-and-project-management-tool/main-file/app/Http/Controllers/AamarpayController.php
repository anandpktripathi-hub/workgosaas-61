<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Utility;
use App\Models\UserCoupon;
use Illuminate\Http\Request;
use App\Models\InvoicePayment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class AamarpayController extends Controller
{
    public function pay(Request $request)
    {
        $url = 'https://sandbox.aamarpay.com/request.php';
        $payment_setting = Utility::payment_settings();
        $aamarpay_store_id = $payment_setting['aamarpay_store_id'];
        $aamarpay_signature_key = $payment_setting['aamarpay_signature_key'];
        $aamarpay_description = $payment_setting['aamarpay_description'];
        $currency = !empty($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';
        $planID = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $authuser = Auth::user();
        $plan = Plan::find($planID);
        if ($plan) {
            $get_amount = $plan->price;

            // if (Auth::user()->phone == null) {
            //     return redirect()->back()->with('failed', __('Please add phone number to your profile.'));
            // }
            try {
                if (!empty($request->coupon)) {
                    $coupons = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                    if (!empty($coupons)) {
                        $usedCoupun = $coupons->used_coupon();
                        $discount_value = ($plan->price / 100) * $coupons->discount;
                        $get_amount = $plan->price - $discount_value;

                        if ($coupons->limit == $usedCoupun) {
                            return redirect()->back()->with('error', __('This coupon code has expired.'));
                        }
                        if ($get_amount <= 0) {
                            $authuser = \Auth::user();
                            $authuser->plan = $plan->id;
                            $authuser->save();
                            $assignPlan = $authuser->assignPlan($plan->id);
                            if ($assignPlan['is_success'] == true && !empty($plan)) {
                                if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                                    try {
                                        $authuser->cancel_subscription($authuser->id);
                                    } catch (\Exception $exception) {
                                        Log::debug($exception->getMessage());
                                    }
                                }
                                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                                $userCoupon = new UserCoupon();
                                $userCoupon->user = $authuser->id;
                                $userCoupon->coupon = $coupons->id;
                                $userCoupon->order = $orderID;
                                $userCoupon->save();
                                Order::create(
                                    [
                                        'order_id' => $orderID,
                                        'name' => null,
                                        'email' => null,
                                        'card_number' => null,
                                        'card_exp_month' => null,
                                        'card_exp_year' => null,
                                        'plan_name' => $plan->name,
                                        'plan_id' => $plan->id,
                                        'price' => $get_amount == null ? 0 : $get_amount,
                                        'price_currency' => !empty($payment_setting['currency']) ? $payment_setting['currency'] : 'USD',
                                        'txn_id' => '',
                                        'payment_type' => 'Aamarpay',
                                        'payment_status' => 'success',
                                        'receipt' => null,
                                        'user_id' => $authuser->id,
                                    ]
                                );
                                $assignPlan = $authuser->assignPlan($plan->id);
                                return redirect()->route('plans.index')->with('success', __('Plan Successfully Activated'));
                            }
                        }
                    } else {
                        return redirect()->back()->with('error', __('This coupon code is invalid or has expired.'));
                    }
                }
                $coupon = (empty($request->coupon)) ? "0" : $request->coupon;
                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                $fields = array(
                    'store_id' => $aamarpay_store_id,
                    //store id will be aamarpay,  contact integration@aamarpay.com for test/live id
                    'amount' => $get_amount,
                    //transaction amount
                    'payment_type' => '',
                    //no need to change
                    'currency' => $currency,
                    //currenct will be USD/BDT
                    'tran_id' => $orderID,
                    //transaction id must be unique from your end
                    'cus_name' => $authuser->name,
                    //customer name
                    'cus_email' => $authuser->email,
                    //customer email address
                    'cus_add1' => '',
                    //customer address
                    'cus_add2' => '',
                    //customer address
                    'cus_city' => '',
                    //customer city
                    'cus_state' => '',
                    //state
                    'cus_postcode' => '',
                    //postcode or zipcode
                    'cus_country' => '',
                    //country
                    'cus_phone' => '1234567890',
                    //customer phone number
                    'success_url' => route('pay.aamarpay.success', Crypt::encrypt(['response'=>'success','coupon' => $coupon, 'plan_id' => $plan->id, 'price' => $get_amount, 'order_id' => $orderID])),
                    //your success route
                    'fail_url' => route('pay.aamarpay.success', Crypt::encrypt(['response'=>'failure','coupon' => $coupon, 'plan_id' => $plan->id, 'price' => $get_amount, 'order_id' => $orderID])),
                    //your fail route
                    'cancel_url' => route('pay.aamarpay.success', Crypt::encrypt(['response'=>'cancel'])),
                    //your cancel url
                    'signature_key' => $aamarpay_signature_key,
                    'desc' => $aamarpay_description,
                ); //signature key will provided aamarpay, contact integration@aamarpay.com for test/live signature key


                $fields_string = http_build_query($fields);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_VERBOSE, true);
                curl_setopt($ch, CURLOPT_URL, $url);

                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
                curl_close($ch);

                $this->redirect_to_merchant($url_forward);
            } catch (\Exception $e) {

                return redirect()->back()->with('error', $e);
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }

    }

    function redirect_to_merchant($url)
    {

        $token = csrf_token();
        ?>
        <html xmlns="http://www.w3.org/1999/xhtml">

        <head>
            <script type="text/javascript">
                function closethisasap() { document.forms["redirectpost"].submit(); }
            </script>
        </head>

        <body onLoad="closethisasap();">

            <form name="redirectpost" method="post" action="<?php echo 'https://sandbox.aamarpay.com/' . $url; ?>">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
            </form>
        </body>

        </html>
        <?php
        exit;
    }

    public function aamarpaysuccess($data, Request $request)
    {
        $payment_setting = Utility::payment_settings();
        $data = Crypt::decrypt($data);
        $user = \Auth::user();

        if ($data['response'] == "success")
        {
            $plan = Plan::find($data['plan_id']);
            $couponCode = $data['coupon'];
            $getAmount = $data['price'];
            $orderID = $data['order_id'];
            if ($couponCode != 0) {
                $coupons = Coupon::where('code', strtoupper($couponCode))->where('is_active', '1')->first();
                $request['coupon_id'] = $coupons->id;
            } else {
                $coupons = null;
            }

            $order = new Order();
            $order->order_id = $orderID;
            $order->name = $user->name;
            $order->card_number = '';
            $order->card_exp_month = '';
            $order->card_exp_year = '';
            $order->plan_name = $plan->name;
            $order->plan_id = $plan->id;
            $order->price = $getAmount;
            $order->price_currency = !empty($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';
            $order->payment_type = __('Aamarpay');
            $order->payment_status = 'success';
            $order->txn_id = '';
            $order->receipt = '';
            $order->user_id = $user->id;
            $order->save();

            $assignPlan = $user->assignPlan($plan->id);
            Utility::referralTransaction($plan);

            $coupons = Coupon::find($request->coupon_id);
            if (!empty($request->coupon_id)) {
                if (!empty($coupons)) {
                    $userCoupon = new UserCoupon();
                    $userCoupon->user = $user->id;
                    $userCoupon->coupon = $coupons->id;
                    $userCoupon->order = $orderID;
                    $userCoupon->save();
                    $usedCoupun = $coupons->used_coupon();
                    if ($coupons->limit <= $usedCoupun) {
                        $coupons->is_active = 0;
                        $coupons->save();
                    }
                }
            }

            if ($assignPlan['is_success']) {
                return redirect()->route('plans.index')->with('success', __('Plan activated Successfully.'));
            } else {
                return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
            }
        }
        elseif ($data['response'] == "cancel")
        {
            return redirect()->route('plans.index')->with('error', __('Your payment is cancel'));
        }
        else {
            return redirect()->route('plans.index')->with('error', __('Your Transaction is fail please try again'));
        }

    }

    public function payWithAamarpay(Request $request,$slug){
        try {
            $url = 'https://sandbox.aamarpay.com/request.php';
            $invoice = Invoice::find($request->invoice_id);
            $user = User::where('id',$invoice->created_by)->first();
            $companyPaymentSetting = Utility::invoice_payment_settings($user->id);
            $currency = $companyPaymentSetting['currency'];

            if ($invoice) {
                $get_amount = $request->amount;

                try {

                    $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                    $fields = array(
                        'store_id' => $companyPaymentSetting['aamarpay_store_id'],
                        //store id will be aamarpay,  contact integration@aamarpay.com for test/live id
                        'amount' => $get_amount,
                        //transaction amount
                        'payment_type' => '',
                        //no need to change
                        'currency' => $currency,
                        //currenct will be USD/BDT
                        'tran_id' => $orderID,
                        //transaction id must be unique from your end
                        'cus_name' => $user['name'],
                        //customer name
                        'cus_email' => $user['email'],
                        //customer email address
                        'cus_add1' => '',
                        //customer address
                        'cus_add2' => '',
                        //customer address
                        'cus_city' => '',
                        //customer city
                        'cus_state' => '',
                        //state
                        'cus_postcode' => '',
                        //postcode or zipcode
                        'cus_country' => '',
                        //country
                        'cus_phone' => '1234567890',
                        //customer phone number
                        'success_url' => route('store.pay.aamarpay.success', Crypt::encrypt(['response'=>'success','slug' => $slug, 'price' => $get_amount, 'invoice_id' => $invoice->id])),
                        //your success route
                        'fail_url' => route('store.pay.aamarpay.success', Crypt::encrypt(['response'=>'failure','slug' => $slug, 'price' => $get_amount, 'order_id' => $orderID])),
                        //your fail route
                        'cancel_url' => route('store.pay.aamarpay.success', Crypt::encrypt(['response'=>'cancel', 'invoice_id' => $invoice->id, 'price' => $get_amount,])),
                        //your cancel url
                        'signature_key' => $companyPaymentSetting['aamarpay_signature_key'],
                        'desc' => $companyPaymentSetting['aamarpay_description'],
                    ); //signature key will provided aamarpay, contact integration@aamarpay.com for test/live signature key

                    $fields_string = http_build_query($fields);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_VERBOSE, true);
                    curl_setopt($ch, CURLOPT_URL, $url);

                    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
                    curl_close($ch);
                    $this->redirect_to_merchant($url_forward);
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', $e);
                }

            } else {
                return redirect()->back()->with('error', __('product is not found.'));
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', __($e->getMessage()));
        }

    }
    public function storeAamarpaysuccess($data,Request $request){
        $data = Crypt::decrypt($data);
        if ($data['response'] == "success")
        {
            $invoice_id = $data['invoice_id'];
            $invoice = Invoice::find($invoice_id);
            $user = User::where('id',$invoice->created_by)->first();
            $companyPaymentSetting = Utility::invoice_payment_settings($user->id);
            $getAmount = $data['price'];

            $invoice_payment                  = new InvoicePayment();
            $invoice_payment->transaction_id  = app('App\Http\Controllers\InvoiceController')->transactionNumber($user->id);
            $invoice_payment->invoice_id      = $invoice_id;
            $invoice_payment->amount          = $data['price'];
            $invoice_payment->date            = date('Y-m-d');;
            $invoice_payment->payment_id      = 0;
            $invoice_payment->payment_type    = 'Aamarpay';
            $invoice_payment->client_id       = $user->id;
            $invoice_payment->notes           = '';
            $invoice_payment->save();

            $total_amount =  $invoice->getDue();

            if(($invoice->getDue() - $invoice_payment->amount) == 0)
            {
                $invoice->status = 2;
                $invoice->save();
            }
            else{
                $invoice->status = 3;
                $invoice->save();
            }

            $settings  = Utility::settingsById($invoice_id);

            $uArr = [
                'invoice_id' => Utility::invoiceNumberFormat($invoice->invoice_id),
                'paid_amount' => $invoice_payment->amount,
                'remaining_amount' => $total_amount,
            ];

            if (isset($settings['invoicest_notificaation']) && $settings['invoicest_notificaation'] == 1) {
                Utility::send_slack_msg('invoice_payment', $uArr, $user->id);
            }

            if (isset($settings['telegram_invoicest_notificaation']) && $settings['telegram_invoicest_notificaation'] == 1) {
                Utility::send_telegram_msg('invoice_payment' ,$uArr, $user->id);
            }

            $module ='Invoice Status Update';
            $webhook=  Utility::webhookSetting($module, $user->id);

            if($webhook)
            {
                $parameter = json_encode($invoice);
                // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                $status = Utility::WebhookCall($webhook['url'],$parameter,$webhook['method']);
                if($status == true)
                {
                    return redirect()->back()->with('success', __('Payment added Successfully!'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Webhook call failed.'));
                }
            }

            // $msg = redirect()->route('store-complete.complete', [$store->slug, Crypt::encrypt($order->id)]
            // )->with('success', __('Transaction has been success'));

            if(Auth::check()) {
                $msg = redirect()->route('invoices.show', $invoice_id)->with('success', __('Transaction has been success.'));
            }
            else
            {
                $msg = redirect()->route('pay.invoice',\Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('success', __('Transaction has been success.'));
            }

            return $msg;

        }
        elseif ($data['response'] == "cancel")
        {
            return redirect()->back()->with('error', __('Your payment is cancel.'));
        }
        else {
            return redirect()->back()->with('error', __('Your Transaction is fail please try again.'));
        }

    }
}
