<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Deal;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Plan;
use App\Models\Referral;
use App\Models\Transactions;
use App\Models\User;
use App\Models\UserCoupon;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class OzowController extends Controller
{
    function generate_request_hash_check($inputString)
    {
        $stringToHash = strtolower($inputString);
        // echo "Before Hashcheck: " . $stringToHash . "\n";
        return $this->get_sha512_hash($stringToHash);
    }

    function get_sha512_hash($stringToHash)
    {
        return hash('sha512', $stringToHash);
    }

    public function planPayWithOzow(Request $request)
    {
        $planID                 = Crypt::decrypt($request->plan_id);
        $payment_setting        = Utility::payment_settings();
        $currency               = $payment_setting['currency'] ?? 'ZAR';
        if ($currency != 'ZAR') {
            return redirect()->route('plans.index')->with('error', __('Your currency is not ZAR'));
        }
        $plan                   = Plan::find($planID);
        $coupon_id              = '0';
        $net                    = round((float)$plan->price);
        $get_amount             = intval($net);
        $coupon_code            = null;
        $discount_value         = null;
        $coupons                = Coupon::where('code', $request->coupon)->where('is_active', '1')->first();

        $admin_settings         = Utility::payment_settings();
        if ($request->coupon_code) {
            $plan_price         = CheckCoupon($request->coupon_code, $get_amount, $plan->id);
        }
        $net                    = round((float)$plan->price);
        $get_amount             = intval($net);
        $orderID                = strtoupper(str_replace('.', '', uniqid('', true)));

        if ($plan) {
            try {
                if ($coupons) {
                    $coupon_code = $coupons->code;
                    $usedCoupun  = $coupons->used_coupon();
                    if ($coupons->limit == $usedCoupun) {
                        $res_data['error'] = __('This coupon code has expired.');
                    } else {
                        $discount_value = ($get_amount / 100) * $coupons->discount;
                        $get_amount     = $get_amount - $discount_value;

                        if ($get_amount < 0) {
                            $get_amount = $plan->price;
                        }
                        $coupon_id = $coupons->id;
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
                            $orderID    = strtoupper(str_replace('.', '', uniqid('', true)));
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
                                    'price_currency' => $currency,
                                    'txn_id' => '',
                                    'payment_type' => 'Ozow',
                                    'payment_status' => 'succeeded',
                                    'receipt' => null,
                                    'user_id' => $authuser->id,
                                ]
                            );
                            $assignPlan = $authuser->assignPlan($plan->id);

                            return redirect()->route('plans.index')->with('success', __('Plan Successfully Activated'));
                        }
                    }
                }

                $siteCode       = isset($admin_settings['company_ozow_site_key']) ? $admin_settings['company_ozow_site_key'] : '';
                $privateKey     = isset($admin_settings['company_ozow_private_key']) ? $admin_settings['company_ozow_private_key'] : '';
                $apiKey         = isset($admin_settings['company_ozow_api_key']) ? $admin_settings['company_ozow_api_key'] : '';
                $isTest         = isset($admin_settings['company_ozow_mode']) && $admin_settings['company_ozow_mode'] == 'sandbox'  ? 'true' : 'false';
                $plan_id        = $plan->id;
                $countryCode    = "ZA";
                $currencyCode   = $payment_setting['currency'] ?? 'ZAR';
                $amount         = $get_amount;
                $bankReference  = time().'FKU';
                $transactionReference = time();

                $cancelUrl  = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $errorUrl   = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $successUrl = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);
                $notifyUrl  = route('plan.get.ozow.status', [
                                    $plan_id,
                                    'amount' => $get_amount,
                                    'coupon_code' => $request->coupon_code,
                                ]);

                // Calculate the hash with the exact same data being sent
                $inputString    = $siteCode . $countryCode . $currencyCode . $amount . $transactionReference . $bankReference . $cancelUrl . $errorUrl . $successUrl . $notifyUrl . $isTest . $privateKey;
                $hashCheck      = $this->generate_request_hash_check($inputString);

                $data = [
                    "countryCode"           => $countryCode,
                    "amount"                => $amount,
                    "transactionReference"  => $transactionReference,
                    "bankReference"         => $bankReference,
                    "cancelUrl"             => $cancelUrl,
                    "currencyCode"          => $currencyCode,
                    "errorUrl"              => $errorUrl,
                    "isTest"                => $isTest,
                    "notifyUrl"             => $notifyUrl,
                    "siteCode"              => $siteCode,
                    "successUrl"            => $successUrl,
                    "hashCheck"             => $hashCheck,
                ];

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL             => 'https://api.ozow.com/postpaymentrequest',
                    CURLOPT_RETURNTRANSFER  => true,
                    CURLOPT_ENCODING        => '',
                    CURLOPT_MAXREDIRS       => 10,
                    CURLOPT_TIMEOUT         => 0,
                    CURLOPT_FOLLOWLOCATION  => true,
                    CURLOPT_HTTP_VERSION    => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST   => 'POST',
                    CURLOPT_POSTFIELDS      => json_encode($data),
                    CURLOPT_HTTPHEADER      => array(
                        'Accept: application/json',
                        'ApiKey: '.$apiKey,
                        'Content-Type: application/json'
                    ),
                ));

                $response = curl_exec($curl);
                curl_close($curl);
                $json_attendance = json_decode($response, true);

                if (isset($json_attendance['url']) && $json_attendance['url'] != null) {
                    return redirect()->away($json_attendance['url']);
                } else {
                    return redirect()
                        ->route('plans.index', \Illuminate\Support\Facades\Crypt::encrypt($plan->id))
                        ->with('error', $response['message'] ?? 'Something went wrong.');
                }

            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }


    public function planGetOzowStatus(Request $request, $plan_id)
    {
        $plan                   = Plan::find($plan_id);
        $user                   = Auth::user();
        $payment_setting        = Utility::payment_settings();
        $currency               = isset($payment_setting['currency']) ? $payment_setting['currency'] : '';
        $price                  = $plan->price;
        $orderID                = strtoupper(str_replace('.', '', uniqid('', true)));
        Utility::referralTransaction($plan);

        if ($plan) {
            $admin_settings     = Utility::payment_settings();
            try {
                if (isset($request['Status']) && $request['Status'] == 'Complete') {
                    $order = Order::create(
                        [
                            'order_id'          => $orderID,
                            'name'              => $user->name,
                            'email'             => $user->email,
                            'card_number'       => null,
                            'card_exp_month'    => null,
                            'card_exp_year'     => null,
                            'plan_name'         => !empty($plan->name) ? $plan->name : '',
                            'plan_id'           => $plan->id,
                            'price'             => !empty($request->amount) ? $request->amount : 0,
                            'price_currency'    => $currency,
                            'txn_id'            => '',
                            'payment_type'      => __('OZOW'),
                            'payment_status'    => __('succeeded'),
                            'receipt'           => null,
                            'user_id'           => $user->id,
                        ]
                    );

                    $type       = 'Subscription';
                    $user       = User::find($user->id);
                    $coupons    = Coupon::where('id', $request->coupon_id)->where('is_active', '1')->first();

                    if (!empty($coupons)) {
                        $userCoupon         = new UserCoupon();
                        $userCoupon->user   = $user->id;
                        $userCoupon->coupon = $coupons->id;
                        $userCoupon->order  = $order->order_id;
                        $userCoupon->save();
                        $usedCoupun = $coupons->used_coupon();
                        if ($coupons->limit <= $usedCoupun) {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                    }

                    $assignPlan = $user->assignPlan($plan->id);

                    if ($assignPlan['is_success']) {
                        return redirect()->route('plans.index')->with('success', __('Plan activated Successfully.'));
                    } else {
                        return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                    }

                } else {
                    return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
                }

            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __('Transaction has been failed.'));
            }

        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }

    public function invoicePayWithOzow(Request $request)
    {
        $invoice_id        = $request->invoice_id;
        $invoice           = Invoice::find($invoice_id);
        if (Auth::check()) {
            $user          = Auth::user();
        } else {
            $user          = User::where('id', $invoice->created_by)->first();
        }
        $get_amount        = $request->amount;
        $orderID           = strtoupper(str_replace('.', '', uniqid('', true)));
        $company_settings  = Utility::invoice_payment_settings($user->id);
        $get_amount        = $request->amount;

        if ($invoice) {
            if ($get_amount > $invoice->getDue()) {
                return redirect()->back()->with('error', __('Invalid amount.'));
            } else {

                $siteCode       = isset($company_settings['company_ozow_site_key']) ? $company_settings['company_ozow_site_key'] : '';
                $privateKey     = isset($company_settings['company_ozow_private_key']) ? $company_settings['company_ozow_private_key'] : '';
                $apiKey         = isset($company_settings['company_ozow_api_key']) ? $company_settings['company_ozow_api_key'] : '';
                $isTest         = isset($company_settings['company_ozow_mode']) && $company_settings['company_ozow_mode'] == 'sandbox'  ? 'true' : 'false';

                $countryCode    = "ZA";
                $currencyCode   = $payment_setting['currency'] ?? 'ZAR';
                $amount         = $get_amount;

                $bankReference  = time().'FKU';
                $transactionReference = time();

                $cancelUrl      = route('invoice.ozow', [$invoice_id]);
                $errorUrl       = route('invoice.ozow', [$invoice_id]);
                $successUrl     = route('invoice.ozow', [$invoice_id]);
                $notifyUrl      = route('invoice.ozow', [$invoice_id]);

                // Calculate the hash with the exact same data being sent
                $inputString    = $siteCode . $countryCode . $currencyCode . $amount . $transactionReference . $bankReference . $cancelUrl . $errorUrl . $successUrl . $notifyUrl . $isTest . $privateKey;
                $hashCheck      = $this->generate_request_hash_check($inputString);

                $data = [
                    "countryCode"           => $countryCode,
                    "amount"                => $amount,
                    "transactionReference"  => $transactionReference,
                    "bankReference"         => $bankReference,
                    "cancelUrl"             => $cancelUrl,
                    "currencyCode"          => $currencyCode,
                    "errorUrl"              => $errorUrl,
                    "isTest"                => $isTest, // boolean value here is okay
                    "notifyUrl"             => $notifyUrl,
                    "siteCode"              => $siteCode,
                    "successUrl"            => $successUrl,
                    "hashCheck"             => $hashCheck,
                ];

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL             => 'https://api.ozow.com/postpaymentrequest',
                    CURLOPT_RETURNTRANSFER  => true,
                    CURLOPT_ENCODING        => '',
                    CURLOPT_MAXREDIRS       => 10,
                    CURLOPT_TIMEOUT         => 0,
                    CURLOPT_FOLLOWLOCATION  => true,
                    CURLOPT_HTTP_VERSION    => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST   => 'POST',
                    CURLOPT_POSTFIELDS      => json_encode($data),
                    CURLOPT_HTTPHEADER      => array(
                            'Accept: application/json',
                            'ApiKey: '.$apiKey,
                            'Content-Type: application/json'
                        ),
                ));

                $response = curl_exec($curl);
                curl_close($curl);
                $json_attendance = json_decode($response, true);

                if (isset($json_attendance['url']) && $json_attendance['url'] != null) {
                    return redirect()->away($json_attendance['url']);

                } else {
                    if ($request->type == 'invoice') {
                        return redirect()->route('pay.invoice',\Illuminate\Support\Facades\Crypt::encrypt($invoice_id))->with('error', $response['message'] ?? 'Something went wrong.');
                    } elseif ($request->type == 'retainer') {
                        return redirect()->route('pay.retainer',\Illuminate\Support\Facades\Crypt::encrypt($invoice_id))->with('error', $response['message'] ?? 'Something went wrong.');
                    }
                }
                return redirect()->back()->with('error', __('Unknown error occurred'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getInvoicePaymentStatus(Request $request, $invoice_id)
    {
        $invoice        = Invoice::find($invoice_id);
        if (Auth::check()) {
            $user       = Auth::user();
        } else {
            $user       = User::where('id', $invoice->created_by)->first();
        }
        $get_amount     = $request->Amount;
        $orderID        = strtoupper(str_replace('.', '', uniqid('', true)));
        $company_payment_setting = Utility::invoice_payment_settings($user->id);
        $currency       = isset($payment_setting['currency']) ? $payment_setting['currency'] : '';

        if ($invoice) {
            if (isset($request['Status']) && $request['Status'] != 'Complete') {
                return redirect()->route('invoices.show', $invoice_id)->with('error', __('Payment failed'));
            }

                $invoice_payment                 = new InvoicePayment();
                $invoice_payment->transaction_id = app('App\Http\Controllers\InvoiceController')->transactionNumber($user);
                $invoice_payment->invoice_id     = $invoice->id;
                $invoice_payment->amount         = $get_amount;
                $invoice_payment->date           = date('Y-m-d');
                $invoice_payment->payment_id     = 0;
                $invoice_payment->payment_type   = 'OZOW';
                $invoice_payment->client_id      =  $user->id;
                $invoice_payment->notes          = '';
                $invoice_payment->save();

            if(($invoice->getDue() - $invoice_payment->amount) == 0)
            {
                $invoice->status = 'paid';
                $invoice->save();
            }

            $settings = Utility::settings($invoice->created_by);

            $obj = [
                'payer_name' => ucfirst($user->name),
                'amount'  => $invoice_payment->amount,
                'payment_type' => $invoice_payment->payment_type,
            ];
            if(isset($settings['payment_notification']) && $settings['payment_notification'] ==1){
                Utility::send_slack_msg('new_payment',$obj,$invoice->created_by);
            }
            if(isset($settings['telegram_payment_notification']) && $settings['telegram_payment_notification'] ==1){
                    Utility::send_telegram_msg('new_payment',$obj,$invoice->created_by);
                }
                $module ='New Payment';
                $webhook=  Utility::webhookSetting($module,$invoice->created_by);
                if($webhook)
                {
                    $parameter = json_encode($invoice_payment);
                    // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                    $status = Utility::WebhookCall($webhook['url'],$parameter,$webhook['method']);
                }

            if (Auth::check()) {
                return redirect()->route('invoices.show', $invoice->id)->with('success', __('Invoice paid Successfully!'));
            } else {
                return redirect()->route('pay.invoice', encrypt($request->invoice_id))->with('success', __('Invoice paid Successfully!'));
            }

            } else {
                if (Auth::check()) {
                    return redirect()->route('pay.invoice', $request->invoice)->with('error', __('Invoice not found.'));
                } else {
                    return redirect()->route('pay.invoice', encrypt($request->invoice))->with('success', __('Invoice not found.'));
            }
        }

    }
}
