<?php

namespace App\Http\Controllers\Auth;

use App\Models\Plan;
use App\Models\User;
// use App\Models|Landing
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use App\Events\VerifyReCaptchaToken;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Crypt;
use Modules\LandingPage\Entities\LandingPageSetting;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
    }


    public function showRegistrationForm(Request $request, $ref = null, $lang = '')
    {
        $landingPageSettings = LandingPageSetting::settings();
        $keyArray = [];
        if (
            is_array(json_decode($landingPageSettings['menubar_page'])) ||
            is_object(json_decode($landingPageSettings['menubar_page']))
        ) {
            foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value) {
                if (in_array($value->menubar_page_name, ['Terms and Conditions']) || in_array($value->menubar_page_name, ['Privacy Policy'])) {
                    $keyArray[] = $value->menubar_page_name;
                }
            }
        }

        $langList = Utility::langList();
        $lang = array_key_exists($lang, $langList) ? $lang : 'en';
        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }

        \App::setLocale($lang);

        if ($ref == '') {
            $ref = 0;
        }

        $refCode = User::where('referral_code', '=', $ref)->first();
        if ($refCode->referral_code != $ref) {
            return redirect()->route('register');
        }


        if (Utility::getValByName('signup_button') == 'on') {
            $plan = null;
            if($request->plan){
                $plan = $request->plan;
            }
            return view('auth.register', compact('lang', 'ref', 'keyArray', 'landingPageSettings', 'plan' ));
        } else {
            return view('auth.register', compact('lang', 'keyArray'));
        }
    }


    public function store(Request $request)
    {

        $setting = Utility::settings();
        Utility::setCaptchaConfig();
        if (isset($setting['recaptcha_module']) && $setting['recaptcha_module'] == 'on') {
            if ($setting['google_recaptcha_version'] == 'v2-checkbox') {
                $validation['g-recaptcha-response'] = 'required|captcha';
            } elseif ($setting['google_recaptcha_version'] == 'v3-checkbox') {
                $result = event(new VerifyReCaptchaToken($request));

                if (!isset($result[0]['status']) || $result[0]['status'] != true) {
                    $key = 'g-recaptcha-response';
                    $request->merge([$key => null]); // Set the key to null

                    $validation['g-recaptcha-response'] = 'required';
                }
            } else {
                $validation = [];
            }
        } else {
            $validation = [];
        }
        $this->validate($request, $validation);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

        ]);

        do {
            $code = rand(100000, 999999);
        } while (User::where('referral_code', $code)->exists());

        Utility::getSMTPDetails(1);

        if (Utility::getValByName('email_verification') == "on") {

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 'company',
                'lang' => Utility::getValByName('default_language'),
                'created_by' => 1,
                'plan' => 1,
                'referral_code' => $code,
                'used_referral_code' => $request->ref_code,
            ]);


            $uArr = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            $resp = Utility::sendEmailTemplate1('New User', $user->id, $uArr);

            Auth::login($user);

            try {

                // event(new Registered($user));
                $user->sendEmailVerificationNotification();
                $role_r = Role::findByName('company');
                $user->userDefaultData();
                $user->makeEmployeeRole();
                $user->assignRole($role_r);
            } catch (\Exception $e) {

                $user->delete();

                return redirect('/register')->with('status', __('Email SMTP settings does not configure so please contact to your site admin.'));
            }

            if (empty($lang)) {
                $lang = Utility::getValByName('default_language');
            }

            \App::setLocale($lang);
            // return view('auth.verify-email', compact('lang'));
            if (isset($request->plan) && Crypt::decrypt($request->plan)) {
                return redirect()->route('payment', ['frequency' => 'annually', 'code' => $request->plan]);
            } else {
                return redirect(RouteServiceProvider::HOME);
            }
        } else {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 'company',
                'lang' => Utility::getValByName('default_language'),
                'created_by' => 1,
                'plan' => 1,
                'referral_code' => $code,
                'used_referral_code' => $request->ref_code,
                'email_verified_at' => date("Y-m-d H:i:s"),
            ]);

            $uArr = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            $resp = Utility::sendEmailTemplate1('New User', $user->id, $uArr);
            $role_r = Role::findByName('company');
            $user->userDefaultData();
            $user->assignRole($role_r);
            event(new Registered($user));
            Auth::login($user);

            if (isset($request->plan) && Crypt::decrypt($request->plan)) {
                return redirect()->route('payment', ['code' => $request->plan]);
            } else {
                return redirect(RouteServiceProvider::HOME);
            }
        }
    }
}
