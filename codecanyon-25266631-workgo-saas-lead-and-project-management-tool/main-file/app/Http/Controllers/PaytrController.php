<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Models\UserCoupon;
use App\Models\Utility;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PaytrController extends Controller{
    public function PlanpayWithPaytr(Request $request)
    {
        $payment_setting = Utility::payment_settings();
        $paytr_merchant_id = $payment_setting['paytr_merchant_id'];
        $paytr_merchant_key = $payment_setting['paytr_merchant_key'];
        $paytr_merchant_salt = $payment_setting['paytr_merchant_salt'];
        $currency =!empty($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';
        $planID = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $authuser = Auth::user();
        $plan = Plan::find($planID);

        if ($plan) {
            $get_amount = $plan->price;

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
                        $authuser = Auth::user();
                        $authuser->plan = $plan->id;
                        $authuser->save();
                        $assignPlan = $authuser->assignPlan($plan->id);
                        if ($assignPlan['is_success'] == true && !empty($plan)) {
                            if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                                try {
                                    $authuser->cancel_subscription($authuser->id);
                                } catch (\Exception $exception) {
                                    \Log::debug($exception->getMessage());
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
                                    'price_currency' => !empty($currency) ? $currency : 'USD',
                                    'txn_id' => '',
                                    'payment_type' => 'PayTR',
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
            try {
                $coupon = (empty($request->coupon)) ? "0" : $request->coupon;

                $merchant_id    = $paytr_merchant_id;
                $merchant_key   = $paytr_merchant_key;
                $merchant_salt  = $paytr_merchant_salt;

                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

                $store_id = $authuser->current_store;

                $store = null;
                $email = $authuser->email;
                $payment_amount = $get_amount;
                $merchant_oid = $orderID;
                $user_name = $authuser->name;
                $user_address = !empty($store->address) ? $store->address : 'no address';
                $user_phone = !empty($store->whatsapp_number) ? $store->whatsapp : '0000000000';

                $user_basket = base64_encode(json_encode(array(
                    array("Plan", $payment_amount, 1),
                )));

                if (isset($_SERVER["HTTP_CLIENT_IP"])) {
                    $ip = $_SERVER["HTTP_CLIENT_IP"];
                } elseif (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
                    $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
                } else {
                    $ip = $_SERVER["REMOTE_ADDR"];
                }

                $user_ip = $ip;
                $timeout_limit = "30";
                $debug_on = 1;
                $test_mode = 0;
                $no_installment = 0;
                $max_installment = 0;
                $currency = !empty($currency) ? $currency : 'USD';

                $payment_amount = $payment_amount * 100;
                $hash_str = $merchant_id . $user_ip . $merchant_oid . $email . $payment_amount . $user_basket . $no_installment . $max_installment . $currency . $test_mode;
                $paytr_token = base64_encode(hash_hmac('sha256', $hash_str . $merchant_salt, $merchant_key, true));

                $request['orderID'] = $orderID;
                $request['plan_id'] = $plan->id;
                $request['price'] = $get_amount;
                $request['payment_status'] = 'failed';
                $payment_failed = $request->all();
                $request['payment_status'] = 'success';
                $payment_success = $request->all();

                $post_vals = array(
                    'merchant_id' => $merchant_id,
                    'user_ip' => $user_ip,
                    'merchant_oid' => $merchant_oid,
                    'email' => $email,
                    'payment_amount' => $payment_amount,
                    'paytr_token' => $paytr_token,
                    'user_basket' => $user_basket,
                    'debug_on' => $debug_on,
                    'no_installment' => $no_installment,
                    'max_installment' => $max_installment,
                    'user_name' => $user_name,
                    'user_address' => $user_address,
                    'user_phone' => $user_phone,
                    'merchant_ok_url' => route('pay.paytr.successed', $payment_success),
                    'merchant_fail_url' => route('pay.paytr.successed', $payment_failed),
                    'timeout_limit' => $timeout_limit,
                    'currency' => $currency,
                    'test_mode' => $test_mode
                );

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, "https://www.paytr.com/odeme/api/get-token");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_vals);
                curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 20);

                $result = @curl_exec($ch);

                if (curl_errno($ch)) {
                    die("PAYTR IFRAME connection error. err:" . curl_error($ch));
                }

                curl_close($ch);

                $result = json_decode($result, 1);

                if ($result['status'] == 'success') {
                    $token = $result['token'];
                } else {
                    return redirect()->route('plans.index')->with('error', $result['reason']);
                }
                return view('plan.paytr', compact('token'));
            } catch (\Throwable $th) {
                return redirect()->route('plans.index')->with('error', $th->getMessage());
            }
        }
    }

    public function paytrsuccess(Request $request)
    {
        $payment_setting = Utility::payment_settings();
        if ($request->payment_status == "success") {
            try {
                $user = Auth::user();
                $planID = $request->plan_id;
                $plan = Plan::find($planID);
                $couponCode = $request->coupon;
                $getAmount = $request->price;

                if ($couponCode != 0) {
                    $coupons = Coupon::where('code', strtoupper($couponCode))->where('is_active', '1')->first();
                    $request['coupon_id'] = $coupons->id;
                } else {
                    $coupons = null;
                }

                $order = new Order();
                $order->order_id = $request->orderID;
                $order->name = $user->name;
                $order->card_number = '';
                $order->card_exp_month = '';
                $order->card_exp_year = '';
                $order->plan_name = $plan->name;
                $order->plan_id = $plan->id;
                $order->price = $getAmount;
                $order->price_currency = $payment_setting['currency'];
                $order->txn_id = $request->orderID;
                $order->payment_type = __('PayTR');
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
                        $userCoupon->order = $request->orderID;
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
            } catch (Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e));
            }
        } else {
            return redirect()->route('plans.index')->with('success', __('Your Transaction is fail please try again.'));
        }
    }

    public function PayWithPaytr(Request $request, $id)
    {
        $invoice = Invoice::find($id);

        if(Auth::check()) {
            $user=Auth::user();
        }
        else {
            $user= User::where('id',$invoice->created_by)->first();
        }

        if (!empty($invoice)) {
            try {
                $userdetail = new User();
                // $store = Store::where('slug', $slug)->first();

                // $userdetail['store_id'] = $store->id;
                $userdetail['name']   = $request->name;
                $userdetail['email']  = $request->email;
                $userdetail['phone']  = $request->phone;

                $userdetail['custom_field_title_1'] = $request->custom_field_title_1;
                $userdetail['custom_field_title_2'] = $request->custom_field_title_2;
                $userdetail['custom_field_title_3'] = $request->custom_field_title_3;
                $userdetail['custom_field_title_4'] = $request->custom_field_title_4;


                $userdetail['billing_address']  = $request->billing_address;
                $userdetail['shipping_address'] = !empty($request->shipping_address) ? $request->shipping_address : '-';
                $userdetail['special_instruct'] = $request->special_instruct;

                $companyPaymentSetting = Utility::invoice_payment_settings($invoice->created_by);
                $paytr_merchant_id = $companyPaymentSetting['paytr_merchant_id'];
                $paytr_merchant_key = $companyPaymentSetting['paytr_merchant_key'];
                $paytr_merchant_salt = $companyPaymentSetting['paytr_merchant_salt'];
                $total_tax = $sub_total = $total = $sub_tax = 0;
                $total        = 0;
                $sub_tax      = 0;
                $sub_total    = 0;
                $product_name = [];
                $product_id   = [];
                $totalprice   = 0;
                $tax_name     = [];

                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

                $payment_amount = (float)($totalprice);
                $merchant_oid   = $orderID;
                $user_name      = $user->name;
                $user_address   = !empty($store->address) ? $store->address : 'no address';
                $user_phone     = !empty($store->whatsapp_number) ? $store->whatsapp : '0000000000';

                $user_basket = base64_encode(json_encode(array(
                    array("Product", $payment_amount, 1),
                )));

                if (isset($_SERVER["HTTP_CLIENT_IP"])) {
                    $ip = $_SERVER["HTTP_CLIENT_IP"];
                } elseif (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
                    $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
                } else {
                    $ip = $_SERVER["REMOTE_ADDR"];
                }

                $merchant_id    = $paytr_merchant_id;
                $merchant_key   = $paytr_merchant_key;
                $merchant_salt  = $paytr_merchant_salt;

                $user_ip = $ip;
                $timeout_limit = "30";
                $debug_on = 1;
                $test_mode = 0;
                $no_installment = 0;
                $max_installment = 0;
                $currency = "TL";
                $payment_amount = $request->amount * 100 ;
                $email = $user->email;
                $hash_str = $merchant_id . $user_ip . $merchant_oid . $email .$payment_amount . $user_basket . $no_installment . $max_installment . $currency . $test_mode;
                $paytr_token = base64_encode(hash_hmac('sha256', $hash_str . $merchant_salt, $merchant_key, true));
                $request['store_payment_status'] = 'failed';
                $status = $request->all();
                $payment_failed = $status['store_payment_status'];
                $request['store_payment_status'] = 'success';
                $status = $request->all();
                $payment_success = $status['store_payment_status'];

                $post_vals = array(
                    'merchant_id'       => $merchant_id,
                    'user_ip'           => $user_ip,
                    'email'             => $email,
                    'user_name'         => $user_name,
                    'merchant_oid'      => $merchant_oid,
                    'payment_amount'    => $payment_amount,
                    'paytr_token'       => $paytr_token,
                    'user_basket'       => $user_basket,
                    'debug_on'          => $debug_on,
                    'no_installment'    => $no_installment,
                    'max_installment'   => $max_installment,
                    'user_address'      => $user_address,
                    'user_phone'        => $user_phone,
                    'merchant_ok_url'   => url('paytr/success',  Crypt::encrypt(['status' => $payment_success, 'invoice' => $invoice->id ,'amount'            => $request->amount])),
                    'merchant_fail_url' => url('paytr/success', $payment_failed),
                    'timeout_limit'     => $timeout_limit,
                    'currency'          => $currency,
                    'test_mode'         => $test_mode
                );

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, "https://www.paytr.com/odeme/api/get-token");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_vals);
                curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 20);

                $result = @curl_exec($ch);

                if (curl_errno($ch)) {
                    die("PAYTR IFRAME connection error. err:" . curl_error($ch));
                }

                curl_close($ch);

                $result = json_decode($result, 1);
                if ($result['status'] == 'success') {
                    $token = $result['token'];
                } else {
                    return redirect()->back()->with('error', $result['reason']);
                }

                return view('plan.paytr', compact('token'));
            // }
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        }
    }

    public function paytrsuccessCallback(Request $request, $data)
    {
        $data = Crypt::decrypt($data);
        if ($data['status'] == "success") {

            try {
                $invoice_id = $data['invoice'];
                $invoice = Invoice::find($invoice_id);
                $user = User::where('id',$invoice->created_by)->first();
                $companyPaymentSetting = Utility::invoice_payment_settings($user->id);
                $getAmount = $data['amount'];

                $invoice_payment                  = new InvoicePayment();
                $invoice_payment->transaction_id  = app('App\Http\Controllers\InvoiceController')->transactionNumber($user->id);
                $invoice_payment->invoice_id      = $invoice_id;
                $invoice_payment->amount          = $data['amount'];
                $invoice_payment->date            = date('Y-m-d');;
                $invoice_payment->payment_id      = 0;
                $invoice_payment->payment_type    = 'PayTR';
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
            if(Auth::check()) {
                $msg = redirect()->route('invoices.show', $invoice_id)->with('success', __('Transaction has been success.'));
            }
            else
            {
                $msg = redirect()->route('pay.invoice',\Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('success', __('Transaction has been success.'));
            }
            // $msg = redirect()->route( 'store-complete.complete', [ $store->slug, Crypt::encrypt($order->id),]
            //     )->with('success', __('Transaction has been success'));

                return $msg;
            } catch (Exception $e) {
                return redirect()->back()->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->back()->with('success', __('Your Transaction is fail please try again.'));
        }
    }
}
