@php
    // $logo=asset(Storage::url('logo/'));
    $logo = \App\Models\Utility::get_file('logo/');
    $company_logo = \App\Models\Utility::GetLogo();
    $settings = App\Models\Utility::getsettingsById(1);
    $setting = App\Models\Utility::settings();
    // $color = App\Models\Utility::getValByName('theme_color');
    // $meta = DB::table('settings')->where('created_by', '=', 1)->get();
    // foreach ($meta as $row) {
    //         $setting[$row->name] = $row->value;
    // }
    // $dark_mode = App\Models\Utility::getValByName('dark_mode');
    // $setting = App\Models\Utility::settings();
    $color = !empty($settings['color']) ? $settings['color'] : 'theme-3';

    $SITE_RTL = 'off';

    if (!empty($setting['SITE_RTL'])) {
        $SITE_RTL = $setting['SITE_RTL'];
    }

    $dark_mode = 'off';
    if (!empty($setting['dark_mode'])) {
        $dark_mode = $setting['dark_mode'];
    }

    if ($lang == 'ar' || $lang == 'he') {
        $SITE_RTL = 'on';
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $SITE_RTL == 'on' ? 'rtl' : '' }}">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keyword" content="{{ !empty($setting['meta_keyword']) ? $setting['meta_keyword'] : '' }}">
    <meta name="description" content="{{ !empty($setting['meta_description']) ? $setting['meta_description'] : '' }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ env('APP_URL') }}">
    <meta property="og:title" content="{{ !empty($setting['meta_keyword']) ? $setting['meta_keyword'] : '' }}">
    <meta property="og:description"
        content="{{ !empty($setting['meta_description']) ? $setting['meta_description'] : '' }}">
    <meta property="og:image"
        content="{{ asset('storage/meta/' . (isset($setting['meta_image']) && !empty($setting['meta_image']) ? $setting['meta_image'] : '')) }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ env('APP_URL') }}">
    <meta property="twitter:title" content="{{ !empty($setting['meta_keyword']) ? $setting['meta_keyword'] : '' }}">
    <meta property="twitter:description"
        content="{{ !empty($setting['meta_description']) ? $setting['meta_description'] : 'meta_image.png' }}">
    <meta property="twitter:image"
        content="{{ isset($setting['meta_image']) && !empty($setting['meta_image']) ? $setting['meta_image'] : '' }}">

    <title> @yield('title') &dash;
        {{ Utility::getValByName('header_text') ? Utility::getValByName('header_text') : config('app.name', 'Workgo') }}
    </title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset(Storage::url('logo/favicon.png')) }}" type="image">
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
    <!-- font css -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('custom/css/custom.css') }}">
    <!-- vendor css -->

    {{-- theme customizer style --}}
    <style>
        :root {
            --color-customColor: <?=$color ?>;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/custom-color.css') }}">


    @if ($setting['dark_mode'] == 'on')
        @if (isset($SITE_RTL) && $SITE_RTL == 'on')
            <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}" id="main-style-link">
        @endif
        <link rel="stylesheet" href="{{ asset('assets/css/style-dark.css') }}">
    @else
        @if (isset($SITE_RTL) && $SITE_RTL == 'on')
            <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}" id="main-style-link">
        @else
            <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
        @endif
    @endif

    @if (isset($SITE_RTL) && $SITE_RTL == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/custom-auth-rtl.css') }}" id="main-style-link">
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/custom-auth.css') }}" id="main-style-link">
    @endif
    @if ($setting['dark_mode'] == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/custom-dark.css') }}" id="main-style-link">
    @endif

    <style>
        [dir="rtl"] .dash-sidebar {
            left: auto !important;
        }

        [dir="rtl"] .dash-header {
            left: 0;
            right: 280px;
        }

        [dir="rtl"] .dash-header:not(.transprent-bg) .header-wrapper {
            padding: 0 0 0 30px;
        }

        [dir="rtl"] .dash-header:not(.transprent-bg):not(.dash-mob-header)~.dash-container {
            margin-left: 0px !important;
        }

        [dir="rtl"] .me-auto.dash-mob-drp {
            margin-right: 10px !important;
        }

        [dir="rtl"] .me-auto {
            margin-left: 10px !important;
        }
    </style>
    @stack('head')
</head>

@php

    if (isset($settings['color_flag']) && $settings['color_flag'] == 'true') {
        $color = 'custom-color';
    }

@endphp

<body class="{{ !empty($color) ? $color : 'theme-3' }}">
    <div class="custom-login">
        <div class="login-bg-img">
            @if ($color == 'custom-color')
                <!-- Show theme-3 image -->
                <img src="{{ asset('assets/images/auth_login/theme-3.svg') }}" class="login-bg-1">
                <img src="{{ asset('assets/images/auth_login/user2.svg') }}" class="login-bg-2">
            @else
                <img src="{{ asset('assets/images/auth_login/' . $color . '.svg') }}" class="login-bg-1">
                <img src="{{ asset('assets/images/auth_login/user2.svg') }}" class="login-bg-2">
            @endif
        </div>
        <div class="bg-login bg-primary"></div>
        <div class="custom-login-inner">
            <nav class="navbar navbar-expand-md default">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="{{ $logo . $company_logo . '?timestamp=' . time() }}" class="logo"
                            alt="{{ config('app.name', 'WorkGo') }}" loading="lazy" />
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarlogin">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarlogin">
                        <ul class="navbar-nav align-items-center ms-auto mb-2 mb-lg-0">
                            @include('landingpage::layouts.button')
                            @yield('language-bar')
                        </ul>
                    </div>
                </div>
            </nav>

            <main class="custom-wrapper">
                <div class="custom-row">
                    <div class="card">
                        @yield('content')
                    </div>
                </div>
            </main>
            <div class="auth-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <span>
                                {{ Utility::getValByName('footer_text') ? Utility::getValByName('footer_text') : config('app.name', 'WorkGo') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @stack('custom-scripts')

    <script src="{{ asset('assets/js/vendor-all.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('custom/js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('script')

</body>
@include('layouts.cookie_consent')

</html>
