<?php

namespace App\Http\Controllers;

use App\Khalti\Khalti;
use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Models\UserCoupon;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class KhaltiPaymentController extends Controller
{
    public function planPayWithKhalti(Request $request)
    {
        $payment_setting = Utility::payment_settings();
        $user            = \Auth::user();
        $currency        = isset($payment_setting['currency']) ? $payment_setting['currency'] : '';
        $planID          = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $frequency       = $request->khalti_plan_frequency;
        $plan            = Plan::find($planID);
        $orderID         = strtoupper(str_replace('.', '', uniqid('', true)));
        $stripe_session  = '';
        if ($plan) {
            $get_amount  = round((float)$plan->price);
            if (!empty($request->coupon_code)) {
                $coupons = Coupon::where('code', strtoupper($request->coupon_code))->where('is_active', '1')->first();
                if (!empty($coupons)) {
                    $usedCoupun     = $coupons->used_coupon();
                    $discount_value = ($plan->price / 100) * $coupons->discount;

                    $get_amount = $plan->price - $discount_value;
                    if ($coupons->limit == $usedCoupun) {
                        return redirect()->back()->with('error', __('This coupon code has expired.'));
                    }
                    if ($get_amount <= 0) {
                        $authuser = \Auth::user();
                        $authuser->plan = $plan->id;
                        $authuser->save();
                        $assignPlan = $authuser->assignPlan($plan->id, $request->frequency);
                        if ($assignPlan['is_success'] == true && !empty($plan)) {
                            if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                                try {
                                    $authuser->cancel_subscription($authuser->id);
                                } catch (\Exception $exception) {
                                    \Log::debug($exception->getMessage());
                                }
                            }
                            $orderID               = strtoupper(str_replace('.', '', uniqid('', true)));
                            $userCoupon            = new UserCoupon();
                            $userCoupon->user      = $authuser->id;
                            $userCoupon->coupon    = $coupons->id;
                            $userCoupon->order     = $orderID;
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
                                    'payment_type' => 'Khalti',
                                    'payment_status' => 'Success',
                                    'receipt' => null,
                                    'user_id' => $authuser->id,
                                ]
                            );
                            $assignPlan = $authuser->assignPlan($plan->id, $request->frequency);

                            return $get_amount;
                        }
                    }
                } else {
                    return response()->json([
                        'success' => true, 'inputs' => __('Something into warning.'),
                    ]);
                }
            }

            $secret     = !empty($admin_settings['khalti_secret_key']) ? $admin_settings['khalti_secret_key'] : '';
            return response($get_amount);

        } else {
            return redirect()->route('plan.index')->with('error', __('Plan is deleted.'));
        }
    }

    public function planGetKhaltiStatus(Request $request)
    {
        $planID     = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $orderID    = strtoupper(str_replace('.', '', uniqid('', true)));
        $admin_settings = Utility::payment_settings();
        $plan       = Plan::find($planID);
        $user       = User::find(\Auth::user()->id);
        $get_amount  = round((float)$plan->price);
        if ($plan) {
            $price               = round((float)$plan->{$request->plan_frequency . '_price'});

            if ($request->coupon_code) {
                $coupons = Coupon::where('code', strtoupper($request->coupon_code))->where('is_active', '1')->first();
                if (!empty($coupons)) {
                    $usedCoupun     = $coupons->used_coupon();
                    $discount_value = ($plan->price / 100) * $coupons->discount;

                    $price  = $plan->price - $discount_value;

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

            $payload    = $request->payload;
            $secret     = !empty($admin_settings['khalti_secret_key']) ? $admin_settings['khalti_secret_key'] : '';
            $currency   = isset($admin_settings['currency']) ? $admin_settings['currency'] : 'USD';
            $token      = $payload['token'];
            $amount     = $payload['amount'];
            $khalti     = new Khalti();
            $response   = $khalti->verifyPayment($secret, $token, $amount);
            $orderID    = strtoupper(str_replace('.', '', uniqid('', true)));
            try {
                if ($response['status_code'] == '200') {
                    $product = !empty($plan->name) ? $plan->name : 'Basic Package';
                    Utility::referralTransaction($plan);
                    $order =
                        Order::create(
                            [
                                'order_id' => $orderID,
                                'name' => $user->name ?? '',
                                'email' => $user->email ?? '',
                                'card_number' => null,
                                'card_exp_month' => null,
                                'card_exp_year' => null,
                                'plan_name' => $plan->name,
                                'plan_id' => $plan->id,
                                'price' => $get_amount == null ? 0 : $get_amount,
                                'price_currency' => $currency,
                                'txn_id' => '',
                                'payment_type' => __('Khalti'),
                                'payment_status' => 'Success',
                                'payment_frequency' => $request->plan_frequency,
                                'receipt' => null,
                                'user_id' => $user->id,
                            ]
                        );

                    $assignPlan = $user->assignPlan($plan->id);

                    if ($assignPlan['is_success']) {
                        return $response;
                    } else {
                        return redirect()->route('plans.index')->with('error', __($assignPlan['error']) ?? 'Something went wrong');
                    }
                } else {
                    return redirect()->route('plans.index')->with('error', __('Transaction has been failed.'));
                }
            } catch (\Exception $e) {
                return response()->json('failed');
            }
        } else {
            return response()->json('deleted');
        }
    }


    public function invoicePayWithKhalti(Request $request)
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
        // $get_amount        = $request->amount;

        $authuser = User::where('id', $user->id)->first();
        $payment_setting = Utility::invoice_payment_settings($user->id);
        $currency = isset($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';
        $get_amount = round($request->amount);
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

        if ($invoice) {
            $invoiceID = $request->invoice_id;
            $get_amount = $request->amount;
            $type = $request->type;
            $authuser = User::where('id', $user->id)->first();
            $data = [
                'invoiceID'     =>  $invoiceID,
                'user_id'       =>  $user->id,
                'get_amount'    =>  $get_amount,
                'type'          =>  $type,
                'authuser'      =>  $authuser->id,
            ];

            $data  =    json_encode($data);

            try {
                dd($get_amount);
                return $get_amount;
            } catch (\Exception $e) {
                \Log::error($e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Invoice not found.');
        }
    }

    public function getInvoicePaymentStatus(Request $request)
    {
        $invoice_id        = $request->invoice_id;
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
        $payload        = $request->payload;
        $secret         = !empty($company_payment_setting['khalti_secret_key']) ? $company_payment_setting['khalti_secret_key'] : '';
        $currency       = isset($company_payment_setting['currency']) ? $company_payment_setting['currency'] : 'USD';
        $token          = $payload['token'];
        $amount         = $payload['amount'];
        $khalti         = new Khalti();
        $response       = $khalti->verifyPayment($secret, $token, $amount);

        if ($response['status_code'] == '200') {
            if (!empty($invoice_id)) {
                $invoice_payment                 = new InvoicePayment();
                $invoice_payment->transaction_id = app('App\Http\Controllers\InvoiceController')->transactionNumber($user);
                $invoice_payment->invoice_id     = $invoice->id;
                $invoice_payment->amount         = $amount;
                $invoice_payment->date           = date('Y-m-d');
                $invoice_payment->payment_id     = 0;
                $invoice_payment->payment_type   = 'Khalti';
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

                    return $response;
                return redirect()->route('invoices.show', $invoice->id)->with('success', __('Invoice paid Successfully!'));
            } else {
                return redirect()->route('pay.invoice', $invoice_id)->with('error', __('Oops something went wrong.'));
            }
        } else {
            return redirect()->route('pay.invoice', $invoice_id)->with('error', __('No reponse returned!'));
        }
    }
}
