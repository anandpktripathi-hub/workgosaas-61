<?php

namespace App\Models;

use App\Models\Mail\CommonEmailTemplate;
use Carbon\Carbon;
use App\Models\Languages;
use Carbon\CarbonPeriod;
use Cookie;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Pusher\Pusher;
use Spatie\GoogleCalendar\Event;
use Termwind\Components\Dd;

class Utility extends Model
{
    private static $fetchsettings = null;
    private static $storageSettings = null;
    private static $cookieSettings = null;
    private static $layoutSettings = null;
    private static $colorsetSetting = null;
    private static $languageSettings = null;
    private static $userType = null;


    // public static function settings(){
    //    if(self::$fetchsettings === null){
    //     self::$fetchsettings = self::fetchsettings();
    //    }
    //    return self::$fetchsettings;
    // }


    public static function settings()
    {
        if (self::$userType == null || is_null(self::$fetchsettings[self::$userType])) {

            $data = DB::table('settings');

            if (Auth::check()) {
                self::$userType = 'other';
                $data = $data->where('created_by', '=', \Auth::user()->creatorId())->get();
                if (count($data) == 0) {
                    self::$userType = 'admin';
                    $data = DB::table('settings')->where('created_by', '=', 1)->get();
                }
            } else {
                self::$userType = 'noAuth';
                $data->where('created_by', '=', 1);
                $data = $data->get();
            }
            self::$fetchsettings[self::$userType] = $data;
        }


        // Utility::fetchSettings();

        $settings = [
            "site_currency" => "USD",
            "site_currency_symbol" => "$",
            "site_enable_stripe" => "off",
            "site_stripe_key" => "",
            "site_stripe_secret" => "",
            "site_enable_paypal" => "off",
            "site_paypal_mode" => "sandbox",
            "site_paypal_client_id" => "",
            "site_paypal_secret_key" => "",
            "site_currency_symbol_position" => "pre",
            "site_date_format" => "M j, Y",
            "site_time_format" => "g:i A",

             //new added for payment
             "nepalste_mode"=>"sandbox",
             "fedapay_mode"=>"sandbox",
             "payhere_mode"=>"sandbox",
             "khalti_mode"=>"sandbox",



            "company_name" => "",
            "company_address" => "",
            "company_city" => "",
            "company_state" => "",
            "company_zipcode" => "",
            "company_country" => "",
            "company_telephone" => "",
            "company_email" => "",
            "company_email_from_name" => "",
            "invoice_prefix" => "#INV",
            "contract_prefix" => "#CON",
            "bug_prefix" => "#ISSUE",
            "estimation_prefix" => "#EST",
            "invoice_template" => "template1",
            "invoice_color" => "fffff",
            "invoice_logo" => "",

            // new added
            "is_qr_enabled"=> "on",
            "is_qr_estimation_enabled"=>"on",



            "estimation_template" => "template1",
            "estimation_color" => "fffff",
            "estimation_logo" => "",
            "default_language" => "en",
            "enable_landing" => "yes",
            "footer_title" => "Payment Information",
            "footer_note" => "Thank you for your business.",
            "signup_button" => 'on',
            'dark_mode' => 'off',
            'is_sidebar_transperent' => 'on',
            'theme_color' => 'theme-3',
            'company_logo_light' => '2light_logo.png',
            'company_logo' => '2logo_dark.png',
            'logo_light' => 'logo-light.png',
            'logo' => 'logo-dark.png',
            'SITE_RTL' => 'off',
            'DISPLAY_LANDING' => 'on',
            'email_verification' => 'off',
            'footer_text' => ' © 2024 workgo-saas',
            "storage_setting" => "local",
            "local_storage_validation" => "jpg,png,jpeg,xls,pdf,xlsx",
            "local_storage_max_upload_size" => "2048000",
            "s3_key" => "",
            "s3_secret" => "",
            "s3_region" => "",
            "s3_bucket" => "",
            "s3_url" => "",
            "s3_endpoint" => "",
            "s3_max_upload_size" => "",
            "s3_storage_validation" => "",
            "wasabi_key" => "",
            "wasabi_secret" => "",
            "wasabi_region" => "",
            "wasabi_bucket" => "",
            "wasabi_url" => "",
            "wasabi_root" => "",
            "wasabi_max_upload_size" => "",
            "wasabi_storage_validation" => "",
            "google_calender_json_file" => "",
            "meta_keyword" => "",
            "meta_description" => "",
            "meta_image" => "",
            'cookie_consent' => 'on',
            'necessary_cookies' => 'on',
            'cookie_logging' => 'on',
            'cookie_title' => 'We use cookies!',
            'cookie_description' => 'Hi, this website uses essential cookies to ensure its proper operation and tracking cookies to understand how you interact with it',
            'strictly_cookie_title' => 'Strictly necessary cookies',
            'strickly_cookie_description' => 'These cookies are essential for the proper functioning of my website. Without these cookies, the website would not work properly',
            'contact_us_desc' => 'For any queries in relation to our policy on cookies and your choices, please contact us',
            'contact_us_url' => '#',
            'chatgpt_key' => '',
            'disable_lang' => '',
            'recaptcha_module' => '',

            // new added
            "google_recaptcha_version" => "",
            'google_recaptcha_key' => '',
            'google_recaptcha_secret' => '',
            'color' => '',
            'logo_light' => '',
            'dark_mode' => '',
            'logo' => '',
            'color_flag' => '',
            'company_favicon' => ''

        ];

        foreach (self::$fetchsettings[self::$userType] as $row) {
            $settings[$row->name] = $row->value;
        }
        // $user = User::where('type','super admin')->first();

        // $theme_setting = DB::table('settings')->where('created_by',$user->id)->whereIn('name',['theme_color','is_sidebar_transperent','dark_mode','SITE_RTL'])->get();

        // if(count($theme_setting)>0){
        //     foreach($theme_setting as $row)
        //     {
        //         $settings[$row->name] = $row->value;
        //     }
        // }

        return $settings;
    }

    public static function getStorageSetting()
    {
        // if (is_null(self::$fetchsettings)) {
        //     $data = DB::table('settings');
        //     $data = $data->where('created_by', '=', 1);
        //     $data = $data->get();

        //     self::$fetchsettings = $data;
        // }

        $settings = self::settings();

        // Utility::fetchSettings();

        $settings = [
            "storage_setting" => "local",
            "local_storage_validation" => "jpg,png,jpeg,xls,pdf,xlsx",
            "local_storage_max_upload_size" => "2048000",
            "s3_key" => "",
            "s3_secret" => "",
            "s3_region" => "",
            "s3_bucket" => "",
            "s3_url" => "",
            "s3_endpoint" => "",
            "s3_max_upload_size" => "",
            "s3_storage_validation" => "",
            "wasabi_key" => "",
            "wasabi_secret" => "",
            "wasabi_region" => "",
            "wasabi_bucket" => "",
            "wasabi_url" => "",
            "wasabi_root" => "",
            "wasabi_max_upload_size" => "",
            "wasabi_storage_validation" => "",
        ];

        foreach ($settings as $key => $value) {
            $settings[$key] = $value;
        }

        return $settings;
    }

    public static function get_cookie_var($var)
    {
        $data = '';
        if ($var == 'SITE_RTL') {
            $data = !empty(Cookie::get('SITE_RTL')) ? Cookie::get('SITE_RTL') : '';
        } else if ($var == 'THEME_COLOR') {
            $data = !empty(Cookie::get('THEME_COLOR')) ? Cookie::get('THEME_COLOR') : 'theme-3';
        } else if ($var == 'is_sidebar_transperent') {
            $is_sidebar_transperent = !empty(Cookie::get('is_sidebar_transperent')) ? Cookie::get('is_sidebar_transperent') : 'on';
            $SITE_RTL = !empty(Cookie::get('SITE_RTL')) ? Cookie::get('SITE_RTL') : '';
            $data = ($is_sidebar_transperent == 'on' || $SITE_RTL == 'on') ? 'on' : 'off';
        } else if ($var == 'dark_mode') {
            $SITE_RTL = !empty(Cookie::get('SITE_RTL')) ? Cookie::get('SITE_RTL') : '';
            $dark_mode = !empty(Cookie::get('dark_mode')) ? Cookie::get('dark_mode') : '';
            $data = ($dark_mode != 'on' || $SITE_RTL == 'on') ? 'off' : 'on';
        }

        return $data;
    }

    public static function settingsById($id)
    {
        $data = DB::table('settings');
        $invoice = Invoice::where('id', $id)->first();

        if ($invoice) {
            $users = User::where('id', $invoice->created_by)->first();
        } else {
            $users = User::where('id', \Auth::user()->id)->first();
        }

        $data->where('created_by', '=', $users->id);

        $data = $data->get();

        $settings = [
            "site_currency" => "USD",
            "site_currency_symbol" => "$",
            "site_enable_stripe" => "off",
            "site_stripe_key" => "",
            "site_stripe_secret" => "",
            "site_enable_paypal" => "off",
            "site_paypal_mode" => "sandbox",
            "site_paypal_client_id" => "",
            "site_paypal_secret_key" => "",
            "site_currency_symbol_position" => "pre",
            "site_date_format" => "M j, Y",
            "site_time_format" => "g:i A",

            //new added for payment
            "nepalste_mode"=>"sandbox",
            "fedapay_mode"=>"sandbox",
            "payhere_mode"=>"sandbox",


            "company_name" => "",
            "company_address" => "",
            "company_city" => "",
            "company_state" => "",
            "company_zipcode" => "",
            "company_country" => "",
            "company_telephone" => "",
            "company_email" => "",
            "company_email_from_name" => "",
            "invoice_prefix" => "#INV",
            "contract_prefix" => "#CON",
            "bug_prefix" => "#ISSUE",
            "estimation_prefix" => "#EST",
            "invoice_template" => "template1",
            "invoice_color" => "fffff",
            "invoice_logo" => "",

             // new added for qr code
             "is_qr_enabled"=> "on",
             "is_qr_estimation_enabled"=>"on",


            "estimation_template" => "template1",
            "estimation_color" => "fffff",
            "estimation_logo" => "",
            "default_language" => "en",
            "enable_landing" => "yes",
            "footer_title" => "Payment Information",
            "footer_note" => "Thank you for your business.",
            'dark_mode' => 'off',
            'is_sidebar_transperent' => 'on',
            'theme_color' => 'theme-3',
            'company_logo_light' => '2light_logo.png',
            'company_logo' => '2logo_dark.png',
            'logo_light' => 'logo-light.png',
            'logo' => 'logo-dark.png',
            'DISPLAY_LANDING' => 'on'
        ];

        foreach ($data as $row) {
            $settings[$row->name] = $row->value;
        }
        return $settings;

        $user = User::where('type', 'super admin')->first();

        if (!is_null($user)) {
            $theme_setting = DB::table('settings')->where('created_by', $user->id)->whereIn('name', ['theme_color', 'is_sidebar_transperent', 'dark_mode', 'SITE_RTL'])->get();

            if (count($theme_setting) > 0) {
                foreach ($theme_setting as $row) {
                    $settings[$row->name] = $row->value;
                }
            }
        }
    }

    //use for get data in slack and telegram notification
    public static function getsettingsById($id)
    {
        $data = DB::table('settings');

        if ($id) {
            $users = User::where('id', $id)->first();
        } else {
            $users = User::where('id', \Auth::user()->id)->first();
        }

        $data->where('created_by', '=', $users->id);

        $data = $data->get();

        $settings = [
            "site_currency" => "USD",
            "site_currency_symbol" => "$",
            "site_enable_stripe" => "off",
            "site_stripe_key" => "",
            "site_stripe_secret" => "",
            "site_enable_paypal" => "off",
            "site_paypal_mode" => "sandbox",
            "site_paypal_client_id" => "",
            "site_paypal_secret_key" => "",
            "site_currency_symbol_position" => "pre",
            "site_date_format" => "M j, Y",
            "site_time_format" => "g:i A",
            "company_name" => "",
            "company_address" => "",
            "company_city" => "",
            "company_state" => "",
            "company_zipcode" => "",
            "company_country" => "",
            "company_telephone" => "",
            "company_email" => "",
            "company_email_from_name" => "",
            "invoice_prefix" => "#INV",
            "contract_prefix" => "#CON",
            "bug_prefix" => "#ISSUE",
            "estimation_prefix" => "#EST",
            "invoice_template" => "template1",
            "invoice_color" => "fffff",
            "invoice_logo" => "",

             // new added
             "is_qr_enabled"=> "on",
             "is_qr_estimation_enabled"=>"on",


            "estimation_template" => "template1",
            "estimation_color" => "fffff",
            "estimation_logo" => "",
            "default_language" => "en",
            "enable_landing" => "yes",
            "footer_title" => "Payment Information",
            "footer_note" => "Thank you for your business.",
            'dark_mode' => 'off',
            'is_sidebar_transperent' => 'on',
            'theme_color' => 'theme-3',
            'company_logo_light' => '2light_logo.png',
            'company_logo' => '2logo_dark.png',
            'logo_light' => 'logo-light.png',
            'logo' => 'logo-dark.png',
            'DISPLAY_LANDING' => 'on',
            'cookie_consent' => '',
            'pusher_app_id' => '',
            'pusher_app_key' => '',
            'pusher_app_secret' => '',
            'pusher_app_cluster' => '',
            'color' => '',
            'logo_light' => '',
            'dark_mode' => '',
            'logo' => '',
            'color_flag' => '',
            'company_favicon' => '',
            'mail_driver' => '',
            'mail_host' => '',
            'mail_port' => '',
            'mail_encryption' => '',
            'mail_username' => '',
            'mail_password' => '',
            'mail_from_address' => '',
            'mail_from_name' => '',
        ];

        foreach ($data as $row) {
            $settings[$row->name] = $row->value;
        }
        return $settings;

        $user = User::where('type', 'super admin')->first();

        if (!is_null($user)) {
            $theme_setting = DB::table('settings')->where('created_by', $user->id)->whereIn('name', ['theme_color', 'is_sidebar_transperent', 'dark_mode', 'SITE_RTL'])->get();

            if (count($theme_setting) > 0) {
                foreach ($theme_setting as $row) {
                    $settings[$row->name] = $row->value;
                }
            }
        }
    }

    public static function payment_settings()
    {
        $data = DB::table('admin_payment_settings');
        $data->where('created_by', '=', 1);
        // }
        $data = $data->get();
        $res = [];
        foreach ($data as $key => $value) {
            $res[$value->name] = $value->value;
        }
        return $res;
    }

    public static function invoice_payment_settings($id)
    {
        $data = [];
        $user = User::where(['id' => $id])->first();

        if (!is_null($user)) {
            $data = DB::table('admin_payment_settings');
            $data->where('created_by', '=', $user->id);
            $data = $data->get();
        }

        $res = [];
        foreach ($data as $key => $value) {
            $res[$value->name] = $value->value;
        }

        return $res;
    }

    public static function set_payment_settings()
    {
        $data = DB::table('admin_payment_settings');

        if (Auth::check()) {
            $data->where('created_by', '=', Auth::user()->creatorId());
        } else {
            $data->where('created_by', '=', 1);
        }
        $data = $data->get();

        $res = [];
        foreach ($data as $key => $value) {
            $res[$value->name] = $value->value;
        }

        return $res;
    }

    public static function error_res($msg = "", $args = array())
    {
        $msg = $msg == "" ? "error" : $msg;
        $msg_id = 'error.' . $msg;
        $converted = \Lang::get($msg_id, $args);
        $msg = $msg_id == $converted ? $msg : $converted;
        $json = array(
            'flag' => 0,
            'msg' => $msg,
        );

        return $json;
    }

    public static function success_res($msg = "", $args = array())
    {
        $msg = $msg == "" ? "success" : $msg;
        $msg_id = 'success.' . $msg;
        $converted = \Lang::get($msg_id, $args);
        $msg = $msg_id == $converted ? $msg : $converted;
        $json = array(
            'flag' => 1,
            'msg' => $msg,
        );

        return $json;
    }

    public static function getValByName($key)
    {
        $setting = self::settings();

        if (!isset($setting[$key]) || empty($setting[$key])) {
            $setting[$key] = '';
        }
        return $setting[$key];
    }

    // public static function languages()
    // {
    //     $dir = base_path() . '/resources/lang/';
    //     $glob = glob($dir . "*", GLOB_ONLYDIR);
    //     $arrLang = array_map(
    //         function ($value) use ($dir) {
    //             return str_replace($dir, '', $value);
    //         },
    //         $glob
    //     );
    //     $arrLang = array_map(
    //         function ($value) use ($dir) {
    //             return preg_replace('/[0-9]+/', '', $value);
    //         },
    //         $arrLang
    //     );
    //     $arrLang = array_filter($arrLang);

    //     return $arrLang;
    // }

    // public static function LanguageSettings(){
    //     if(self::$languageSettings === null){
    //      self::$languageSettings = self::languages();
    //     }
    //     return self::$languageSettings;
    //  }


    public static function languages()
    {
        // $languages = self::settings();

        if (self::$languageSettings === null) {
            $languages = Utility::langList();
            if (Schema::hasTable('languages')) {
                $settings = Utility::settings();
                if (!empty($settings['disable_lang'])) {
                    $disabledlang = explode(',', $settings['disable_lang']);
                    $languages = Languages::whereNotIn('code', $disabledlang)->pluck('fullname', 'code');
                } else {
                    $languages = Languages::pluck('fullname', 'code');
                }
                self::$languageSettings = $languages;
            }
        }
        return self::$languageSettings;
    }

    public static function setEnvironmentValue(array $values)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);

        if (count($values) > 0) {
            foreach ($values as $envKey => $envValue) {
                $keyPosition = strpos($str, "{$envKey}=");
                $endOfLinePosition = strpos($str, "\n", $keyPosition);
                $oldLine = substr($str, $keyPosition, $endOfLinePosition - $keyPosition);
                // If key does not exist, add it
                if (!$keyPosition || !$endOfLinePosition || !$oldLine) {
                    $str .= "{$envKey}='{$envValue}'\n";
                } else {
                    $str = str_replace($oldLine, "{$envKey}='{$envValue}'", $str);
                }
            }
        }
        $str = substr($str, 0, -1);
        $str .= "\n";
        if (!file_put_contents($envFile, $str)) {
            return false;
        }

        return true;
    }

    public static function dateFormat($date)
    {
        $settings = self::settings();

        return date($settings['site_date_format'], strtotime($date));
    }

    public static function contractNumberFormat($number)
    {
        $settings = self::settings();

        return $settings["contract_prefix"] . sprintf("%05d", $number);
    }

    public static function invoiceNumberFormat($number)
    {
        $settings = self::settings();

        return $settings["invoice_prefix"] . sprintf("%05d", $number);
    }

    public static function estimateNumberFormat($number)
    {
        $settings = self::settings();

        return $settings["estimation_prefix"] . sprintf("%05d", $number);
    }

    public static function sendNotification($type, $user_id, $obj)
    {
        $settings = self::getsettingsById(1);

        if ($user_id != \Auth::user()->id) {
            $notification = Notification::create(
                [
                    'user_id' => $user_id,
                    'type' => $type,
                    'data' => json_encode($obj),
                    'is_read' => 0,
                ]
            );

            // Push Notification
            $options = array(
                'cluster' => $settings['pusher_app_cluster'],
                'useTLS' => true,
            );

            $pusher = new Pusher(
                $settings['pusher_app_key'],
                $settings['pusher_app_secret'],
                $settings['pusher_app_id'],
                $options
            );
            $data = [];
            $data['html'] = $notification->toHtml();
            $data['user_id'] = $notification->user_id;

            if (!empty($settings['pusher_app_key']) && !empty($settings['pusher_app_secret']) && !empty($settings['pusher_app_id'])) {
                $pusher->trigger('send_notification', 'notification', $data);
            }

            // End Push Notification
        }
    }

    public static function templateData()
    {
        $arr = [];
        $arr['colors'] = [
            '003580',
            '666666',
            '6777f0',
            'f50102',
            'f9b034',
            'fbdd03',
            'c1d82f',
            '37a4e4',
            '8a7966',
            '6a737b',
            '050f2c',
            '0e3666',
            '3baeff',
            '3368e6',
            'b84592',
            'f64f81',
            'f66c5f',
            'fac168',
            '46de98',
            '40c7d0',
            'be0028',
            '2f9f45',
            '371676',
            '52325d',
            '511378',
            '0f3866',
            '48c0b6',
            '297cc0',
            'ffffff',
            '000',
        ];
        $arr['templates'] = [
            "template1" => "New York",
            "template2" => "Toronto",
            "template3" => "Rio",
            "template4" => "London",
            "template5" => "Istanbul",
            "template6" => "Mumbai",
            "template7" => "Hong Kong",
            "template8" => "Tokyo",
            "template9" => "Sydney",
            "template10" => "Paris",
        ];

        return $arr;
    }

    // Email Template Modules Function START
    // Common Function That used to send mail with check all cases
    public static function sendEmailTemplate($emailTemplate, $user_id, $obj)
    {
        $usr = Auth::user();
        if ($user_id != $usr->id) {
            $mailTo = User::find($user_id)->email;

            if ($usr->type != 'super admin') {
                // find template is exist or not in our record
                $template = EmailTemplate::where('name', 'LIKE', $emailTemplate)->first();

                if (isset($template) && !empty($template)) {
                    // check template is active or not by company
                    $is_active = UserEmailTemplate::where('template_id', '=', $template->id)->where('user_id', '=', $usr->creatorId())->first();

                    if ($is_active->is_active == 1) {
                        if (Auth::user()->type == 'super admin') {
                            $settings = Utility::getsettingsById(1);
                        } else {
                            $settings = Utility::getsettingsById(Auth::user()->id);
                        }

                        $setting = [
                            'mail_driver' => '',
                            'mail_host' => '',
                            'mail_port' => '',
                            'mail_encryption' => '',
                            'mail_username' => '',
                            'mail_password' => '',
                            'mail_from_address' => '',
                            'mail_from_name' => '',
                        ];

                        foreach ($setting as $name => $value) {
                            $setting[$name] = $value;
                        }

                        $isAllEmpty = empty($setting['mail_driver']);

                        if (Auth::user()->type == 'company' && $isAllEmpty) {
                            $setting = Utility::getsettingsById(1);
                        }

                        // get email content language base
                        $content = EmailTemplateLang::where('parent_id', '=', $template->id)->where('lang', 'LIKE', $usr->lang)->first();
                        $content->from = $template->from;
                        if (!empty($content->content)) {
                            $content->content = self::replaceVariable($content->content, $obj);
                            // send email
                            try {
                                // config(
                                //     [
                                //         'mail.driver' => $settings['mail_driver'],
                                //         'mail.host' => $settings['mail_host'],
                                //         'mail.port' => $settings['mail_port'],
                                //         'mail.encryption' => $settings['mail_encryption'],
                                //         'mail.username' => $settings['mail_username'],
                                //         'mail.password' => $settings['mail_password'],
                                //         'mail.from.address' => $settings['mail_from_address'],
                                //         'mail.from.name' => $settings['mail_from_name'],
                                //     ]
                                // );
                                config(
                                    [
                                        'mail.driver' => $settings['mail_driver'] ? $settings['mail_driver'] : $setting['mail_driver'],
                                        'mail.host' => $settings['mail_host'] ? $settings['mail_host'] : $setting['mail_host'],
                                        'mail.port' => $settings['mail_port'] ? $settings['mail_port'] : $setting['mail_port'],
                                        'mail.encryption' => $settings['mail_encryption'] ? $settings['mail_encryption'] : $setting['mail_encryption'],
                                        'mail.username' => $settings['mail_username'] ? $settings['mail_username'] : $setting['mail_username'],
                                        'mail.password' => $settings['mail_password'] ? $settings['mail_password'] : $setting['mail_password'],
                                        'mail.from.address' => $settings['mail_from_address'] ? $settings['mail_from_address'] : $setting['mail_from_address'],
                                        'mail.from.name' => $settings['mail_from_name'] ? $settings['mail_from_name'] : $setting['mail_from_name'],
                                    ]
                                );
                                Mail::to($mailTo)->send(new CommonEmailTemplate($content, $settings));
                            } catch (\Exception $e) {
                                $error = __('E-Mail has been not sent due to SMTP configuration');
                            }

                            if (isset($error)) {
                                $arReturn = [
                                    'is_success' => false,
                                    'error' => $error,
                                ];
                            } else {
                                $arReturn = [
                                    'is_success' => true,
                                    'error' => false,
                                ];
                            }
                        } else {
                            $arReturn = [
                                'is_success' => false,
                                'error' => __('Mail not send, email is empty'),
                            ];
                        }

                        return $arReturn;
                    } else {
                        return [
                            'is_success' => true,
                            'error' => false,
                        ];
                    }
                } else {
                    return [
                        'is_success' => false,
                        'error' => __('Mail not send, email not found'),
                    ];
                }
            }
        }
    }

    public static function sendEmailTemplate1($emailTemplate, $user_id, $obj)
    {
        $mailTo = User::find($user_id)->email;
        $template = EmailTemplate::where('name', 'LIKE', $emailTemplate)->first();
        // check template is active or not by company
        $is_active = UserEmailTemplate::where('template_id', '=', $template->id)->where('user_id', '=')->first();

        if (Auth::check()) {
            $settings = Utility::getsettingsById(Auth::user()->id);
        } else {

            $settings = Utility::getsettingsById(1);
        }

        // get email content language base
        $content = EmailTemplateLang::where('parent_id', '=', $template->id)->where('lang', '=', 'en')->first();

        $content->from = $template->from;
        if (!empty($content->content)) {
            $content->content = self::replaceVariable($content->content, $obj);

            // send email
            try {
                config(
                    [
                        'mail.driver' => $settings['mail_driver'],
                        'mail.host' => $settings['mail_host'],
                        'mail.port' => $settings['mail_port'],
                        'mail.encryption' => $settings['mail_encryption'],
                        'mail.username' => $settings['mail_username'],
                        'mail.password' => $settings['mail_password'],
                        'mail.from.address' => $settings['mail_from_address'],
                        'mail.from.name' => $settings['mail_from_name'],
                    ]
                );
                Mail::to($mailTo)->send(new CommonEmailTemplate($content, $settings));
            } catch (\Exception $e) {
                $error = __('E-Mail has been not sent due to SMTP configuration');
            }

            if (isset($error)) {
                $arReturn = [
                    'is_success' => false,
                    'error' => $error,
                ];
            } else {
                $arReturn = [
                    'is_success' => true,
                    'error' => false,
                ];
            }
        } else {
            $arReturn = [
                'is_success' => false,
                'error' => __('Mail not send, email is empty'),
            ];
        }

        return $arReturn;
    }

    // used for replace email variable (parameter 'template_name','id(get particular record by id for data)')
    public static function replaceVariable($content, $obj)
    {
        $arrVariable = [
            '{project_name}',
            '{project_label}',
            '{project_status}',
            '{task_name}',
            '{task_priority}',
            '{task_status}',
            '{task_old_stage}',
            '{task_new_stage}',
            '{estimation_name}',
            '{estimation_client}',
            '{estimation_status}',
            '{app_name}',
            '{company_name}',
            '{email}',
            '{password}',
            '{app_url}',
            '{contract_client}',
            '{contract_subject}',
            '{contract_project}',
            '{contract_start_date}',
            '{contract_end_date}',
            '{lead_company_name}',
            '{employee_name}',
            '{milestone_company_name}',
            '{invoice_id}',
            '{paid_amount}',
            '{remaining_amount}',
        ];
        $arrValue = [
            'project_name' => '-',
            'project_label' => '-',
            'project_status' => '-',
            'task_name' => '-',
            'task_priority' => '-',
            'task_status' => '-',
            'task_old_stage' => '-',
            'task_new_stage' => '-',
            'estimation_name' => '-',
            'estimation_client' => '-',
            'estimation_status' => '-',
            'app_name' => '-',
            'company_name' => '-',
            'email' => '-',
            'password' => '-',
            'app_url' => '-',
            'contract_client' => '-',
            'contract_subject' => '-',
            'contract_project' => '-',
            'contract_start_date' => '-',
            'contract_end_date' => '-',
            'lead_company_name' => '-',
            'employee_name' => '-',
            'milestone_company_name' => '-',
            'invoice_id' => '-',
            'paid_amount' => '-',
            'remaining_amount' => '-',
        ];

        foreach ($obj as $key => $val) {
            $arrValue[$key] = $val;
        }

        $arrValue['app_name'] = env('APP_NAME');
        $arrValue['company_name'] = self::settings()['company_name'];
        $arrValue['app_url'] = '<a href="' . env('APP_URL') . '" target="_blank">' . env('APP_URL') . '</a>';

        return str_replace($arrVariable, array_values($arrValue), $content);
    }

    // Make Entry in email_tempalte_lang table when create new language
    public static function makeEmailLang($lang)
    {
        $template = EmailTemplate::all();
        foreach ($template as $t) {
            $default_lang = EmailTemplateLang::where('parent_id', '=', $t->id)->where('lang', 'LIKE', 'en')->first();
            $emailTemplateLang = new EmailTemplateLang();
            $emailTemplateLang->parent_id = $t->id;
            $emailTemplateLang->lang = $lang;
            $emailTemplateLang->subject = $default_lang->subject;
            $emailTemplateLang->content = $default_lang->content;
            $emailTemplateLang->save();
        }
    }
    // Email Template Modules Function END


    // Make Entry in Notification_template_lang table when create new language
    public static function makeTempLang($lang)
    {
        $temp = NotificationTemplates::all();
        foreach ($temp as $t) {
            $default_lang = NotificationTemplateLangs::where('parent_id', '=', $t->id)->where('lang', 'LIKE', 'en')->first();
            $templateLang = new NotificationTemplateLangs();
            $templateLang->parent_id = $t->id;
            $templateLang->lang = $lang;
            $templateLang->content = $default_lang->content;
            $templateLang->variables = $default_lang->variables;
            $templateLang->created_by = \Auth::user()->id;
            $templateLang->save();
        }
    }
    // Notification Template Function END


    // get font-color code accourding to bg-color
    public static function hex2rgb($hex)
    {
        $hex = str_replace("#", "", $hex);

        if (strlen($hex) == 3) {
            $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
            $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
            $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
        } else {
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }
        $rgb = array(
            $r,
            $g,
            $b,
        );

        //return implode(",", $rgb); // returns the rgb values separated by commas
        return $rgb; // returns an array with the rgb values
    }

    public static function getFontColor($color_code)
    {
        $rgb = self::hex2rgb($color_code);
        $R = $G = $B = $C = $L = $color = '';

        $R = (floor($rgb[0]));
        $G = (floor($rgb[1]));
        $B = (floor($rgb[2]));

        $C = [
            $R / 255,
            $G / 255,
            $B / 255,
        ];

        for ($i = 0; $i < count($C); ++$i) {
            if ($C[$i] <= 0.03928) {
                $C[$i] = $C[$i] / 12.92;
            } else {
                $C[$i] = pow(($C[$i] + 0.055) / 1.055, 2.4);
            }
        }

        $L = 0.2126 * $C[0] + 0.7152 * $C[1] + 0.0722 * $C[2];

        if ($L > 0.179) {
            $color = 'black';
        } else {
            $color = 'white';
        }

        return $color;
    }

    // Function not used any where just create for translate some keyword language based.
    public function extraKeyword()
    {
        [
            __('account'),
            __('user'),
            __('client'),
            __('role'),
            __('company settings'),
            __('project'),
            __('product'),
            __('lead'),
            __('lead stage'),
            __('project stage'),
            __('lead source'),
            __('label'),
            __('product unit'),
            __('expense category'),
            __('expense'),
            __('tax'),
            __('invoice'),
            __('payment'),
            __('invoice product'),
            __('invoice payment'),
            __('task'),
            __('checklist'),
            __('plan'),
            __('note'),
            __('bug report'),
            __('timesheet'),
            __('language'),
            __('permission'),
            __('system settings'),
            __('Create Milestone'),
            __('Upload File'),
            __('Create Task'),
            __('Move'),
        ];
    }

    // End
    public static function get_messenger_packages_migration()
    {
        $totalMigration = 0;
        $messengerPath = glob(base_path() . '/vendor/munafio/chatify/database/migrations' . DIRECTORY_SEPARATOR . '*.php');

        if (!empty($messengerPath)) {
            $messengerMigration = str_replace('.php', '', $messengerPath);
            $totalMigration = count($messengerMigration);
        }

        return $totalMigration;
    }

    public static function getDateFormated($date, $time = false)
    {
        if (!empty($date) && $date != '0000-00-00') {
            if ($time == true) {
                return date("d M Y H:i A", strtotime($date));
            } else {
                return date("d M Y", strtotime($date));
            }
        } else {
            return '';
        }
    }

    public static function delete_directory($dir)
    {
        if (!file_exists($dir)) {
            return true;
        }

        if (!is_dir($dir)) {
            return unlink($dir);
        }

        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }

            if (!self::delete_directory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }

        return rmdir($dir);
    }

    public static function diffance_to_time($start, $end)
    {
        $start = new Carbon($start);
        $end = new Carbon($end);
        $totalDuration = $start->diffInSeconds($end);

        return $totalDuration;
    }

    public static function second_to_time($seconds = 0)
    {
        $H = floor($seconds / 3600);
        $i = ($seconds / 60) % 60;
        $s = $seconds % 60;

        $time = sprintf("%02d:%02d:%02d", $H, $i, $s);

        return $time;
    }

    public static function send_slack_msg($slug, $obj, $user_id = null)
    {
        if (!empty($user_id)) {
            $user = User::find($user_id);
        } else {
            $user = \Auth::user();
        }

        $notification_template = NotificationTemplates::where('type', 'slack')->where('slug', $slug)->first();
        if (!empty($notification_template) && !empty($obj)) {
            $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', $user->lang)->where('created_by', '=', $user->creatorId())->first();
            if (empty($curr_noti_tempLang)) {
                $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', $user->lang)->first();
            }
            if (empty($curr_noti_tempLang)) {
                $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', 'en')->first();
            }
            if (!empty($curr_noti_tempLang) && !empty($curr_noti_tempLang->content)) {
                $msg = self::replaceVariable($curr_noti_tempLang->content, $obj);
            }
        }
        if (isset($msg)) {

            $settings = Utility::getsettingsById($user->id);
            if (isset($settings['slack_webhook']) && !empty($settings['slack_webhook'])) {
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $settings['slack_webhook']);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['text' => $msg]));

                $headers = array();
                $headers[] = 'Content-Type: application/json';
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

                $result = curl_exec($ch);
                if (curl_errno($ch)) {
                    echo 'Error:' . curl_error($ch);
                }
                curl_close($ch);
            }
        }
    }

    public static function send_telegram_msg($slug, $obj, $user_id = null)
    {
        if (!empty($user_id)) {
            $user = User::find($user_id);
        } else {
            $user = \Auth::user();
        }

        $notification_template = NotificationTemplates::where('type', 'slack')->where('slug', $slug)->first();
        if (!empty($notification_template) && !empty($obj)) {
            $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', $user->lang)->where('created_by', '=', $user->creatorId())->first();
            if (empty($curr_noti_tempLang)) {
                $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', $user->lang)->first();
            }
            if (empty($curr_noti_tempLang)) {
                $curr_noti_tempLang = NotificationTemplateLangs::where('parent_id', '=', $notification_template->id)->where('lang', 'en')->first();
            }
            if (!empty($curr_noti_tempLang) && !empty($curr_noti_tempLang->content)) {
                $msg = self::replaceVariable($curr_noti_tempLang->content, $obj);
            }
        }
        if (isset($msg)) {

            $settings = Utility::getsettingsById($user->id);
            // Set your Bot ID and Chat ID.
            $telegrambot = $settings['telegram_token'];
            $telegramchatid = $settings['telegram_chatid'];
            // Function call with your own text or variable
            $url = 'https://api.telegram.org/bot' . $telegrambot . '/sendMessage';
            $data = array(
                'chat_id' => $telegramchatid,
                'text' => $msg,
            );
            $options = array(
                'http' => array(
                    'method' => 'POST',
                    'header' => "Content-Type:application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query($data),
                ),
            );
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            $url = $url;
        }
    }

    public static function colorset()
    {
        if (\Auth::user()) {
            if (\Auth::user()->type == 'super admin') {
                $user = \Auth::user();
                $setting = DB::table('settings')->where('created_by', $user->id)->pluck('value', 'name')->toArray();
            } else {
                $setting = DB::table('settings')->where('created_by', \Auth::user()->creatorId())->pluck('value', 'name')->toArray();
            }
        } else {
            $user = User::where('type', 'super admin')->first();
            $setting = DB::table('settings')->where('created_by', $user->id)->pluck('value', 'name')->toArray();
        }

        if (!isset($setting['color'])) {
            $setting = self::settings();
        }
        return $setting;
    }

    public static function GetLogo()
    {
        $setting = self::settings();
        if ($setting['dark_mode'] == 'on') {
            return 'logo-light.png';
        } else {
            return 'logo-dark.png';
        }
    }

    public static function getLayoutsSetting()
    {
        if (is_null(self::$fetchsettings)) {
            $data = DB::table('settings');

            if (\Auth::check()) {
                $data = $data->where('created_by', '=', \Auth::user()->creatorId())->get();
                if (count($data) == 0) {
                    $data = DB::table('settings')->where('created_by', '=', 1)->get();
                }
            } else {
                $data = $data->where('created_by', '=', 1)->get();
            }
            self::$fetchsettings = $data;
        }

        $settings = [
            "is_sidebar_transperent" => "on",
            "dark_mode" => "off",
            "theme_color" => "theme-3",
            "SITE_RTL" => "off",
            "company_logo_light" => "",
            "company_logo" => "",
            "company_favicon" => "",
        ];

        foreach (self::$fetchsettings as $row) {
            $settings[$row->name] = $row->value;
        }

        return $settings;
    }

    public static function get_superadmin_logo()
    {
        // $is_dark_mode = Cookie::get('dark_mode');
        $setting = Utility::settings();
        $is_dark_mode = $setting['dark_mode'];
        if ($is_dark_mode == 'on') {
            return 'logo-light.png';
        } else {
            return 'logo-dark.png';
        }
    }

    public static function get_company_logo()
    {
        // $is_dark_mode = Cookie::get('dark_mode');
        $setting = Utility::settings();
        $is_dark_mode = $setting['dark_mode'];
        if ($is_dark_mode == 'on') {

            return Utility::getValByName('company_logo_light');
        } else {
            return Utility::getValByName('company_logo');
        }
    }

    public static function getFirstSeventhWeekDay($week = null)
    {
        $first_day = $seventh_day = null;

        if (isset($week)) {
            $first_day = Carbon::now()->addWeeks($week)->startOfWeek();
            $seventh_day = Carbon::now()->addWeeks($week)->endOfWeek();
        }

        $dateCollection['first_day'] = $first_day;
        $dateCollection['seventh_day'] = $seventh_day;

        $period = CarbonPeriod::create($first_day, $seventh_day);

        foreach ($period as $key => $dateobj) {
            $dateCollection['datePeriod'][$key] = $dateobj;
        }

        return $dateCollection;
    }

    public static function upload_file($request, $key_name, $name, $path, $custom_validation = [])
    {
        try {
            $settings = self::settings();

            if (!empty($settings['storage_setting'])) {

                if ($settings['storage_setting'] == 'wasabi') {

                    config(
                        [
                            'filesystems.disks.wasabi.key' => $settings['wasabi_key'],
                            'filesystems.disks.wasabi.secret' => $settings['wasabi_secret'],
                            'filesystems.disks.wasabi.region' => $settings['wasabi_region'],
                            'filesystems.disks.wasabi.bucket' => $settings['wasabi_bucket'],
                            'filesystems.disks.wasabi.endpoint' => 'https://s3.' . $settings['wasabi_region'] . '.wasabisys.com',
                        ]
                    );

                    $max_size = !empty($settings['wasabi_max_upload_size']) ? $settings['wasabi_max_upload_size'] : '2048';
                    $mimes = !empty($settings['wasabi_storage_validation']) ? $settings['wasabi_storage_validation'] : '';
                } else if ($settings['storage_setting'] == 's3') {
                    config(
                        [
                            'filesystems.disks.s3.key' => $settings['s3_key'],
                            'filesystems.disks.s3.secret' => $settings['s3_secret'],
                            'filesystems.disks.s3.region' => $settings['s3_region'],
                            'filesystems.disks.s3.bucket' => $settings['s3_bucket'],
                            'filesystems.disks.s3.use_path_style_endpoint' => false,
                        ]
                    );
                    $max_size = !empty($settings['s3_max_upload_size']) ? $settings['s3_max_upload_size'] : '2048';
                    $mimes = !empty($settings['s3_storage_validation']) ? $settings['s3_storage_validation'] : '';
                } else {
                    $max_size = !empty($settings['local_storage_max_upload_size']) ? $settings['local_storage_max_upload_size'] : '2048000000';

                    $mimes = !empty($settings['local_storage_validation']) ? $settings['local_storage_validation'] : '2048000000';
                }

                $file = $request->$key_name;

                if (count($custom_validation) > 0) {
                    $validation = $custom_validation;
                } else {

                    $validation = [
                        'mimes:' . $mimes,
                        'max:' . $max_size,
                    ];
                }
                $validator = \Validator::make($request->all(), [
                    $key_name => $validation,
                ]);

                if ($validator->fails()) {
                    $res = [
                        'flag' => 0,
                        'msg' => $validator->messages()->first(),
                    ];
                    return $res;
                } else {

                    $name = $name;

                    if ($settings['storage_setting'] == 'local') {
                        $request->$key_name->move(storage_path($path), $name);
                        $path = $path . $name;
                    } else if ($settings['storage_setting'] == 'wasabi') {

                        $path = \Storage::disk('wasabi')->putFileAs(
                            $path,
                            $file,
                            $name
                        );

                        // $path = $path.$name;

                    } else if ($settings['storage_setting'] == 's3') {

                        $path = \Storage::disk('s3')->putFileAs(
                            $path,
                            $file,
                            $name
                        );
                        // $path = $path.$name;
                    }

                    $res = [
                        'flag' => 1,
                        'msg' => 'success',
                        'url' => $path,
                    ];
                    return $res;
                }
            } else {
                $res = [
                    'flag' => 0,
                    'msg' => __('Please set proper configuration for storage.'),
                ];
                return $res;
            }
        } catch (\Exception $e) {
            $res = [
                'flag' => 0,
                'msg' => $e->getMessage(),
            ];
            return $res;
        }
    }

    public static function get_file($path)
    {
        $settings = Utility::settings();

        try {
            if ($settings['storage_setting'] == 'wasabi') {
                config(
                    [
                        'filesystems.disks.wasabi.key' => $settings['wasabi_key'],
                        'filesystems.disks.wasabi.secret' => $settings['wasabi_secret'],
                        'filesystems.disks.wasabi.region' => $settings['wasabi_region'],
                        'filesystems.disks.wasabi.bucket' => $settings['wasabi_bucket'],
                        'filesystems.disks.wasabi.endpoint' => 'https://s3.' . $settings['wasabi_region'] . '.wasabisys.com',
                    ]
                );
            } elseif ($settings['storage_setting'] == 's3') {
                config(
                    [
                        'filesystems.disks.s3.key' => $settings['s3_key'],
                        'filesystems.disks.s3.secret' => $settings['s3_secret'],
                        'filesystems.disks.s3.region' => $settings['s3_region'],
                        'filesystems.disks.s3.bucket' => $settings['s3_bucket'],
                        'filesystems.disks.s3.use_path_style_endpoint' => false,
                    ]
                );
            }

            return \Storage::disk($settings['storage_setting'])->url($path);
        } catch (\Throwable $th) {
            return '';
        }
    }

    public static function colorCodeData($type)
    {
        if ($type == 'event') {
            return 1;
        } elseif ($type == 'zoom_meeting') {
            return 2;
        } elseif ($type == 'task') {
            return 3;
        } elseif ($type == 'appointment') {
            return 11;
        } elseif ($type == 'rotas') {
            return 3;
        } elseif ($type == 'holiday') {
            return 4;
        } elseif ($type == 'call') {
            return 10;
        } elseif ($type == 'meeting') {
            return 5;
        } elseif ($type == 'leave') {
            return 6;
        } elseif ($type == 'work_order') {
            return 7;
        } elseif ($type == 'lead') {
            return 7;
        } elseif ($type == 'deal') {
            return 8;
        } elseif ($type == 'interview_schedule') {
            return 9;
        } else {
            return 11;
        }
    }

    public static $colorCode = [
        1 => 'event-warning',
        2 => 'event-secondary',
        3 => 'event-success',
        4 => 'event-warning',
        5 => 'event-danger',
        6 => 'event-dark',
        7 => 'event-black',
        8 => 'event-info',
        9 => 'event-secondary',
        10 => 'event-success',
        11 => 'event-warning',
    ];

    public static function googleCalendarConfig()
    {
        $setting = Utility::settings();

        // $path = storage_path('googlecalender/' . $setting['google_calender_json_file']);
        $path = storage_path($setting['google_calender_json_file']);
        config([
            'google-calendar.default_auth_profile' => 'service_account',
            'google-calendar.auth_profiles.service_account.credentials_json' => $path,
            'google-calendar.auth_profiles.oauth.credentials_json' => $path,
            'google-calendar.auth_profiles.oauth.token_json' => $path,
            'google-calendar.calendar_id' => isset($setting['google_clender_id']) ? $setting['google_clender_id'] : '',
            'google-calendar.user_to_impersonate' => '',
        ]);
    }

    public static function getCalendarData($type)
    {
        self::googleCalendarConfig();

        $data = Event::get();

        $type = self::colorCodeData($type);
        $arrayJson = [];
        foreach ($data as $val) {
            $end_date = date_create($val->endDateTime);
            date_add($end_date, date_interval_create_from_date_string("1 days"));

            if ($val->colorId == "$type") {

                $arrayJson[] = [
                    "id" => $val->id,
                    "title" => $val->summary,
                    "start" => $val->startDateTime,
                    "end" => date_format($end_date, "Y-m-d H:i:s"),
                    "className" => self::$colorCode[$type],
                    "allDay" => true,
                ];
            }
        }
        return $arrayJson;
    }

    public static function addCalendarData($request, $type)
    {
        self::googleCalendarConfig();

        $event = new Event();
        $event->name = $request->title;
        $event->startDateTime = Carbon::parse($request->start_date);
        $event->endDateTime = Carbon::parse($request->start_date)->addMinutes($request->duration);
        // $event->endDateTime = Carbon::parse($request->start_date)->addMinutes($request->duration) ? Carbon::parse($request->due_date) : '';
        $event->colorId = self::colorCodeData($type);

        $event->save();
    }

    public static function webhookSetting($module, $user_id = null)
    {
        if (!empty($user_id)) {
            $user = User::find($user_id);
        } else {
            $user = \Auth::user();
        }
        $webhook = Webhook_settings::where('module', $module)->where('created_by', '=', $user->id)->first();
        // $webhook = Webhook_settings::where('module', $module)->where('created_by', '=', \Auth::user()->creatorId())->first();
        if (!empty($webhook)) {
            $url = $webhook->url;
            $method = $webhook->method;
            $reference_url = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

            $data['method'] = $method;
            $data['reference_url'] = $reference_url;
            $data['url'] = $url;
            return $data;
        }
        return false;
    }

    public static function WebhookCall($url = null, $parameter = null, $method = 'POST')
    {
        if (!empty($url) && !empty($parameter)) {
            try {
                $curlHandle = curl_init($url);
                curl_setopt($curlHandle, CURLOPT_POSTFIELDS, $parameter);
                curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curlHandle, CURLOPT_CUSTOMREQUEST, $method);
                $curlResponse = curl_exec($curlHandle);
                curl_close($curlHandle);
                if (empty($curlResponse)) {
                    return true;
                } else {
                    return false;
                }
            } catch (\Throwable $th) {
                return false;
            }
        } else {
            return false;
        }
    }

    public static function getCookieSetting()
    {
        if (is_null(self::$cookieSettings)) {

            $data = \DB::table('settings')->whereIn('name', ['cookie_consent', 'cookie_logging', 'cookie_title', 'cookie_description', 'necessary_cookies', 'strictly_cookie_title', 'strickly_cookie_description', 'contact_us_desc', 'contact_us_url'])->get();

            self::$cookieSettings = $data;
        }

        $settings = [
            'cookie_consent' => 'on',
            'necessary_cookies' => 'on',
            'cookie_logging' => 'on',
            'cookie_title' => 'We use cookies!',
            'cookie_description' => 'Hi, this website uses essential cookies to ensure its proper operation and tracking cookies to understand how you interact with it',
            'strictly_cookie_title' => 'Strictly necessary cookies',
            'strickly_cookie_description' => 'These cookies are essential for the proper functioning of my website. Without these cookies, the website would not work properly',
            'contact_us_desc' => 'For any queries in relation to our policy on cookies and your choices, please contact us',
            'contact_us_url' => '#',
        ];

        foreach (self::$cookieSettings as $row) {
            $settings[$row->name] = $row->value;
        }
        return $settings;
    }

    public static function updateStorageLimit($company_id, $image_size)
    {
        $image_size = number_format($image_size / 1048576, 2);
        $user = User::find($company_id);
        $plan = Plan::find($user->plan);
        $total_storage = $user->storage_limit + $image_size;

        if ($plan->storage_limit <= $total_storage && $plan->storage_limit != -1) {
            $error = __('Plan storage limit is over so please upgrade the plan.');
            return $error;
        } else {
            $user->storage_limit = $total_storage;
        }

        $user->save();
        return 1;
    }

    public static function changeStorageLimit($company_id, $file_path)
    {
        $files = \File::glob($file_path);
        $fileSize = 0;
        foreach ($files as $file) {
            $fileSize += \File::size($file);
        }
        $image_size = number_format($fileSize / 1048576, 2);
        $user = User::find($company_id);
        $plan = Plan::find($user->plan);
        $total_storage = $user->storage_limit - $image_size;
        $user->storage_limit = $total_storage;
        $user->save();

        $status = false;
        foreach ($files as $key => $file) {
            if (\File::exists($file)) {
                $status = \File::delete($file);
            }
        }

        return true;
    }

    public static function flagOfCountry()
    {
        $arr = [
            'ar' => '🇦🇪 ar',
            'da' => '🇩🇰 da',
            'de' => '🇩🇪 de',
            'es' => '🇪🇸 es',
            'fr' => '🇫🇷 fr',
            'it' => '🇮🇹 it',
            'ja' => '🇯🇵 ja',
            'nl' => '🇳🇱 nl',
            'pl' => '🇵🇱 pl',
            'ru' => '🇷🇺 ru',
            'pt' => '🇵🇹 pt',
            'en' => '🇮🇳 en',
            'tr' => '🇹🇷 tr',
            'pt-br' => '🇵🇹 pt-br',
        ];
        return $arr;
    }

    public static function chatgpt_setting($company_id)
    {
        $user = User::where('id', $company_id)->first();
        $data = Plan::where('id', $user->plan)->get();
        $chatgpt_setting = [
            "enable_chatgpt" => '',
        ];
        foreach ($data as $row) {
            if (array_key_exists('enable_chatgpt', $chatgpt_setting)) {
                $chatgpt_setting['enable_chatgpt'] = $row->enable_chatgpt;
            }
        }
        return $chatgpt_setting;
    }

    public static function langList()
    {
        $languages = [
            "ar" => "Arabic",
            "zh" => "Chinese",
            "da" => "Danish",
            "de" => "German",
            "en" => "English",
            "es" => "Spanish",
            "fr" => "French",
            "he" => "Hebrew",
            "it" => "Italian",
            "ja" => "Japanese",
            "nl" => "Dutch",
            "pl" => "Polish",
            "pt" => "Portuguese",
            "ru" => "Russian",
            "tr" => "Turkish",
        ];
        return $languages;
    }

    public static function languagecreate()
    {
        $languages = Utility::langList();
        foreach ($languages as $key => $lang) {
            $languageExist = Languages::where('code', $key)->first();
            if (empty($languageExist)) {
                $language = new Languages();
                $language->code = $key;
                $language->fullname = $lang;
                $language->save();
            }
        }
    }

    public static function langSetting()
    {
        if (self::$fetchsettings == null) {

            $data = DB::table('settings');
            $data = $data->where('created_by', '=', 1)->get();
            if (count($data) == 0) {
                $data = DB::table('settings')->where('created_by', '=', 1)->get();
            }

            self::$fetchsettings = $data;
        }

        $settings = [];
        foreach (self::$fetchsettings as $row) {
            $settings[$row->name] = $row->value;
        }
        return $settings;
    }

    public static function getSMTPDetails($user_id)
    {
        $settings = Utility::getsettingsById($user_id);
        if ($settings) {
            config([
                'mail.default' => isset($settings['mail_driver']) ? $settings['mail_driver'] : '',
                'mail.mailers.smtp.host' => isset($settings['mail_host']) ? $settings['mail_host'] : '',
                'mail.mailers.smtp.port' => isset($settings['mail_port']) ? $settings['mail_port'] : '',
                'mail.mailers.smtp.encryption' => isset($settings['mail_encryption']) ? $settings['mail_encryption'] : '',
                'mail.mailers.smtp.username' => isset($settings['mail_username']) ? $settings['mail_username'] : '',
                'mail.mailers.smtp.password' => isset($settings['mail_password']) ? $settings['mail_password'] : '',
                'mail.from.address' => isset($settings['mail_from_address']) ? $settings['mail_from_address'] : '',
                'mail.from.name' => isset($settings['mail_from_name']) ? $settings['mail_from_name'] : '',
            ]);

            return $settings;
        } else {
            return redirect()->back()->with('Email SMTP settings does not configured so please contact to your site admin.');
        }
    }

    public static function getPusherSetting()
    {
        $settings = Utility::getsettingsById(1);

        if ($settings) {
            config([
                'chatify.pusher.key' => isset($settings['pusher_app_key']) ? $settings['pusher_app_key'] : '',
                'chatify.pusher.secret' => isset($settings['pusher_app_secret']) ? $settings['pusher_app_secret'] : '',
                'chatify.pusher.app_id' => isset($settings['pusher_app_id']) ? $settings['pusher_app_id'] : '',
                'chatify.pusher.options.cluster' => isset($settings['pusher_app_cluster']) ? $settings['pusher_app_cluster'] : '',
            ]);

            return $settings;
        }
    }

    public static function setCaptchaConfig()
    {
        $settings = Utility::settings(1);

        config([
            'captcha.secret' => Utility::getValByName('google_recaptcha_secret'),
            'captcha.sitekey' => Utility::getValByName('google_recaptcha_key'),
        ]);
    }

    public static function referralTransaction($plan, $company = '')
    {
        if ($company != '') {
            $objUser = $company;
        } else {
            $objUser = \Auth::user();
        }

        $user = ReferralTransaction::where('company_id', $objUser->id)->first();

        $referralSetting = RefferalSettings::where('created_by', 1)->first();

        if ($objUser->used_referral_code != 0 && $user == null && (isset($referralSetting) && $referralSetting->is_enable == 1)) {
            $transaction = new ReferralTransaction();
            $transaction->company_id = $objUser->id;
            $transaction->plan_id = $plan->id;
            $transaction->plan_price = $plan->price;
            $transaction->commission = $referralSetting->percentage;
            $transaction->referral_code = $objUser->used_referral_code;
            $transaction->save();

            $commissionAmount = ($plan->price * $referralSetting->percentage) / 100;
            $user = User::where('referral_code', $objUser->used_referral_code)->first();

            $user->commission_amount = $user->commission_amount + $commissionAmount;
            $user->save();
        }
    }
}
