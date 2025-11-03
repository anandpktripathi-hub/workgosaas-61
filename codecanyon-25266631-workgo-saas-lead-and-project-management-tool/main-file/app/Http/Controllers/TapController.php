<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Referral;
use App\Models\Transactions;
use App\Models\User;
use App\Models\UserCoupon;
use App\Models\Utility;
use App\Package\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class TapController extends Controller
{
    public function planPayWithTap(Request $request)
    {
        $planID                 = Crypt::decrypt($request->plan_id);
        $payment_setting        = Utility::payment_settings();
        $company_tap_secret_key = $payment_setting['company_tap_secret_key'] ?? '';
        $currency = $payment_setting['defult_currancy'] ?? 'USD';

        if ($currency != 'USD') {
            return redirect()->route('plans.index')->with('error', __('Your currency is not USD'));
        }

        $plan                   = Plan::find($planID);
        $coupon_id              = '0';
        $net                    = round((float)$plan->price);
        $get_amount             = intval($net);

        $coupon_code            = null;
        $discount_value         = null;
        $coupons                = Coupon::where('code', $request->coupon)->where('is_active', '1')->first();

        if ($planID) {
            try {

                if ($coupons) {
                    $coupon_code = $coupons->code;
                    $usedCoupun = $coupons->used_coupon();
                    if ($coupons->limit == $usedCoupun) {
                        $res_data['error'] = __('This coupon code has expired.');
                    } else {
                        $discount_value = ($get_amount / 100) * $coupons->discount;
                        $get_amount = $get_amount - $discount_value;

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
                                    'payment_type' => 'Tap',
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

                $TapPay = new Payment(['company_tap_secret_key' => $company_tap_secret_key]);
                return $TapPay->charge([
                    'amount' => $get_amount,
                    'currency' => $currency,
                    'threeDSecure' => 'true',
                    'description' => 'plan purchase with Tap Payment.',
                    'statement_descriptor' => 'sample',
                    'customer' => [
                        'first_name' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                    'source' => [
                        'id' => 'src_card'
                    ],
                    'post' => [
                        'url' => null
                    ],
                    'redirect' => [
                        'url' => route('plan.get.tap.status', [
                            $plan->id,
                            'amount' => $get_amount,
                            'coupon_code' => $request->coupon_code,
                        ])
                    ]
                ], true);
            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }


    public function planGetTapStatus(Request $request, $plan_id)
    {
        $plan                   = Plan::find($plan_id);
        $user                   = Auth::user();
        $payment_setting        = Utility::payment_settings();
        $currency               = isset($payment_setting['currency']) ? $payment_setting['currency'] : '';
        $price                  = $plan->price;
        $orderID                = strtoupper(str_replace('.', '', uniqid('', true)));
        Utility::referralTransaction($plan);

        $order                  = new Order();
        $order->order_id        = $orderID;
        $order->name            = $user->name;
        $order->card_number     = '';
        $order->card_exp_month  = '';
        $order->card_exp_year   = '';
        $order->plan_name       = $plan->name;
        $order->plan_id         = $plan->id;
        $order->price           = $price;
        $order->price_currency  = $currency;
        $order->txn_id          = $orderID;
        $order->payment_type    = __('Tap');
        $order->payment_status  = 'success';
        $order->txn_id          = '';
        $order->receipt         = '';
        $order->user_id         = $user->id;
        $order->save();

        $user                   = User::find($user->id);
        $coupons                = Coupon::where('id', $request->coupon_id)->where('is_active', '1')->first();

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
    }

    public function invoicePayWithTap(Request $request)
    {
        $invoice_id    = $request->invoice_id;
        $invoice       = Invoice::find($invoice_id);
        if (Auth::check()) {
            $user = Auth::user();
        } else {
            $user = User::where('id', $invoice->created_by)->first();
        }
        $get_amount    = $request->amount;
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

        if ($invoice) {
            $payment_setting = Utility::invoice_payment_settings($user->id);
            $company_tap_secret_key = $payment_setting['company_tap_secret_key'];
            $currency = isset($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';
            if ($currency != 'USD')
            {
                return redirect()->route('invoices.show', $invoice)->with('error', __('Your currency is not USD'));
            }
            $response = ['user' => $user, 'get_amount' => $get_amount, 'invoice' => $invoice];

            try {
                $TapPay = new Payment(['company_tap_secret_key' => $company_tap_secret_key]);
                return $TapPay->charge([
                    'amount' => $get_amount,
                    'currency' => $currency,
                    'threeDSecure' => 'true',
                    'description' => 'plan purchase with Tap Payment.',
                    'statement_descriptor' => 'sample',
                    'customer' => [
                        'first_name' => $user->name  ,
                        'email' => $user->email,
                    ],
                    'source' => [
                        'id' => 'src_card'
                    ],
                    'post' => [
                        'url' => null
                    ],
                    'redirect' => [
                        'url' => route('invoice.tap', $response )
                    ]
                ], true);

            } catch (\Throwable $e) {
                return redirect()->route('pay.invoice', $request->invoice_id)->with('error', $e->getMessage());
            }
        }
    }

    public function getInvoicePaymentStatus(Request $request)
    {
        $invoice = Invoice::find($request->invoice);

        if (Auth::check()) {
            $user = Auth::user();
        } else {
            $user = User::where('id', $invoice->created_by)->first();
        }
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
        $company_payment_setting = Utility::invoice_payment_settings($user->id);
        $get_amount = $request->get_amount;

        if ($invoice) {
                $invoice_payment                 = new InvoicePayment();
                $invoice_payment->transaction_id = app('App\Http\Controllers\InvoiceController')->transactionNumber($user);
                $invoice_payment->invoice_id     = $invoice->id;
                $invoice_payment->amount         = $get_amount;
                $invoice_payment->date           = date('Y-m-d');
                $invoice_payment->payment_id     = 0;
                $invoice_payment->payment_type   = 'Tap';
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
                        if($status == true)
                        {
                            return redirect()->back()->with('success', __('Payment added Successfully'));
                        }
                        else
                        {
                            return redirect()->back()->with('error', __('Webhook call failed.'));
                        }
                    }

                if (Auth::check()) {
                    return redirect()->route('invoices.show', $request->invoice)->with('success', __('Invoice paid Successfully!'));
                } else {
                    return redirect()->route('pay.invoice', encrypt($request->invoice))->with('success', __('Invoice paid Successfully!'));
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
