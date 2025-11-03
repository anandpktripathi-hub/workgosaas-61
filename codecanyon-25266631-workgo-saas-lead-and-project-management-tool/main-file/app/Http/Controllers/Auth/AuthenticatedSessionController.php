<?php

namespace App\Http\Controllers\Auth;

use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use App\Models\Projects;
use App\Models\LoginDetail;
use Illuminate\Http\Request;
use App\Events\VerifyReCaptchaToken;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Providers\RouteServiceProvider;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {

    }

    public function store(LoginRequest $request)
    {
        //  dd($request->all());
        $check_user = User::where('email', $request->email)->first();

        if (($check_user) != null) {

            if ($check_user->is_login_enable != 1 && $check_user->type != 'super admin') {
                return redirect()->route('login')->with('error', 'Your Account is Blocked, please contact your Administrator.');
            }
        }

        Utility::setCaptchaConfig();
        $captcha = Utility::settings();

        if(isset($captcha['recaptcha_module']) && $captcha['recaptcha_module'] == 'yes')
        {
            if($captcha['google_recaptcha_version'] == 'v2-checkbox'){
                $validation['g-recaptcha-response'] = 'required|captcha';
            }
            elseif($captcha['google_recaptcha_version'] == 'v3-checkbox'){
                $result = event(new VerifyReCaptchaToken($request));

                if (!isset($result[0]['status']) || $result[0]['status'] != true) {
                    $key = 'g-recaptcha-response';
                    $request->merge([$key => null]); // Set the key to null

                    $validation['g-recaptcha-response'] = 'required';
                }
            }else{
                $validation = [];
            }
        }
        else{
            $validation = [];
        }


        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->delete_status == 0 || $user->is_active == 0) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your Account is Blocked, please contact your Administrator.');
        }

        if ($user->is_disable == 0) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Your Account is disable, please contact your Administrator.');
        }

        $ip = $_SERVER['REMOTE_ADDR'];
        // $ip = '49.36.83.154'; // This is static ip address
        $query = @unserialize(file_get_contents('http://ip-api.com/php/' . $ip));
        $whichbrowser = new \WhichBrowser\Parser($_SERVER['HTTP_USER_AGENT']);
        if ($whichbrowser->device->type == 'bot') {
            return;
        }
        $referrer = isset($_SERVER['HTTP_REFERER']) ? parse_url($_SERVER['HTTP_REFERER']) : null;
        /* Detect extra details about the user */
        $query['browser_name'] = $whichbrowser->browser->name ?? null;
        $query['os_name'] = $whichbrowser->os->name ?? null;
        $query['browser_language'] = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? mb_substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2) : null;
        $query['device_type'] = get_device_type($_SERVER['HTTP_USER_AGENT']);
        $query['referrer_host'] = !empty($referrer['host']);
        $query['referrer_path'] = !empty($referrer['path']);

        isset($query['timezone']) ? date_default_timezone_set($query['timezone']) : '';

        $json = json_encode($query);

        $user = \Auth::user();
        // $currentlocation = $user->current_location;

        if ($user->type != 'company' && $user->type != 'super admin') {
            $login_detail = LoginDetail::create([
                'user_id' => $user->id,
                'ip' => $ip,
                'date' => date('Y-m-d H:i:s'),
                'details' => $json,
                'role' => $user->type,
                'created_by' => $user->created_by,
            ]);
        }

        if ($user->type == 'company') {
            $free_plan = Plan::where('price', '=', '0.0')->first();
            if ($user->plan != $free_plan->id) {
                if (($user->plan_expire_date != null) && date('Y-m-d') > $user->plan_expire_date) {
                    $user->plan = $free_plan->id;
                    $user->plan_expire_date = null;
                    $user->save();

                    $projects = Projects::where('created_by', '=', \Auth::user()->creatorId())->get();
                    $users = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', '!=', 'client')->get();
                    $clients = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', 'client')->get();

                    $projectCount = 0;
                    foreach ($projects as $project) {
                        $projectCount++;
                        if ($projectCount <= $free_plan->max_projects) {
                            $project->is_active = 1;
                            $project->save();
                        } else {
                            $project->is_active = 0;
                            $project->save();
                        }
                    }

                    $userCount = 0;
                    foreach ($users as $user) {
                        $userCount++;
                        if ($userCount <= $free_plan->max_users) {
                            $user->is_active = 1;
                            $user->save();
                        } else {
                            $user->is_active = 0;
                            $user->save();
                        }
                    }
                    $clientCount = 0;
                    foreach ($clients as $client) {
                        $clientCount++;
                        if ($clientCount <= $free_plan->max_clients) {
                            $client->is_active = 1;
                            $client->save();
                        } else {
                            $client->is_active = 0;
                            $client->save();
                        }
                    }

                    $user = \Auth::user();
                    if ($user->type == 'company') {
                        $plan = plan::find($user->plan);
                        if ($plan) {
                            if ($plan->duration != 'Lifetime') {
                                $datetime1 = new \DateTime($user->plan_expire_date);
                                $datetime2 = new \DateTime(date('Y-m-d'));
                                $interval = $datetime2->diff($datetime1);
                                $days = $interval->format('%r%a');
                                if ($days <= 0) {
                                    $user->assignplan(1);
                                    return redirect()->intended(RouteServiceProvider::HOME)->with('error', __('Yore plan is expired'));
                                }
                            }
                        }
                    }
                    return redirect()->route('dashboard')->with('error', 'Your plan expired limit is over, please upgrade your plan');
                }
            }
        }

        return redirect()->intended(RouteServiceProvider::HOME);

    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showLoginForm($lang = '')
    {
        $langList = Utility::langList();
        $lang = array_key_exists($lang, $langList) ? $lang : 'en';
        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }

        \App::setLocale($lang);

        return view('auth.login', compact('lang'));
    }

    public function showLinkRequestForm($lang = '')
    {
        $langList = Utility::langList();
        $lang = array_key_exists($lang, $langList) ? $lang : 'en';
        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }

        \App::setLocale($lang);

        return view('auth.forgot-password', compact('lang'));
    }

}

    function get_device_type($user_agent)
    {
        $mobile_regex = '/(?:phone|windows\s+phone|ipod|blackberry|(?:android|bb\d+|meego|silk|googlebot) .+? mobile|palm|windows\s+ce|opera mini|avantgo|mobilesafari|docomo)/i';
        $tablet_regex = '/(?:ipad|playbook|(?:android|bb\d+|meego|silk)(?! .+? mobile))/i';
        if (preg_match_all($mobile_regex, $user_agent)) {
            return 'mobile';
        } else {
            if (preg_match_all($tablet_regex, $user_agent)) {
                return 'tablet';
            } else {
                return 'desktop';
            }
        }
    }

