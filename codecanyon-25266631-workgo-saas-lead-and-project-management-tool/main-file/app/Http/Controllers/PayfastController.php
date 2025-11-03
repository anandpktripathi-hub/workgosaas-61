<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\UserCoupon;
use App\Models\Utility;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class PayfastController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check()) {
            $payment_setting = Utility::payment_settings();
            $planID = Crypt::decrypt($request->plan_id);
            $plan = Plan::find($planID);

            if ($plan) {
                $plan_amount = $plan->price;
                $order_id = strtoupper(str_replace('.', '', uniqid('', true)));
                $user = Auth::user();
                if ($request->coupon_amount >= 0 && $request->coupon_code != null) {
                    $coupons = Coupon::where('code', $request->coupon_code)->first();
                    if (!empty($coupons)) {
                        $userCoupon = new UserCoupon();
                        $userCoupon->user = $user->id;
                        $userCoupon->coupon = $coupons->id;
                        $userCoupon->order = $order_id;
                        $userCoupon->save();
                        $usedCoupun = $coupons->used_coupon();
                        if ($coupons->limit <= $usedCoupun) {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                        $discount_value = ($plan->price / 100) * $coupons->discount;
                        $plan_amount = $plan->price - $discount_value;
                    }
                }

                $success = Crypt::encrypt([
                    'plan' => $plan->toArray(),
                    'order_id' => $order_id,
                    'plan_amount' => $plan_amount
                ]);

                $data = array(
                    // Merchant details
                    'merchant_id' => !empty($payment_setting['payfast_merchant_id']) ? $payment_setting['payfast_merchant_id'] : '',
                    'merchant_key' => !empty($payment_setting['payfast_merchant_key']) ? $payment_setting['payfast_merchant_key'] : '',
                    'return_url' => route('payfast.payment.success', $success),
                    'cancel_url' => route('plans.index'),
                    'notify_url' => route('plans.index'),
                    // Buyer details
                    'name_first' => $user->name,
                    'name_last' => '',
                    'email_address' => $user->email,
                    // Transaction details
                    'm_payment_id' => $order_id, //Unique payment ID to pass through to notify_url
                    'amount' => number_format(sprintf('%.2f', $plan_amount), 2, '.', ''),
                    'item_name' => $plan->name,
                );

                $passphrase = !empty($payment_setting['payfast_signature']) ? $payment_setting['payfast_signature'] : '';
                $signature = $this->generateSignature($data, $passphrase);
                $data['signature'] = $signature;
                $htmlForm = '';

                foreach ($data as $name => $value) {
                    $htmlForm .= '<input name="' . $name . '" type="hidden" value=\'' . $value . '\' />';
                }

                return response()->json([
                    'success' => true,
                    'inputs' => $htmlForm,
                ]);

            }
        }

    }
    public function generateSignature($data, $passPhrase = null)
    {
        $pfOutput = '';
        foreach ($data as $key => $val) {
            if ($val !== '') {
                $pfOutput .= $key . '=' . urlencode(trim($val)) . '&';
            }
        }
        $getString = substr($pfOutput, 0, -1);
        if ($passPhrase !== null) {
            $getString .= '&passphrase=' . urlencode(trim($passPhrase));
        }
        return md5($getString);
    }

    public function success(Request $request, $success)
    {
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
        try {
            $user = Auth::user();
            $data = Crypt::decrypt($success);

            $order = new Order();
            $order->order_id = $orderID;
            $order->name = $user->name;
            $order->card_number = '';
            $order->card_exp_month = '';
            $order->card_exp_year = '';
            $order->plan_name = $data['plan']['name'];
            $order->plan_id = $data['plan']['id'];
            $order->price = $data['plan_amount'];
            $order->price_currency = env('CURRENCY');
            $order->txn_id = $data['order_id'];
            $order->payment_type = __('PayFast');
            $order->payment_status = 'success';
            $order->txn_id = '';
            $order->receipt = '';
            $order->user_id = $user->id;
            $order->save();

            $assignPlan = $user->assignPlan($data['plan']['id']);
            $plan =  Plan::find($data['plan']['id']);
            Utility::referralTransaction($plan);

            if ($assignPlan['is_success']) {
                return redirect()->route('plans.index')->with('success', __('Plan activated Successfully.'));
            } else {
                return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
            }
        } catch (Exception $e) {
            dd($e);
            return redirect()->route('plans.index')->with('error', __($e));
        }
    }

    public function invoicepaywithpayfast(Request $request)
    {
        $invoice_id = $request->invoice_id;
        $invoice = Invoice::find($invoice_id);
        $user = User::where('id', $invoice->created_by)->first();

        $payment_setting = Utility::invoice_payment_settings($invoice->created_by);
        $get_amount = $request->amount;

        if ($invoice) {
            $order_id = strtoupper(str_replace('.', '', uniqid('', true)));
            if ($get_amount > $invoice->getDue()) {
                return redirect()->back()->with('error', __('Invalid amount.'));
            } else {
                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                $name = isset($user->name) ? $user->name : 'public' . " - " . $invoice->invoice_id;
            }
        }

        $success = Crypt::encrypt([
            // 'invoice' => $invoice->toArray(),
            'order_id' => $order_id,
            'amount' => $get_amount,
            'invoice_id' => $invoice->id
        ]);
        if (Auth::check()) {
            $data = array(
                // Merchant details
                'merchant_id' => !empty($payment_setting['payfast_merchant_id']) ? $payment_setting['payfast_merchant_id'] : '',
                'merchant_key' => !empty($payment_setting['payfast_merchant_key']) ? $payment_setting['payfast_merchant_key'] : '',
                'return_url' => route('invoice.payfast', $success),
                'cancel_url' => route('invoices.show', $invoice->id),
                'notify_url' => route('invoices.show', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)),
                // Buyer details
                'name_first' => $user->name,
                'name_last' => '',
                'email_address' => $user->email,
                // Transaction details
                'm_payment_id' => $order_id, //Unique payment ID to pass through to notify_url
                'amount' => number_format(sprintf('%.2f', $get_amount), 2, '.', ''),
                'item_name' => 'Invoice',
            );
        } else {
            $data = array(
                // Merchant details
                'merchant_id' => !empty($payment_setting['payfast_merchant_id']) ? $payment_setting['payfast_merchant_id'] : '',
                'merchant_key' => !empty($payment_setting['payfast_merchant_key']) ? $payment_setting['payfast_merchant_key'] : '',
                'return_url' => route('invoice.payfast', $success),
                'cancel_url' => route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)),
                'notify_url' => route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)),
                // Buyer details
                'name_first' => $user->name,
                'name_last' => '',
                'email_address' => $user->email,
                // Transaction details
                'm_payment_id' => $order_id, //Unique payment ID to pass through to notify_url
                'amount' => number_format(sprintf('%.2f', $get_amount), 2, '.', ''),
                'item_name' => 'Invoice',
            );
        }

        $passphrase = !empty($payment_setting['payfast_signature']) ? $payment_setting['payfast_signature'] : '';
        $signature = $this->generateSignature($data, $passphrase);
        $data['signature'] = $signature;

        $htmlForm = '';

        foreach ($data as $name => $value) {
            $htmlForm .= '<input name="' . $name . '" type="hidden" value=\'' . $value . '\' />';
        }

        return response()->json([
            'success' => true,
            'inputs' => $htmlForm,
        ]);
    }

    public function invoicepayfaststatus(Request $request, $success)
    {
        $invoice_id = Crypt::decrypt($success);
        $invoice = Invoice::find($invoice_id['invoice_id']);
        $user = User::where('id', $invoice->created_by)->first();
        $get_amount = $invoice_id['amount'];
        // $get_amount = ;

        if ($invoice) {
            try {
                $invoice_payment = new InvoicePayment();
                $invoice_payment->invoice_id = $invoice_id['invoice_id'];
                $invoice_payment->transaction_id = app('App\Http\Controllers\InvoiceController')->transactionNumber($user->id);
                $invoice_payment->client_id = $user->id;
                $invoice_payment->amount = $get_amount;
                $invoice_payment->date = date('Y-m-d');
                $invoice_payment->payment_id = 0;
                $invoice_payment->notes = "";
                $invoice_payment->payment_type = 'Payfast';
                $invoice_payment->receipt = '';
                $invoice_payment->save();

                if ($invoice->getDue() == 0) {
                    $invoice->status = 2;
                    $invoice->save();
                } else {
                    $invoice->status = 3;
                    $invoice->save();
                }

                $total_amount = $invoice->getDue();

                $settings = Utility::settingsById($invoice_id['invoice_id']);

                $uArr = [
                    'invoice_id' => Utility::invoiceNumberFormat($invoice->invoice_id),
                    'paid_amount' => $invoice_payment->amount,
                    'remaining_amount' => $total_amount,
                ];

                if (isset($settings['invoicest_notificaation']) && $settings['invoicest_notificaation'] == 1) {
                    Utility::send_slack_msg('invoice_payment', $uArr, $user->id);
                }

                if (isset($settings['telegram_invoicest_notificaation']) && $settings['telegram_invoicest_notificaation'] == 1) {
                    Utility::send_telegram_msg('invoice_payment', $uArr, $user->id);
                }

                //webhook
                $module = 'Invoice Status Update';
                $webhook = Utility::webhookSetting($module, $user->id);
                if ($webhook) {
                    $parameter = json_encode($invoice);
                    // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                    $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);
                    if ($status == true) {
                        return redirect()->back()->with('success', __('Payment added Successfully!'));
                    } else {
                        return redirect()->back()->with('error', __('Webhook call failed.'));
                    }
                }
                // }
                // else {
                if (Auth::check()) {
                    return redirect()->route('invoices.show', $invoice_id['invoice_id'])->with('success', __('Invoice paid Successfully!'));
                } else {
                    return redirect()->route('pay.invoice', encrypt($invoice_id['invoice_id']))->with('success', __('Invoice Paid Successfully'));
                }
                // }
            } catch (\Exception $e) {
                if (Auth::check()) {
                    return redirect()->route('invoices.show', $invoice_id['invoice_id'])->with('error', 'Transaction has been faild.');
                } else {
                    return redirect()->route('pay.invoice', encrypt($invoice_id['invoice_id']))->with('success', 'Invoice Paid Successfully');
                }
            }
        } else {
            if (Auth::check()) {
                return redirect()->route('invoices.show', $invoice_id['invoice_id'])->with('error', __('Invoice not found.'));
            } else {
                return redirect()->route('pay.invoice', encrypt($invoice_id['invoice_id']))->with('success', __('Invoice not found.'));
            }
        }
    }

    public function payment(Request $request)
    {
        $planID = Crypt::decrypt($request->plan_id);
        $plan = Plan::find($planID);

        $authuser = \Auth::user();
        $authuser->plan = $plan->id;
        $authuser->save();

        $assignPlan = $authuser->assignPlan($plan->id);
        $coupons = Coupon::where('code', strtoupper($request->coupon_code))->where('is_active', '1')->first();
        $user = Auth::user();
        $orderID = time();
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

        if ($assignPlan['is_success'] == true && !empty($plan)) {
            if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                try {
                    $authuser->cancel_subscription($authuser->id);
                } catch (\Exception $exception) {
                    \Log::debug($exception->getMessage());
                }
            }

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
                    'price' => 0,
                    'price_currency' => !empty($this->currancy) ? env('currancy') : 'usd',
                    'txn_id' => '',
                    'payment_type' => __('Payfast'),
                    'payment_status' => 'succeeded',
                    'receipt' => null,
                    'user_id' => $authuser->id,
                ]
            );

            // $assignPlan = $authuser->assignPlan($plan->id , $request->frequency);
            // $res['msg'] = __("Plan successfully upgraded.");
            // $res['flag'] = 2;
            $data['msg'] = __("Plan successfully upgraded.");
            $data['flag'] = 2;
        }
        return $data;
    }
}
