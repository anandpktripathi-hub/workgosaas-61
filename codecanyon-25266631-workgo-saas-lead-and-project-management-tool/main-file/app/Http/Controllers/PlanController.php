<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Utility;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\UserCoupon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PlanController extends Controller
{
    public function index()
    {
        if (\Auth::user()->can('manage plan') || \Auth::user()->can('buy plan')) {
            $plans = Plan::all();
            $payment_setting = Utility::set_payment_settings();
            return view('plan.index', compact('plans', 'payment_setting'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function payment($code)
    {
        $admin_payment_setting = Utility::payment_settings();
        if (\Auth::user()->type == 'company') {
            if (!empty($admin_payment_setting) && collect($admin_payment_setting)->contains('on')) {
                $plan_id = \Illuminate\Support\Facades\Crypt::decrypt($code);
                $plan    = Plan::find($plan_id);
                if ($plan) {
                    $admin_payment_setting = Utility::payment_settings();
                    return view('payment', compact('plan', 'admin_payment_setting'));
                } else {
                    return redirect()->back()->with('error', __('Plan is deleted.'));
                }
            } else {
                return redirect()->back()->with('error', __('The admin has not set the payment method.'));
            }
        } else {
            return redirect()->route('dashboard')->with('error', __('Permission Denied'));
        }
    }


    public function create()
    {
        if (\Auth::user()->can('create plan')) {
            $arrDuration = Plan::$arrDuration;

            return view('plan.create', compact('arrDuration'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (\Auth::user()->can('create plan')) {
            // $validation = [];
            // $validation['name'] = 'required|unique:plans';
            // $validation['price'] = 'required|numeric|min:0';
            // $validation['duration'] = 'required';
            // $validation['max_users'] = 'required|numeric';
            // $validation['max_clients'] = 'required|numeric';
            // $validation['max_projects'] = 'required|numeric';
            // $validation['storage_limit'] = 'required';
            // $validation['plan_trial_enable'] = 'required';

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required|unique:plans',
                    'price' => 'required|numeric|min:0',
                    'duration' => 'required',
                    'max_users' => 'required|numeric',
                    'max_clients' => 'required|numeric',
                    'max_projects' => 'required|numeric',
                    'storage_limit' => 'required|numeric',
                    'plan_trial_enable' => 'required',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('plans.index')->with('error', $messages->first());
            }

            $request['trial'] = $request->plan_trial_enable == 'on' ? 1 : 0;
            unset($request['plan_trial_enable']);
            $post = $request->all();

            $payment = Utility::set_payment_settings();

                if (Plan::create($post)) {
                    return redirect()->back()->with('success', __('Plan Successfully created.'));
                } else {
                    return redirect()->back()->with('error', __('Something is wrong.'));
                }

        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    public function edit($plan_id)
    {
        if (\Auth::user()->can('edit plan')) {
            $arrDuration = Plan::$arrDuration;
            $plan = Plan::find($plan_id);

            return view('plan.edit', compact('plan', 'arrDuration'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, $plan_id)
    {
        if (\Auth::user()->can('edit plan')) {
            $payment = Utility::set_payment_settings();
            if (count($payment) > 0) {
                $plan = Plan::find($plan_id);
                if (!empty($plan)) {

                    $validator = \Validator::make(
                        $request->all(),
                        [
                            'name' => 'required|unique:plans,name,' . $plan_id,
                            'duration' => 'required',
                            'max_users' => 'required|numeric',
                            'max_clients' => 'required|numeric',
                            'max_projects' => 'required|numeric',
                            'storage_limit' => 'required|numeric',
                            'plan_trial_enable' => 'required',
                        ]
                    );

                    if ($validator->fails()) {
                        $messages = $validator->getMessageBag();

                        return redirect()->route('plans.index')->with('error', $messages->first());
                    }

                    $request['trial'] = $request->plan_trial_enable == 'on' ? 1 : 0;
                    $request['trial_days'] = $request->plan_trial_enable == 'on' ? $request->trial_days : 0;
                    unset($request['plan_trial_enable']);
                    $post = $request->all();

                    if ($request->hasFile('image')) {
                        $image_path = storage_path('plan/') . $plan->image;
                        if (File::exists($image_path)) {
                            File::delete($image_path);
                        }

                        $avatarName = 'plan_' . time() . '.' . $request->image->getClientOriginalExtension();
                        $request->image->storeAs('plan', $avatarName);
                        $post['image'] = $avatarName;
                    }

                    if ($plan->update($post)) {
                        return redirect()->back()->with('success', __('Plan Successfully updated.'));
                    } else {
                        return redirect()->back()->with('error', __('Something is wrong.'));
                    }
                } else {
                    return redirect()->back()->with('error', __('Plan not found.'));
                }
            } else {
                return redirect()->back()->with('error', __('Please set payment api key & secret key for update plan'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    public function destroy($id)
    {
        $purchase_count = User::where('type', 'company')->where('plan', '=', $id)->count();

        if ($purchase_count > 0) {
            return redirect()->back()->with('error', 'The company has subscribed to this plan, so it cannot be deleted.');
        } else {
            $plan = Plan::find($id);
            $plan->delete();

            return redirect()->back()->with('success', 'Plan Deleted Successfully.');
        }
    }

    public function userPlan(Request $request)
    {
        if (\Auth::user()->can('Buy Plan')) {
            $objUser = Auth::user();
            $planID = \Illuminate\Support\Facades\Crypt::decrypt($request->code);
            $plan = Plan::find($planID);
            if ($plan) {
                if ($plan->price <= 0) {
                    $objUser->assignPlan($plan->id);

                    return redirect()->route('plans.index')->with('success', __('Plan activated Successfully.'));
                } else {
                    return redirect()->back()->with('error', __('Something is wrong.'));
                }
            } else {
                return redirect()->back()->with('error', __('Plan not found.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }


    public function preparePayment(Request $request)
    {
        $plan_id = \Illuminate\Support\Facades\Crypt::decrypt($request->plan_id);

        $plan = Plan::find($plan_id);

        $authuser = Auth::user();

        $stripe_session = '';

        if ($plan) {

            /* Check for code usage */
            $plan->discounted_price = false;

            $payment_frequency = $request->payment_frequency;

            $price = $plan->price;

            if (isset($request->coupon) && !empty($request->coupon)) {
                $request->coupon = trim($request->coupon);
                $coupons = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                if (!empty($coupons)) {
                    $usedCoupun = $coupons->used_coupon();
                    $discount_value = ($price / 100) * $coupons->discount;
                    $plan->discounted_price = $price = $price - $discount_value;

                    if ($usedCoupun >= $coupons->limit) {
                        return redirect()->back()->with('error', __('This coupon code has expired.'));
                    }
                } else {
                    return redirect()->back()->with('error', __('This coupon code is invalid or has expired.'));
                }
            }

            if ($price <= 0) {

                $authuser->plan = $plan->id;
                $authuser->save();

                $assignPlan = $authuser->assignPlan($plan->id, $request->payment_frequency);

                if ($assignPlan['is_success'] == true && !empty($plan)) {
                    if (!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '') {
                        try {
                            $authuser->cancel_subscription($authuser->id);
                        } catch (\Exception $exception) {
                            Log::debug($exception->getMessage());
                        }
                    }

                    $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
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
                            'price' => $price,
                            'price_currency' => !empty(env('CURRENCY_CODE')) ? env('CURRENCY_CODE') : 'usd',
                            'txn_id' => '',
                            'payment_type' => __('Zero Price'),
                            'payment_status' => 'succeeded',
                            'receipt' => null,
                            'user_id' => $authuser->id,
                        ]
                    );

                    return redirect()->route('home')->with('success', __('Plan successfully upgraded.'));
                } else {
                    return redirect()->back()->with('error', __('Plan fail to upgrade.'));
                }
            }



            $stripe_session = app('App\Http\Controllers\StripePaymentController')->stripeCreate($request, $plan);



            return redirect()->route('payment', [$request->plan_id])->with(['stripe_session' => $stripe_session]);
        } else {
            return redirect()->back()->with('error', __('Plan not found'));
        }
    }

    public function avtivePlan(Request $request)
    {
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

            return redirect()->route('payment', $request->plan_id)->with('error', $messages->first());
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

                } else {
                    $data['amount_refunded'] = 0;
                    $data['failure_code'] = '';
                    $data['paid'] = 1;
                    $data['captured'] = 1;
                    $data['status'] = 'succeeded';
                }

                if ($data['amount_refunded'] == 0 && empty($data['failure_code']) && $data['paid'] == 1 && $data['captured'] == 1) {
                    Order::create(
                        [
                            'order_id' => $orderID,
                            'name' => $request->name,
                            'card_number' => isset($data['payment_method_details']['card']['last4']) ? $data['payment_method_details']['card']['last4'] : '',
                            'card_exp_month' => isset($data['payment_method_details']['card']['exp_month']) ? $data['payment_method_details']['card']['exp_month'] : '',
                            'card_exp_year' => isset($data['payment_method_details']['card']['exp_year']) ? $data['payment_method_details']['card']['exp_year'] : '',
                            'plan_name' => $plan->name,
                            'plan_id' => $plan->id,
                            'price' => $price,
                            'price_currency' => isset($data['currency']) ? $data['currency'] : '',
                            'txn_id' => isset($data['balance_transaction']) ? $data['balance_transaction'] : '',
                            'payment_type' => __('STRIPE'),
                            'payment_status' => isset($data['status']) ? $data['status'] : 'succeeded',
                            'receipt' => isset($data['receipt_url']) ? $data['receipt_url'] : 'free coupon',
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
                    if ($data['status'] == 'succeeded') {
                        $assignPlan = $objUser->assignPlan($plan->id);
                        if ($assignPlan['is_success']) {
                            return redirect()->route('plans.index')->with('success', __('Plan successfully activated.'));
                        } else {
                            return redirect()->route('plans.index')->with('error', __($assignPlan['error']));
                        }
                    } else {
                        return redirect()->route('plans.index')->with('error', __('Your payment has failed.'));
                    }
                } else {
                    return redirect()->route('plans.index')->with('error', __('Transaction has been failed.'));
                }
            } catch (\Exception $e) {
                return redirect()->route('plans.index')->with('error', __($e->getMessage()));
            }
        } else {
            return redirect()->route('plans.index')->with('error', __('Plan is deleted.'));
        }
    }

    public function updateEnable(Request $request)
    {
        $plan = Plan::findOrFail($request->plan_id);

        $user_with_plan = User::where('plan', $plan->id)->count();

        if ($user_with_plan > 0) {
            $msg = 'The company has subscribed to this plan, so it cannot be disable.';
            return response()->json(['success' => false, 'message' => $msg]);
        } else {
            $enable = $request->enable;
            $plan->update(['is_enabled' => $enable]);
            if ($enable == "0") {
                $msg = 'Plan Successfully disable.';
            } else {
                $msg = 'Plan Successfully enable.';
            }
            return response()->json(['success' => true, 'message' => $msg]);
        }
    }

    public function takeAPlanTrial(Request $request, $plan_id)
    {
        $plan = Plan::find($plan_id);
        $user = Auth::user();
        if ($plan && $user->type == 'company' && $user->is_trial_done == 0) {
            $assignPlan = $user->assignPlan($plan->id);
            if ($assignPlan['is_success']) {
                $days = $plan->trial_days == '-1' ? '36500' : $plan->trial_days;
                $user->is_trial_done = 1;
                $user->plan = $plan->id;
                $user->plan_expire_date = Carbon::now()->addDays($days)->isoFormat('YYYY-MM-DD');
                $user->save();

                return redirect()->route('plans.index')->with('success', __('Your trial has been started'));
            } else {
                return redirect()->route('plans.index')->with('error', __('Your trial can not be started'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function planRefund($user_id)
    {
        $user = User::find($user_id);

        $plan = Plan::find(1);
        $user->assignPlan(1);

        $payment_setting = Utility::payment_settings();

        $currency = isset($payment_setting['currency']) ? $payment_setting['currency'] : 'USD';

        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

        Order::create(
            [
                'order_id' => $orderID,
                'name' => $user->name,
                'email' => null,
                'card_number' => null,
                'card_exp_month' => null,
                'card_exp_year' => null,
                'plan_name' => $plan->name,
                'plan_id' => 1,
                'price' => 0,
                'price_currency' => $currency,
                'txn_id' => '',
                'payment_type' => __('Zero Price'),
                'payment_status' => 'succeeded',
                'receipt' => null,
                'user_id' => $user->id,
            ]
        );

        return redirect()->back()->with('success', __('Order Refunded Successfully.'));
    }
}
