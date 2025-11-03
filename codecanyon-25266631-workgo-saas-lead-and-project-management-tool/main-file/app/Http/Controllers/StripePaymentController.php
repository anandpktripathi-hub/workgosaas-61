<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Plan;
use App\Models\UserCoupon;
use App\Models\User;
use App\Models\Projects;
use Illuminate\Http\Request;
use Session;
use Stripe;
use App\Models\Utility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\InvoicePayment;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;

class StripePaymentController extends Controller
{

    public $currancy;
    public $currancy_symbol;

    public $stripe_secret;
    public $stripe_key;
    public $stripe_webhook_secret;

    public function __construct()
    {
        $this->middleware(
            [
                'XSS',
            ]
        );
    }

    public function index()
    {
        if (\Auth::user()->can('manage order')) {
            $objUser = \Auth::user();
            if ($objUser->type == 'super admin') {
                $orders = Order::select(
                    [
                        'orders.*',
                        'users.name as user_name',
                    ]
                )->join('users', 'orders.user_id', '=', 'users.id')->orderBy('orders.created_at', 'DESC')->with('use_coupon.coupon_detail')->get();
            } else {
                $orders = Order::select(
                    [
                        'orders.*',
                        'users.name as user_name',
                    ]
                )->join('users', 'orders.user_id', '=', 'users.id')->orderBy('orders.created_at', 'DESC')->where('users.id', '=', $objUser->id)->with('use_coupon.coupon_detail')->get();
            }

            return view('order.index', compact('orders'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show($id)
    {
        $order = Order::find($id);
        $admin_payment_setting = Utility::payment_settings();

        return view('order.show', compact('order', 'admin_payment_setting'));
    }

    public function destroyorder($id)
    {

        $order = Order::find($id);
        if (\Storage::exists('payment_recipt/' . $order->receipt)) {
            \Storage::delete('payment_recipt/' . $order->receipt);
        }
        $order->delete();

        return redirect()->back()->with('success', 'Order Deleted Successfully');
    }

    public function payment($code)
    {
        $plan_id = \Illuminate\Support\Facades\Crypt::decrypt($code);
        $plan = Plan::find($plan_id);
        if ($plan) {
            return view('payment', compact('plan'));
        } else {
            return redirect()->back()->with('error', __('Plan is deleted.'));
        }
    }

    public function stripePost(Request $request)
    {
        $this->planpaymentSetting();

        $objUser = \Auth::user();
        $planID = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);
        $plan = Plan::find($planID);

        $validator = \Validator::make(
            $request->all(),
            [
                'name' => 'required|max:120',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->route('plans.index', $request->code)->with('error', $messages->first());
        }

        if ($plan) {
            try {
                $price = $plan->price;
                if (!empty($request->coupon)) {
                    $coupons = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                    if (!empty($coupons)) {
                        $usedCoupun = $coupons->used_coupon();
                        $discount_value = ($plan->price / 100) * $coupons->discount;
                        $price = $plan->price - $discount_value;

                        if ($usedCoupun >= $coupons->limit) {
                            return redirect()->back()->with('error', __('This coupon code has expired.'));
                        }
                    } else {
                        return redirect()->back()->with('error', __('This coupon code is invalid or has expired.'));
                    }
                }

                $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                if ($price > 0.0) {

                    Stripe\Stripe::setApiKey($this->stripe_secret);
                    $data = Stripe\Charge::create(
                        [
                            "amount" => 100 * $price,
                            "currency" => "inr",
                            "source" => $request->stripeToken,
                            "description" => " Plan - " . $plan->name,
                            "metadata" => ["order_id" => $orderID],
                            "shipping" => [
                                "name" => $request->name,
                                'address' => [
                                    "line1" => "123 Default Street",
                                    "city" => "aaaa",
                                    "state" => "bbbbbb",
                                    "postal_code" => "111111",
                                    "country" => "IN",
                                ]
                            ],

                        ]
                    );
                } else {
                    $data['amount_refunded'] = 0;
                    $data['failure_code'] = '';
                    $data['paid'] = 1;
                    $data['captured'] = 1;
                    $data['status'] = 'succeeded';
                    $data['payment_method_details']['card']['last4'] = '';
                    $data['payment_method_details']['card']['exp_month'] = '';
                    $data['payment_method_details']['card']['exp_year'] = '';
                    $data['currency'] = ($this->currancy) ? strtolower($this->currancy) : 'inr';
                    $data['receipt_url'] = 'free coupon';
                    $data['balance_transaction'] = 0;
                }

                if ($data['amount_refunded'] == 0 && empty($data['failure_code']) && $data['paid'] == 1 && $data['captured'] == 1) {
                    Order::create(
                        [
                            'order_id' => $orderID,
                            'name' => $request->name,
                            'card_number' => $data['payment_method_details']['card']['last4'],
                            'card_exp_month' => $data['payment_method_details']['card']['exp_month'],
                            'card_exp_year' => $data['payment_method_details']['card']['exp_year'],
                            'plan_name' => $plan->name,
                            'plan_id' => $plan->id,
                            'price' => $price,
                            'price_currency' => $data['currency'],
                            'txn_id' => $data['balance_transaction'],
                            'payment_type' => __('STRIPE'),
                            'payment_status' => $data['status'],
                            'receipt' => $data['receipt_url'],
                            'user_id' => $objUser->id,
                        ]
                    );

                    if (!empty($request->coupon)) {
                        $userCoupon = new UserCoupon();
                        $userCoupon->user = $objUser->id;
                        $userCoupon->coupon = $coupons->id;
                        $userCoupon->order = $orderID;
                        $userCoupon->save();
                        $usedCoupun = $coupons->used_coupon();
                        if ($coupons->limit <= $usedCoupun) {
                            $coupons->is_active = 0;
                            $coupons->save();
                        }
                    }

                    Utility::referralTransaction($plan);

                    if ($data['status'] == 'succeeded') {
                        $assignPlan = $objUser->assignPlan($plan->id);
                        if ($assignPlan['is_success']) {
                            return redirect()->route('plans.index')->with('success', __('Plan activated Successfully!'));
                        } else {
                            return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                        }
                    } else {
                        return redirect()->route('plans.index')->with('error', __('Your Payment has failed!'));
                    }
                } else {
                    return redirect()->route('plans.index')->with('error', __('Transaction has been failed!'));
                }
            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }


    public function stripeCreate(Request $request, $plan)
    {
        $this->planpaymentSetting();

        try {
            $authuser = Auth::user();
            $payment_plan = $payment_frequency = $request->payment_frequency;
            $payment_type = $request->payment_type;

            /* Payment details */
            $code = '';

            //$price = $plan->price;
            $price = 100;

            if (isset($request->coupon) && !empty($request->coupon) && $plan->discounted_price) {
                $price = $plan->discounted_price;
                $code = $request->coupon;
            }

            $product = $plan->name;

            /* Final price */
            $stripe_formatted_price = in_array(
                $this->currancy,
                [
                    'MGA',
                    'BIF',
                    'CLP',
                    'PYG',
                    'DJF',
                    'RWF',
                    'GNF',
                    'UGX',
                    'JPY',
                    'VND',
                    'VUV',
                    'XAF',
                    'KMF',
                    'KRW',
                    'XOF',
                    'XPF',
                ]
            ) ? number_format($price, 2, '.', '') : number_format($price, 2, '.', '') * 100;

            $return_url_parameters = function ($return_type) {
                return '&return_type=' . $return_type . '&payment_processor=stripe';
            };

            /* Initiate Stripe */
            \Stripe\Stripe::setApiKey($this->stripe_secret);

            $stripe_session = \Stripe\Checkout\Session::create(
                [
                    'payment_method_types' => ['card'],
                    'line_items' => [
                        [
                            'name' => $product,
                            'description' => $payment_plan,
                            'amount' => $stripe_formatted_price,
                            'currency' => $this->currancy,
                            'quantity' => 1,
                        ],
                    ],
                    'metadata' => [
                        'user_id' => $authuser->id,
                        'package_id' => $plan->id,
                        'payment_frequency' => $payment_frequency,
                        'code' => $code,
                    ],
                    'success_url' => route(
                        'stripe.payment.status',
                        [
                            'plan_id' => $plan->id,
                            $return_url_parameters('success'),
                        ]
                    ),
                    'cancel_url' => route(
                        'stripe.payment.status',
                        [
                            'plan_id' => $plan->id,
                            $return_url_parameters('cancel'),
                        ]
                    ),
                ]
            );

            $stripe_session = $stripe_session ?? false;

            return $stripe_session;
        } catch (\Exception $e) {
            \Log::debug($e->getMessage());
        }
    }

    public function planGetStripePaymentStatus(Request $request)
    {
        $this->planpaymentSetting();

        Session::forget('stripe_session');
        try {
            if ($request->return_type == 'success') {
                $objUser = \Auth::user();

                $assignPlan = $objUser->assignPlan($request->plan_id);
                if ($assignPlan['is_success']) {
                    return redirect()->route('plans.index')->with('success', __('Plan activated Successfully!'));
                } else {
                    return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                }
            } else {
                return redirect()->route('plans.index')->with('error', __('Your Payment has failed!'));
            }
        } catch (\Exception $exception) {
            return redirect()->route('plans.index')->with('error', $exception->getMessage());
        }
    }

    public function invoicePayWithStripe(Request $request)
    {
        $amount = $request->amount;

        $settings = Utility::settings();
        $validatorArray = [
            'amount' => 'required',
            'invoice_id' => 'required',
        ];
        $validator = Validator::make(
            $request->all(),
            $validatorArray
        )->setAttributeNames(
            ['invoice_id' => 'Invoice']
        );
        if ($validator->fails()) {
            return Utility::error_res($validator->errors()->first());
        }
        $invoice = Invoice::find($request->invoice_id);
        $authuser = User::where('id', $invoice->created_by)->first();
        $this->paymentSetting($authuser->id);
        if ($invoice->getDue() < $request->amount) {
            return Utility::error_res('not correct amount');
        }

        try {

            $stripe_formatted_price = in_array(
                $this->currancy,
                [
                    'MGA',
                    'BIF',
                    'CLP',
                    'PYG',
                    'DJF',
                    'RWF',
                    'GNF',
                    'UGX',
                    'JPY',
                    'VND',
                    'VUV',
                    'XAF',
                    'KMF',
                    'KRW',
                    'XOF',
                    'XPF',
                ]
            ) ? number_format($amount, 2, '.', '') : number_format($amount, 2, '.', '') * 100;

            $return_url_parameters = function ($return_type) {
                return '&return_type=' . $return_type . '&payment_processor=stripe';
            };

            /* Initiate Stripe */
            \Stripe\Stripe::setApiKey($this->stripe_secret);


            $stripe_session = \Stripe\Checkout\Session::create(
                [
                    'payment_method_types' => ['card'],
                    'line_items' => [
                        [
                            'name' => $settings['company_name'] . " - " . Utility::invoiceNumberFormat($invoice->invoice_id),
                            'description' => 'payment for Invoice',
                            'amount' => $stripe_formatted_price,
                            'currency' => $this->currancy,
                            'quantity' => 1,
                        ],
                    ],
                    'metadata' => [
                        'user_id' => $authuser->id,
                        'invoice_id' => $request->invoice_id,
                    ],
                    'success_url' => route(
                        'invoice.stripe',
                        [
                            'invoice_id' => encrypt($request->invoice_id),
                            'TXNAMOUNT' => $amount,
                            $return_url_parameters('success'),
                        ]
                    ),
                    'cancel_url' => route(
                        'invoice.stripe',
                        [
                            'invoice_id' => encrypt($request->invoice_id),
                            'TXNAMOUNT' => $amount,
                            $return_url_parameters('cancel'),
                        ]
                    ),
                ]
            );

            $stripe_session = $stripe_session ?? false;

            try {
                return new RedirectResponse($stripe_session->url);
            } catch (\Exception $e) {

                if (\Auth::check()) {
                    return redirect()->route('invoices.show', $$request->invoice_id)->with('error', __('Transaction has been failed!'));
                } else {
                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Transaction has been failed!'));
                }
            }
        } catch (\Exception $e) {

            \Log::debug($e->getMessage());
        }
    }

    public function getInvociePaymentStatus(Request $request, $invoice_id)
    {
        Session::forget('stripe_session');
        try {
            if ($request->return_type == 'success') {

                if (!empty($invoice_id)) {
                    $invoice_id = decrypt($invoice_id);
                    $invoice = Invoice::find($invoice_id);
                    $objUser = User::where('id', $invoice->created_by)->first();
                    if ($invoice) {
                        try {
                            if ($request->return_type == 'success') {
                                $invoice_payment = new InvoicePayment();
                                $invoice_payment->transaction_id = app('App\Http\Controllers\InvoiceController')->transactionNumber($objUser->id);
                                $invoice_payment->invoice_id = $invoice_id;
                                $invoice_payment->amount = isset($request->TXNAMOUNT) ? $request->TXNAMOUNT : 0;
                                $invoice_payment->date = date('Y-m-d');
                                $invoice_payment->payment_id = 0;
                                $invoice_payment->payment_type = __('STRIPE');
                                $invoice_payment->client_id = $objUser->id;
                                $invoice_payment->notes = '';
                                $invoice_payment->save();

                                // if (($invoice->getDue() - $invoice_payment->amount) == 0) {
                                //     $invoice->status = 2;
                                //     $invoice->save();
                                // } else {
                                //     $invoice->status = 3;
                                //     $invoice->save();
                                // }
                                //change status
                                $invoice_getdue = number_format((float)$invoice->getDue(), 2, '.', '');
                                if ($invoice_getdue = 0.0 || $invoice_getdue < 0.0) {

                                    Invoice::change_status($invoice->id, 3);
                                } else {
                                    Invoice::change_status($invoice->id, 2);
                                }
                                $total_amount = $invoice->getDue();
                                $settings = Utility::settingsById($invoice_id);

                                $uArr = [
                                    'invoice_id' => Utility::invoiceNumberFormat($invoice->invoice_id),
                                    'paid_amount' => $invoice_payment->amount,
                                    'remaining_amount' => $total_amount,
                                ];

                                if (isset($settings['invoicest_notificaation']) && $settings['invoicest_notificaation'] == 1) {
                                    Utility::send_slack_msg('invoice_payment', $uArr, $objUser->id);
                                }

                                if (isset($settings['telegram_invoicest_notificaation']) && $settings['telegram_invoicest_notificaation'] == 1) {
                                    Utility::send_telegram_msg('invoice_payment', $uArr, $objUser->id);
                                }

                                //webhook
                                $module = 'Invoice Status Update';
                                $webhook = Utility::webhookSetting($module, $objUser->id);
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

                                if (\Auth::check()) {
                                    return redirect()->route('invoices.show', $invoice_id)->with('success', __('Payment added Successfully.'));
                                } else {
                                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('success', __('Payment added Successfully.'));
                                }
                            } else {
                                if (\Auth::check()) {
                                    return redirect()->route('invoices.show', $invoice_id)->with('error', __('Transaction has been failed!'));
                                } else {
                                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Transaction has been failed!'));
                                }
                            }
                        } catch (\Exception $e) {

                            if (\Auth::check()) {
                                return redirect()->route('invoices.show', $invoice_id)->with('error', __('Transaction has been failed!'));
                            } else {
                                return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Transaction has been failed!'));
                            }
                        }
                    } else {
                        if (\Auth::check()) {
                            return redirect()->route('invoices.show', $invoice_id)->with('error', __('Invoice not found.'));
                        } else {
                            return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Invoice not found.'));
                        }
                    }
                } else {
                    if (\Auth::check()) {
                        return redirect()->route('invoices.index')->with('error', __('Invoice not found.'));
                    } else {
                        return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Invoice not found.'));
                    }
                }
            } else {
                if (\Auth::check()) {
                    return redirect()->route('invoices.show', $invoice_id)->with('error', __('Transaction has been failed!'));
                } else {
                    return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Invoice not found.'));
                }
            }
        } catch (\Exception $exception) {
            if (\Auth::check()) {
                return redirect()->route('plans.index')->with('error', $exception->getMessage());
            } else {
                return redirect()->route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id))->with('error', __('Invoice not found.'));
            }
        }
    }

    public function paymentSetting($id)
    {
        $admin_payment_setting = Utility::invoice_payment_settings($id);
        $this->currancy_symbol = isset($admin_payment_setting['currancy_symbol']) ? $admin_payment_setting['currancy_symbol'] : '';
        $this->currancy = isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : '';
        $this->stripe_secret = isset($admin_payment_setting['stripe_secret']) ? $admin_payment_setting['stripe_secret'] : '';
        $this->stripe_key = isset($admin_payment_setting['stripe_key']) ? $admin_payment_setting['stripe_key'] : '';
        $this->stripe_webhook_secret = isset($admin_payment_setting['stripe_webhook_secret']) ? $admin_payment_setting['stripe_webhook_secret'] : '';
        return;
    }
    public function planpaymentSetting()
    {
        $admin_payment_setting = Utility::payment_settings();
        $this->currancy_symbol = isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '';
        $this->currancy = isset($admin_payment_setting['currency']) ? $admin_payment_setting['currency'] : '';
        $this->stripe_secret = isset($admin_payment_setting['stripe_secret']) ? $admin_payment_setting['stripe_secret'] : '';
        $this->stripe_key = isset($admin_payment_setting['stripe_key']) ? $admin_payment_setting['stripe_key'] : '';
        $this->stripe_webhook_secret = isset($admin_payment_setting['stripe_webhook_secret']) ? $admin_payment_setting['stripe_webhook_secret'] : '';
    }
}
