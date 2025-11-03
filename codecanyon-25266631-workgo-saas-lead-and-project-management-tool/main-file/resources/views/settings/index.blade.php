@extends('layouts.admin')
@php
    // $logo=asset(Storage::url('logo/'));
    $logos = \App\Models\Utility::get_file('logo/');
    $color = isset($settings['color']) ? $settings['color'] : 'theme-4';
    $SITE_RTL = App\Models\Utility::getValByName('SITE_RTL');
    $layout_setting = App\Models\Utility::settings();
    $GetLogo = App\Models\Utility::GetLogo();

    // $layout_setting = \App\Models\Utility::colorset();

    $SITE_RTL = 'off';
    if (!empty($layout_setting['SITE_RTL'])) {
        $SITE_RTL = $layout_setting['SITE_RTL'];
    }

    $dark_mode = 'off';
    $company_logo = $layout_setting['logo_light'];
    if (!empty($layout_setting['dark_mode'])) {
        $dark_mode = $layout_setting['dark_mode'];
        $logo = $layout_setting['logo'];
    }

    $is_sidebar_transperent = 'on';
    if (!empty($layout_setting['is_sidebar_transperent'])) {
        $is_sidebar_transperent = $layout_setting['is_sidebar_transperent'];
    }

    $file_type = config('files_types');
    $setting = App\Models\Utility::settings();

    $color_flag = $setting['color_flag'];

    $local_storage_validation = $setting['local_storage_validation'];
    $local_storage_validations = explode(',', $local_storage_validation);

    $s3_storage_validation = $setting['s3_storage_validation'];
    $s3_storage_validations = explode(',', $s3_storage_validation);

    $wasabi_storage_validation = $setting['wasabi_storage_validation'];
    $wasabi_storage_validations = explode(',', $wasabi_storage_validation);

@endphp



@if ($color == 'theme-1')
    <style>
        .btn-check:checked+.btn-outline-success,
        .btn-check:active+.btn-outline-success,
        .btn-outline-success:active,
        .btn-outline-success.active,
        .btn-outline-success.dropdown-toggle.show {
            color: #ffffff;
            background: linear-gradient(141.55deg, rgba(81, 69, 157, 0) 3.46%, rgba(255, 58, 110, 0.6) 99.86%), #51459d !important;
            border-color: #51459d !important;

        }

        .btn-outline-success:hover {
            color: #ffffff;
            background: linear-gradient(141.55deg, rgba(81, 69, 157, 0) 3.46%, rgba(255, 58, 110, 0.6) 99.86%), #51459d !important;
            border-color: #51459d !important;
        }

        .btn.btn-outline-success {
            color: #51459d;
            border-color: #51459d !important;
        }
    </style>
@endif

@if ($color == 'theme-2')
    <style>
        .btn-check:checked+.btn-outline-success,
        .btn-check:active+.btn-outline-success,
        .btn-outline-success:active,
        .btn-outline-success.active,
        .btn-outline-success.dropdown-toggle.show {
            color: #ffffff;
            background: linear-gradient(141.55deg, rgba(240, 244, 243, 0) 3.46%, #4ebbd3 99.86%)#1f3996 !important;
            border-color: #1F3996 !important;

        }

        .btn-outline-success:hover {
            color: #ffffff;
            background: linear-gradient(141.55deg, rgba(240, 244, 243, 0) 3.46%, #4ebbd3 99.86%)#1f3996 !important;
            border-color: #1F3996 !important;
        }

        .btn.btn-outline-success {
            color: #1F3996;
            border-color: #1F3996 !important;
        }
    </style>
@endif

@if ($color == 'theme-4')
    <style>
        .btn-check:checked+.btn-outline-success,
        .btn-check:active+.btn-outline-success,
        .btn-outline-success:active,
        .btn-outline-success.active,
        .btn-outline-success.dropdown-toggle.show {
            color: #ffffff;
            background-color: #584ed2 !important;
            border-color: #584ed2 !important;

        }

        .btn-outline-success:hover {
            color: #ffffff;
            background-color: #584ed2 !important;
            border-color: #584ed2 !important;
        }

        .btn.btn-outline-success {
            color: #584ed2;
            border-color: #584ed2 !important;
        }
    </style>
@endif

@if ($color == 'theme-3')
    <style>
        .btn-check:checked+.btn-outline-success,
        .btn-check:active+.btn-outline-success,
        .btn-outline-success:active,
        .btn-outline-success.active,
        .btn-outline-success.dropdown-toggle.show {
            color: #ffffff;
            background-color: #6fd943 !important;
            border-color: #6fd943 !important;

        }

        .btn-outline-success:hover {
            color: #ffffff;
            background-color: #6fd943 !important;
            border-color: #6fd943 !important;
        }

        .btn.btn-outline-success {
            color: #6fd943;
            border-color: #6fd943 !important;
        }
    </style>
@endif

@section('page-title')
    {{ __('Settings') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Settings') }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top">
                        <div class="list-group list-group-flush" id="useradd-sidenav">

                            <a href="#brand-settings" id="site-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Brand Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#email-settings" id="email-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Email Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#payment-settings" id="payment-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Payment Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#pusher-settings" id="pusher-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Pusher Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#recaptcha-print-settings" id="recaptcha-print-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('ReCaptcha Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#storage-settings" id="storage-print-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Storage Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#SEO" id="SEO-tab" class="list-group-item list-group-item-action border-0">
                                {{ __('SEO Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a href="#clear-cache" id="cache-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Cache Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a href="#cookie-consent" id="cookie-consent-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Cookie Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a href="#ChatGPT-settings" id="chatgpt-tab"
                                class="list-group-item list-group-item-action border-0"> {{ __('ChatGPT Key Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="" id="brand-settings">
                        {{ Form::open(['url' => 'systems', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Brand Settings') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-4 col-sm-6 col-md-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>{{ __('Logo dark') }}</h5>
                                                    </div>
                                                    <div class="card-body pt-0">
                                                        <div class=" setting-card">
                                                            <div class="logo-content mt-4 setting-logo">
                                                                {{-- <a href="{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" target="_blank">
                                                                    <img src="{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" id="blah" class="logo logo-sm"></a> --}}

                                                                <a href="{{ $logos . 'logo-dark.png' }}" target="_blank">
                                                                    <img id="logo" alt="your image"
                                                                        src="{{ $logos . 'logo-dark.png' . '?' . time() }}"
                                                                        width="150px" class="logo logo-sm">
                                                                </a>
                                                            </div>

                                                            <div class="choose-files mt-5">
                                                                <label for="logo">
                                                                    <div class="bg-primary logo_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file" name="logo"
                                                                        id="logo" accept=".jpeg,.jpg,.png"
                                                                        onchange="document.getElementById('logo').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('logo')
                                                                <div class="row">
                                                                    <span class="invalid-logo" role="alert">
                                                                        <strong
                                                                            class="text-danger">{{ $message }}</strong>
                                                                    </span>
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-sm-6 col-md-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>{{ __('Logo Light') }}</h5>
                                                    </div>
                                                    <div class="card-body pt-0">
                                                        <div class=" setting-card">
                                                            <div class="logo-content mt-4 setting-logo">
                                                                {{-- <a href="{{$logo.'/'.(isset($company_logo_light) && !empty($company_logo_light)?$company_logo_light:'logo-light.png')}}" target="_blank">
                                                                <img src="{{$logo.'/'.(isset($company_logo_light) && !empty($company_logo_light)?$company_logo_light:'logo-light.png')}}" id="blah1" class="logo logo-sm img_setting" style="filter: drop-shadow(2px 3px 7px #011c4b);"></a> --}}
                                                                <a href="{{ $logos . 'logo-light.png' }}"
                                                                    target="_blank">
                                                                    <img id="blah1" alt="your image"
                                                                        src="{{ $logos . 'logo-light.png' . '?' . time() }}"
                                                                        width="150px" class="logo logo-sm img_setting"
                                                                        style="filter: drop-shadow(2px 3px 7px #011c4b);">
                                                                </a>

                                                            </div>
                                                            <div class="choose-files mt-5">
                                                                <label for="logo_light">
                                                                    <div class=" bg-primary dark_logo_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file" name="logo_light"
                                                                        id="logo_light"
                                                                        onchange="document.getElementById('blah1').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('logo_light')
                                                                <div class="row">
                                                                    <span class="invalid-logo_light" role="alert">
                                                                        <strong
                                                                            class="text-danger">{{ $message }}</strong>
                                                                    </span>
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-lg-4 col-sm-6 col-md-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5>{{ __('Favicon') }}</h5>
                                                    </div>
                                                    <div class="card-body pt-0">
                                                        <div class=" setting-card">
                                                            <div class="logo-content mt-4 setting-logo">
                                                                {{-- <a href="{{ asset(Storage::url('logo/favicon.png')) }}" target="_blank">
                                                                <img src="{{ asset(Storage::url('logo/favicon.png')) }}" width="50px" id="blah2"
                                                                    class="logo logo-sm img_setting"></a> --}}

                                                                <a href="{{ $logos . 'favicon.png' }}" target="_blank">
                                                                    <img id="blah2" alt="your image"
                                                                        src="{{ $logos . 'favicon.png' . '?' . time() }}"
                                                                        width="80px" class="big-logo img_setting">
                                                                </a>


                                                            </div>
                                                            <div class="choose-files mt-5">
                                                                <label for="favicon_update">
                                                                    <div class=" bg-primary favicon_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file" name="favicon"
                                                                        id="favicon" accept=".jpeg,.jpg,.png"
                                                                        onchange="document.getElementById('blah2').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('favicon')
                                                                <div class="row">
                                                                    <span class="invalid-favicon" role="alert">
                                                                        <strong
                                                                            class="text-danger">{{ $message }}</strong>
                                                                    </span>
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group col-md-4">
                                                {{ Form::label('header_text', __('Title Text'), ['class' => 'form-label']) }}
                                                {{ Form::text('header_text', App\Models\Utility::getValByName('header_text'), ['class' => 'form-control', 'placeholder' => __('Enter Header Title Text')]) }}
                                                @error('header_text')
                                                    <span class="invalid-header_text" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('footer_text', __('Footer Text'), ['class' => 'form-label']) }}
                                                {{ Form::text('footer_text', App\Models\Utility::getValByName('footer_text'), ['class' => 'form-control', 'placeholder' => __('Enter Footer Text')]) }}
                                                @error('footer_text')
                                                    <span class="invalid-footer_text text-danger text-xs" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4">
                                                {{ Form::label('default_language', __('Default Language'), ['class' => 'form-label']) }}
                                                <select name="default_language" id="default_language"
                                                    class="form-select">
                                                    {{-- @foreach (App\Models\Utility::languages() as $language)
                                                        <option @if (App\Models\Utility::getValByName('default_language') == $language) selected @endif
                                                            value="{{ $language }}">{{ Str::upper($language) }}
                                                        </option>
                                                    @endforeach --}}

                                                    @foreach (App\Models\Utility::languages() as $code => $lang)
                                                        <option @if (App\Models\Utility::getValByName('default_language') == $code) selected @endif
                                                            value="{{ $code }}">{{ Str::upper($lang) }}</option>
                                                    @endforeach

                                                </select>
                                                @error('default_language')
                                                    <span class="invalid-default_language text-danger text-xs" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                            <div class="row">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        @php
                                                            $enable_landing = App\Models\Utility::getValByName('enable_landing');
                                                        @endphp
                                                        {{ Form::label('display_landing', __('Enable Landing Page'), ['class' => 'form-label']) }}

                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" class=""
                                                                name="display_landing" id="display_landing"
                                                                {{ !empty($enable_landing) && $enable_landing == 'yes' ? 'checked="checked"' : '' }}>
                                                            <label class="custom-control-label mb-1"
                                                                for="display_landing"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        {{ Form::label('SITE_RTL', __('Enable RTL   '), ['class' => 'form-label']) }}
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" class="" name="SITE_RTL"
                                                                id="SITE_RTL"
                                                                {{ $SITE_RTL == 'on' ? 'checked="checked"' : '' }}>
                                                            <label class="custom-control-label mb-1"
                                                                for="SITE_RTL"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        {{ Form::label('signup_button', __('Enable Sign-Up Page'), ['class' => 'form-label']) }}
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" class=""
                                                                name="signup_button" id="signup_button"
                                                                {{ $settings['signup_button'] == 'on' ? 'checked="checked"' : '' }}>
                                                            <label class="custom-control-label mb-1"
                                                                for="signup_button"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        {{ Form::label('verification_button', __('Email Verification'), ['class' => 'form-label']) }}
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" class=""
                                                                name="verificationbtn" id="verificationbtn"
                                                                {{ $settings['email_verification'] == 'on' ? 'checked="checked"' : '' }}>
                                                            <label class="custom-control-label mb-1"
                                                                for="verificationbtn"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="pct-body">
                                                        <div class="row">
                                                            <div class="col-12 p-3">
                                                                <h4 class="small-title">{{ __('Theme Customizer') }}</h4>
                                                            </div>
                                                            <div class="col-lg-4 col-xl-4 col-md-4">
                                                                <h6 class="mt-2">
                                                                    <i data-feather="credit-card"
                                                                        class="me-2"></i>{{ __('Primary color settings') }}
                                                                </h6>
                                                                <hr class="my-2" />
                                                                <div class="color-wrp">
                                                                    <div class="theme-color themes-color">
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-1' ? 'active_color' : '' }}"
                                                                            data-value="theme-1"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-1"{{ $color == 'theme-1' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-2' ? 'active_color' : '' }}"
                                                                            data-value="theme-2"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-2"{{ $color == 'theme-2' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-3' ? 'active_color' : '' }}"
                                                                            data-value="theme-3"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-3"{{ $color == 'theme-3' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-4' ? 'active_color' : '' }}"
                                                                            data-value="theme-4"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-4"{{ $color == 'theme-4' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-5' ? 'active_color' : '' }}"
                                                                            data-value="theme-5"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-5"{{ $color == 'theme-5' ? 'checked' : '' }}>
                                                                        <br>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-6' ? 'active_color' : '' }}"
                                                                            data-value="theme-6"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-6"{{ $color == 'theme-6' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-7' ? 'active_color' : '' }}"
                                                                            data-value="theme-7"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-7"{{ $color == 'theme-7' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-8' ? 'active_color' : '' }}"
                                                                            data-value="theme-8"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-8"{{ $color == 'theme-8' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-9' ? 'active_color' : '' }}"
                                                                            data-value="theme-9"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-9"{{ $color == 'theme-9' ? 'checked' : '' }}>
                                                                        <a href="#!"
                                                                            class="themes-color-change {{ $color == 'theme-10' ? 'active_color' : '' }}"
                                                                            data-value="theme-10"></a>
                                                                        <input type="radio" class="theme_color d-none"
                                                                            name="color"
                                                                            value="theme-10"{{ $color == 'theme-10' ? 'checked' : '' }}>
                                                                    </div>
                                                                    <div class="color-picker-wrp">
                                                                        <input type="color"
                                                                            value="{{ $color ? $color : '' }}"
                                                                            class="colorPicker {{ isset($flag) && $flag == 'true' ? 'active_color' : '' }}"
                                                                            name="custom_color" id="color-picker">
                                                                        <input type='hidden' name="color_flag"
                                                                            value={{ isset($color_flag) && $color_flag == 'true' ? 'true' : 'false' }}>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-xl-4 col-md-4">
                                                                <h6 class="mt-2">
                                                                    <i data-feather="layout"
                                                                        class="me-2"></i>{{ __('Sidebar settings') }}
                                                                </h6>
                                                                <hr class="my-2" />
                                                                <div class="form-check form-switch">
                                                                    <input type="checkbox" class="form-check-input"
                                                                        id="is_sidebar_transperent"
                                                                        name="is_sidebar_transperent"
                                                                        @if ($is_sidebar_transperent == 'on') checked @endif />
                                                                    <label class="form-check-label f-w-600 pl-1"
                                                                        for="is_sidebar_transperent">{{ __('Transparent layout') }}</label>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-4 col-xl-4 col-md-4">
                                                                <h6 class="mt-2">
                                                                    <i data-feather="sun"
                                                                        class="me-2"></i>{{ __('Layout settings') }}
                                                                </h6>
                                                                <hr class="my-2" />
                                                                <div class="form-check form-switch mt-2">
                                                                    <input type="checkbox" class="form-check-input"
                                                                        id="dark_mode" name="dark_mode"
                                                                        @if ($dark_mode == 'on') checked @endif />
                                                                    <label class="form-check-label f-w-600 pl-1"
                                                                        for="cust-darklayout">{{ __('Dark Layout') }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-end">
                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                    </div>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>

                        {{-- email setting --}}
                        <div class="" id="email-settings">
                            {{ Form::open(['route' => 'company.email.settings', 'method' => 'post']) }}
                            <div class="row">
                                <div class="col-lg-12 col-sm-12 col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>{{ __('Email Settings') }}</h5>
                                            {{-- <small>{{ __('This SMTP will be used for system-level email sending. Additionally, if a company user does not set their SMTP, then this SMTP will be used for sending emails.') }}</small> --}}
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_driver', __('Mail Driver'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_driver', !empty($setting['mail_driver']) ? $setting['mail_driver'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Driver')]) }}
                                                    @error('mail_driver')
                                                        <span class="text-xs text-danger invalid-mail_driver"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_host', __('Mail Host'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_host', !empty($setting['mail_host']) ? $setting['mail_host'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Mail Host')]) }}
                                                    @error('mail_host')
                                                        <span class="text-xs text-danger invalid-mail_driver"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_port', __('Mail Port'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_port', !empty($setting['mail_port']) ? $setting['mail_port'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Port')]) }}
                                                    @error('mail_port')
                                                        <span class="text-xs text-danger invalid-mail_port"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_username', __('Mail Username'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_username', !empty($setting['mail_username']) ? $setting['mail_username'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Username')]) }}
                                                    @error('mail_username')
                                                        <span class="text-xs text-danger invalid-mail_username"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_password', __('Mail Password'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_password', !empty($setting['mail_password']) ? $setting['mail_password'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Password')]) }}
                                                    @error('mail_password')
                                                        <span class="text-xs text-danger invalid-mail_password"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_encryption', __('Mail Encryption'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_encryption', !empty($setting['mail_encryption']) ? $setting['mail_encryption'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Encryption')]) }}
                                                    @error('mail_encryption')
                                                        <span class="text-xs text-danger invalid-mail_encryption"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_from_address', __('Mail From Address'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_from_address', !empty($setting['mail_from_address']) ? $setting['mail_from_address'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Address')]) }}
                                                    @error('mail_from_address')
                                                        <span class="text-xs text-danger invalid-mail_from_address"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                    {{ Form::label('mail_from_name', __('Mail From Name'), ['class' => 'form-label']) }}
                                                    {{ Form::text('mail_from_name', !empty($setting['mail_from_name']) ? $setting['mail_from_name'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Name')]) }}
                                                    @error('mail_from_name')
                                                        <span class="text-xs text-danger invalid-mail_from_name"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="row">
                                                <div class="col-md-6 text-center-res">
                                                    <a href="#" data-url="{{ route('test.email') }}"
                                                        data-title="{{ __('Send Test Mail') }}"
                                                        class="btn btn-primary btn-submit text-white send_email">
                                                        {{ __('Send Test Mail') }}
                                                    </a>
                                                </div>
                                                <div class="text-end text-center-res col-md-6">
                                                    {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>

                        {{-- payment settings --}}
                        <div class="card" id="payment-settings">
                            <div class="card-header">
                                <h5>{{ 'Payment Settings' }}</h5>
                                <small
                                    class="text-secondary font-weight-bold">{{ __('These details will be used to collect subscription plan payments.Each subscription plan will have a payment button based on the below configuration.') }}</small>
                            </div>
                            <form id="setting-form" method="post" action="{{ route('payment.settings') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-md-6 form-group">
                                                    <label class="form-label">{{ __('Currency') }} *</label>
                                                    <input type="text" name="currency" class="form-control"
                                                        id="currency" placeholder="Enter Currency"
                                                        value="{{ !isset($payment['currency']) || is_null($payment['currency']) ? '' : $payment['currency'] }}"
                                                        required>
                                                    <small class="text-xs">
                                                        {{ __('Note: Add currency code as per three-letter ISO code') }}.
                                                        <a href="https://stripe.com/docs/currencies"
                                                            target="_blank">{{ __('You can find out how to do that here.') }}</a>
                                                    </small>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <label for="currency_symbol"
                                                        class="form-label">{{ __('Currency Symbol') }} *</label>
                                                    <input type="text" name="currency_symbol" class="form-control"
                                                        id="currency_symbol" placeholder="Enter Currency Symbol"
                                                        value="{{ !isset($payment['currency_symbol']) || is_null($payment['currency_symbol']) ? '' : $payment['currency_symbol'] }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="faq justify-content-center">
                                                <div class="row">
                                                    <div class="accordion accordion-flush setting-accordion"
                                                        id="accordionExample">
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading14">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapse14"
                                                                    aria-expanded="false" aria-controls="collapse14">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Manually') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_manually_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_manually_enabled"
                                                                                id="is_manually_enabled"
                                                                                {{ isset($payment['is_manually_enabled']) && $payment['is_manually_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-1"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse14" class="accordion-collapse collapse"
                                                                aria-labelledby="heading14"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        {{ __('Requesting Manual payment for the planned amount for the subscriptions plan.') }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading15">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapse15"
                                                                    aria-expanded="false" aria-controls="collapse15">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Bank Transfer') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_bank_transfer_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_bank_transfer_enabled"
                                                                                id="is_bank_transfer_enabled"
                                                                                {{ isset($payment['is_bank_transfer_enabled']) && $payment['is_bank_transfer_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-1"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse15" class="accordion-collapse collapse"
                                                                aria-labelledby="heading15"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <textarea name="bank_details" id="bank_details" cols="30" rows="6" class="form-control">
                                                                                {{ !isset($payment['bank_details']) || is_null($payment['bank_details']) ? '' : $payment['bank_details'] }}
                                                                            </textarea>
                                                                            <small class="text-xs">
                                                                                {{ __('Example: bank name </br> Account Number : 0000 0000 </br>') }}</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingOne">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseOne" aria-expanded="false"
                                                                    aria-controls="collapseOne">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('Stripe') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_stripe_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_stripe_enabled"
                                                                                id="is_stripe_enabled"
                                                                                {{ isset($payment['is_stripe_enabled']) && $payment['is_stripe_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-1"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseOne" class="accordion-collapse collapse"
                                                                aria-labelledby="headingOne"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="stripe_key"
                                                                                    class="form-label">{{ __('Stripe Key') }}</label>
                                                                                <input class="form-control"
                                                                                    placeholder="{{ __('Stripe Key') }}"
                                                                                    name="stripe_key" type="text"
                                                                                    value="{{ !isset($payment['stripe_key']) || is_null($payment['stripe_key']) ? '' : $payment['stripe_key'] }}"
                                                                                    id="stripe_key">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="stripe_secret"
                                                                                    class="form-label">{{ __('Stripe Secret') }}</label>
                                                                                <input class="form-control"
                                                                                    placeholder="{{ __('Stripe Secret') }}"
                                                                                    name="stripe_secret" type="text"
                                                                                    value="{{ !isset($payment['stripe_secret']) || is_null($payment['stripe_secret']) ? '' : $payment['stripe_secret'] }}"
                                                                                    id="stripe_secret">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingTwo">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseTwo" aria-expanded="false"
                                                                    aria-controls="collapseTwo">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Paypal') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_paypal_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-2"
                                                                                name="is_paypal_enabled"
                                                                                id="is_paypal_enabled"
                                                                                {{ isset($payment['is_paypal_enabled']) && $payment['is_paypal_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseTwo" class="accordion-collapse collapse"
                                                                aria-labelledby="headingTwo"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="d-flex">
                                                                            <div class="mr-2"
                                                                                style="margin-right: 15px;">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="paypal_mode"
                                                                                                value="sandbox"
                                                                                                class="form-check-input"
                                                                                                {{ !isset($store_settings['paypal_mode']) || $store_settings['paypal_mode'] == '' || $store_settings['paypal_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Sandbox') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mr-2">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="paypal_mode"
                                                                                                value="live"
                                                                                                class="form-check-input"
                                                                                                {{ isset($store_settings['paypal_mode']) && $store_settings['paypal_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Live') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"
                                                                                    for="paypal_client_id">{{ __('Client ID') }}</label>
                                                                                <input type="text"
                                                                                    name="paypal_client_id"
                                                                                    id="paypal_client_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paypal_client_id']) || is_null($payment['paypal_client_id']) ? '' : $payment['paypal_client_id'] }}"
                                                                                    placeholder="{{ __('Client ID') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label class="form-label"
                                                                                    for="paypal_secret_key">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paypal_secret_key"
                                                                                    id="paypal_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paypal_secret_key']) || is_null($payment['paypal_secret_key']) ? '' : $payment['paypal_secret_key'] }}"
                                                                                    placeholder="{{ __('Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingThree">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseThree" aria-expanded="false"
                                                                    aria-controls="collapseTwo">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Paystack') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_paystack_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-2"
                                                                                name="is_paystack_enabled"
                                                                                id="is_paystack_enabled"
                                                                                {{ isset($payment['is_paystack_enabled']) && $payment['is_paystack_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseThree" class="accordion-collapse collapse"
                                                                aria-labelledby="headingTwo"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paypal_client_id"
                                                                                    class="form-label">{{ __('Public Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paystack_public_key"
                                                                                    id="paystack_public_key"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['paystack_public_key']) ? $payment['paystack_public_key'] : '' }}"
                                                                                    placeholder="{{ __('Public Key') }}" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paystack_secret_key"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paystack_secret_key"
                                                                                    id="paystack_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['paystack_secret_key']) ? $payment['paystack_secret_key'] : '' }}"
                                                                                    placeholder="{{ __('Secret Key') }}" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingFour">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseFour" aria-expanded="false"
                                                                    aria-controls="collapseTwo">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Flutterwave') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_flutterwave_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-2"
                                                                                name="is_flutterwave_enabled"
                                                                                id="is_flutterwave_enabled"
                                                                                {{ isset($payment['is_flutterwave_enabled']) && $payment['is_flutterwave_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseFour" class="accordion-collapse collapse"
                                                                aria-labelledby="headingFour"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paypal_client_id"
                                                                                    class="form-label">{{ __('Public Key') }}</label>
                                                                                <input type="text"
                                                                                    name="flutterwave_public_key"
                                                                                    id="flutterwave_public_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['flutterwave_public_key']) || is_null($payment['flutterwave_public_key']) ? '' : $payment['flutterwave_public_key'] }}"
                                                                                    placeholder="Public Key">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paystack_secret_key"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="flutterwave_secret_key"
                                                                                    id="flutterwave_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['flutterwave_secret_key']) || is_null($payment['flutterwave_secret_key']) ? '' : $payment['flutterwave_secret_key'] }}"
                                                                                    placeholder="Secret Key">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingFive">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseFive" aria-expanded="false"
                                                                    aria-controls="collapseFive">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Razorpay') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2"> {{ __('Enable') }} </span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_razorpay_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-2"
                                                                                name="is_razorpay_enabled"
                                                                                id="is_razorpay_enabled"
                                                                                {{ isset($payment['is_razorpay_enabled']) && $payment['is_razorpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseFive" class="accordion-collapse collapse"
                                                                aria-labelledby="headingFive"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paypal_client_id"
                                                                                    class="form-label">{{ __('Public Key') }}</label>
                                                                                <input type="text"
                                                                                    name="razorpay_public_key"
                                                                                    id="razorpay_public_key"
                                                                                    class="form-control"
                                                                                    placeholder="Public Key"
                                                                                    value="{{ !isset($payment['razorpay_public_key']) || is_null($payment['razorpay_public_key']) ? '' : $payment['razorpay_public_key'] }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paystack_secret_key"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="razorpay_secret_key"
                                                                                    id="razorpay_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['razorpay_secret_key']) || is_null($payment['razorpay_secret_key']) ? '' : $payment['razorpay_secret_key'] }}"
                                                                                    placeholder="Secret Key">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingSix">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseSix" aria-expanded="false"
                                                                    aria-controls="collapseSix">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('Paytm') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_paytm_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytm_enabled"
                                                                                id="is_paytm_enabled"
                                                                                {{ isset($payment['is_paytm_enabled']) && $payment['is_paytm_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseSix" class="accordion-collapse collapse"
                                                                aria-labelledby="headingSix"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12 pb-4">
                                                                            <label class="paypal-label form-label"
                                                                                for="paypal_mode">{{ __('Paytm Environment') }}</label>
                                                                            <br>
                                                                            <div class="d-flex">
                                                                                <div class="mr-2"
                                                                                    style="margin-right: 15px;">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="paytm_mode"
                                                                                                    value="local"
                                                                                                    class="form-check-input"
                                                                                                    {{ !isset($payment['paytm_mode']) || $payment['paytm_mode'] == '' || $payment['paytm_mode'] == 'local' ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Local') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mr-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="paytm_mode"
                                                                                                    value="production"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($payment['paytm_mode']) && $payment['paytm_mode'] == 'production' ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Production') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="paytm_public_key"
                                                                                    class="form-label">{{ __('Merchant ID') }}</label>
                                                                                <input type="text"
                                                                                    name="paytm_merchant_id"
                                                                                    id="paytm_merchant_id"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['paytm_merchant_id']) ? $payment['paytm_merchant_id'] : '' }}"
                                                                                    placeholder="{{ __('Merchant ID') }}" />
                                                                                @if ($errors->has('paytm_merchant_id'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('paytm_merchant_id') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="paytm_secret_key"
                                                                                    class="form-label">{{ __('Merchant Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paytm_merchant_key"
                                                                                    id="paytm_merchant_key"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['paytm_merchant_key']) ? $payment['paytm_merchant_key'] : '' }}"
                                                                                    placeholder="{{ __('Merchant Key') }}" />
                                                                                @if ($errors->has('paytm_merchant_key'))
                                                                                    <span
                                                                                        class="invalid-feedback d-block">{{ $errors->first('paytm_merchant_key') }}</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="paytm_industry_type"
                                                                                    class="form-label">{{ __('Industry Type') }}</label>
                                                                                <input type="text"
                                                                                    name="paytm_industry_type"
                                                                                    id="paytm_industry_type"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['paytm_industry_type']) ? $payment['paytm_industry_type'] : '' }}"
                                                                                    placeholder="{{ __('Industry Type') }}" />
                                                                                @if ($errors->has('paytm_industry_type'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('paytm_industry_type') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingseven">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseseven" aria-expanded="false"
                                                                    aria-controls="collapseseven">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Mercado Pago') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_mercado_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_mercado_enabled"
                                                                                id="is_mercado_enabled"
                                                                                {{ isset($payment['is_mercado_enabled']) && $payment['is_mercado_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseseven" class="accordion-collapse collapse"
                                                                aria-labelledby="headingseven"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12 pb-4">
                                                                            <label class="coingate-label form-label"
                                                                                for="mercado_mode">{{ __('Mercado Mode') }}</label>
                                                                            <br>
                                                                            <div class="d-flex">
                                                                                <div class="mr-2"
                                                                                    style="margin-right: 15px;">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="mercado_mode"
                                                                                                    value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ (isset($payment['mercado_mode']) && $payment['mercado_mode'] == '') || (isset($payment['mercado_mode']) && $payment['mercado_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mr-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="mercado_mode"
                                                                                                    value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($payment['mercado_mode']) && $payment['mercado_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="mercado_access_token"
                                                                                    class="form-label">{{ __('Access Token') }}</label>
                                                                                <input type="text"
                                                                                    name="mercado_access_token"
                                                                                    id="mercado_access_token"
                                                                                    class="form-control"
                                                                                    value="{{ isset($payment['mercado_access_token']) ? $payment['mercado_access_token'] : '' }}"
                                                                                    placeholder="{{ __('Access Token') }}" />
                                                                                @if ($errors->has('mercado_secret_key'))
                                                                                    <span
                                                                                        class="invalid-feedback d-block">{{ $errors->first('mercado_access_token') }}</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingeight">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseeight" aria-expanded="false"
                                                                    aria-controls="collapseeight">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Mollie') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_mollie_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_mollie_enabled"
                                                                                id="is_mollie_enabled"
                                                                                {{ isset($payment['is_mollie_enabled']) && $payment['is_mollie_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseeight" class="accordion-collapse collapse"
                                                                aria-labelledby="headingeight"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="mollie_api_key"
                                                                                    class="form-label">{{ __('Mollie Api Key') }}</label>
                                                                                <input type="text"
                                                                                    name="mollie_api_key"
                                                                                    id="mollie_api_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['mollie_api_key']) || is_null($payment['mollie_api_key']) ? '' : $payment['mollie_api_key'] }}"
                                                                                    placeholder="Mollie Api Key">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="mollie_profile_id"
                                                                                    class="form-label">{{ __('Mollie Profile Id') }}</label>
                                                                                <input type="text"
                                                                                    name="mollie_profile_id"
                                                                                    id="mollie_profile_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['mollie_profile_id']) || is_null($payment['mollie_profile_id']) ? '' : $payment['mollie_profile_id'] }}"
                                                                                    placeholder="Mollie Profile Id">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="mollie_partner_id"
                                                                                    class="form-label">{{ __('Mollie Partner Id') }}</label>
                                                                                <input type="text"
                                                                                    name="mollie_partner_id"
                                                                                    id="mollie_partner_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['mollie_partner_id']) || is_null($payment['mollie_partner_id']) ? '' : $payment['mollie_partner_id'] }}"
                                                                                    placeholder="Mollie Partner Id">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingnine">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapsenine" aria-expanded="false"
                                                                    aria-controls="collapsenine">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Skrill') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_skrill_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_skrill_enabled"
                                                                                id="is_skrill_enabled"
                                                                                {{ isset($payment['is_skrill_enabled']) && $payment['is_skrill_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapsenine" class="accordion-collapse collapse"
                                                                aria-labelledby="headingnine"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="mollie_api_key"
                                                                                    class="form-label">{{ __('Skrill Email') }}</label>
                                                                                <input type="email" name="skrill_email"
                                                                                    id="skrill_email" class="form-control"
                                                                                    value="{{ isset($payment['skrill_email']) ? $payment['skrill_email'] : '' }}"
                                                                                    placeholder="{{ __('Skrill Email') }}" />
                                                                                @if ($errors->has('skrill_email'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('skrill_email') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="headingten">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseten" aria-expanded="false"
                                                                    aria-controls="collapseten">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('CoinGate') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_coingate_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_coingate_enabled"
                                                                                id="is_coingate_enabled"
                                                                                {{ isset($payment['is_coingate_enabled']) && $payment['is_coingate_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapseten" class="accordion-collapse collapse"
                                                                aria-labelledby="headingten"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12 pb-4">
                                                                            <label class="form-label"
                                                                                for="coingate_mode">{{ __('CoinGate Mode') }}</label>
                                                                            <br>
                                                                            <div class="d-flex">
                                                                                <div class="mr-2"
                                                                                    style="margin-right: 15px;">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="coingate_mode"
                                                                                                    value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ !isset($payment['coingate_mode']) || $payment['coingate_mode'] == '' || $payment['coingate_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="mr-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark">
                                                                                                <input type="radio"
                                                                                                    name="coingate_mode"
                                                                                                    value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($payment['coingate_mode']) && $payment['coingate_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                                {{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="coingate_auth_token"
                                                                                    class="form-label">{{ __('CoinGate Auth Token') }}</label>
                                                                                <input type="text"
                                                                                    name="coingate_auth_token"
                                                                                    id="coingate_auth_token"
                                                                                    class="form-control"
                                                                                    placeholder="CoinGate Auth Token"
                                                                                    value="{{ !isset($payment['coingate_auth_token']) || is_null($payment['coingate_auth_token']) ? '' : $payment['coingate_auth_token'] }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading11">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse11" aria-expanded="false"
                                                                    aria-controls="collapse11">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('PaymentWall') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_paymentwall_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paymentwall_enabled"
                                                                                id="is_paymentwall_enabled"
                                                                                {{ isset($payment['is_paymentwall_enabled']) && $payment['is_paymentwall_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse11" class="accordion-collapse collapse"
                                                                aria-labelledby="heading11"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paymentwall_public_key"
                                                                                    class="form-label">{{ __('Public Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paymentwall_public_key"
                                                                                    id="paymentwall_public_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paymentwall_public_key']) || is_null($payment['paymentwall_public_key']) ? '' : $payment['paymentwall_public_key'] }}"
                                                                                    placeholder="{{ __('Public Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paymentwall_private_key"
                                                                                    class="form-label">{{ __('Private Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paymentwall_private_key"
                                                                                    id="paymentwall_private_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paymentwall_private_key']) || is_null($payment['paymentwall_private_key']) ? '' : $payment['paymentwall_private_key'] }}"
                                                                                    placeholder="{{ __('Private Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading12">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse12" aria-expanded="false"
                                                                    aria-controls="collapse12">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Toyyibpay') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_toyyibpay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_toyyibpay_enabled"
                                                                                id="is_toyyibpay_enabled"
                                                                                {{ isset($payment['is_toyyibpay_enabled']) && $payment['is_toyyibpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div id="collapse12" class="accordion-collapse collapse"
                                                                aria-labelledby="heading12"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="secret_key"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="toyyibpay_secret_key"
                                                                                    id="toyyibpay_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['toyyibpay_secret_key']) || is_null($payment['toyyibpay_secret_key']) ? '' : $payment['toyyibpay_secret_key'] }}"
                                                                                    placeholder="{{ __('Secret key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="category_code"
                                                                                    class="form-label">{{ __('Category Code') }}</label>
                                                                                <input type="text"
                                                                                    name="toyyibpay_category_code"
                                                                                    id="toyyibpay_category_code"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['toyyibpay_category_code']) || is_null($payment['toyyibpay_category_code']) ? '' : $payment['toyyibpay_category_code'] }}"
                                                                                    placeholder="{{ __('Category Code') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading13">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse13" aria-expanded="false"
                                                                    aria-controls="collapse13">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Payfast') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_payfast_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_payfast_enabled"
                                                                                id="is_payfast_enabled"
                                                                                {{ isset($payment['is_payfast_enabled']) && $payment['is_payfast_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse13"
                                                                aria-labelledby="heading13"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">

                                                                        <label class="form-label"
                                                                            for="payfast_mode">{{ __('Payfast Mode') }}</label>
                                                                        <br>
                                                                        <div class="d-flex">
                                                                            <div class="mr-2"
                                                                                style="margin-right: 15px;">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="payfast_mode"
                                                                                                value="sandbox"
                                                                                                class="form-check-input"
                                                                                                {{ !isset($payment['payfast_mode']) || $payment['payfast_mode'] == '' || $payment['payfast_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Sandbox') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mr-2">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="payfast_mode"
                                                                                                value="live"
                                                                                                class="form-check-input"
                                                                                                {{ isset($payment['payfast_mode']) && $payment['payfast_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Live') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('Merchant id') }}</label>
                                                                                <input type="text"
                                                                                    name="payfast_merchant_id"
                                                                                    id="payfast_merchant_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['payfast_merchant_id']) || is_null($payment['payfast_merchant_id']) ? '' : $payment['payfast_merchant_id'] }}"
                                                                                    placeholder="{{ __('Payfast Merchant Id') }}">

                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="merchant_key"
                                                                                    class="form-label">{{ 'Merchant key' }}</label>
                                                                                <input type="text"
                                                                                    name="payfast_merchant_key"
                                                                                    id="payfast_merchant_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['payfast_merchant_key']) || is_null($payment['payfast_merchant_key']) ? '' : $payment['payfast_merchant_key'] }}"
                                                                                    placeholder="{{ __('Payfast Merchant Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="payfast_signature"
                                                                                    class="form-label">{{ __('Payfast Signature') }}</label>
                                                                                <input type="text"
                                                                                    name="payfast_signature"
                                                                                    id="payfast_signature"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['payfast_signature']) || is_null($payment['payfast_signature']) ? '' : $payment['payfast_signature'] }}"
                                                                                    placeholder="{{ __('Paystack Signature') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading16">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse16" aria-expanded="false"
                                                                    aria-controls="collapse16">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('SSPay') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_sspay_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_sspay_enabled"
                                                                                id="is_sspay_enabled"
                                                                                {{ isset($payment['is_sspay_enabled']) && $payment['is_sspay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse16"
                                                                aria-labelledby="heading16"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('SSpay Category Code') }}</label>
                                                                                <input type="text"
                                                                                    name="sspay_category_code"
                                                                                    id="sspay_category_code"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['sspay_category_code']) || is_null($payment['sspay_category_code']) ? '' : $payment['sspay_category_code'] }}"
                                                                                    placeholder="{{ __('SSPay Category Code') }}">

                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_key"
                                                                                    class="form-label">{{ __('SSpay Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="sspay_secret_key"
                                                                                    id="sspay_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['sspay_secret_key']) || is_null($payment['sspay_secret_key']) ? '' : $payment['sspay_secret_key'] }}"
                                                                                    placeholder="{{ __('SSPay Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading17">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse17" aria-expanded="false"
                                                                    aria-controls="collapse13">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('IyziPay') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_iyzipay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_iyzipay_enabled"
                                                                                id="is_iyzipay_enabled"
                                                                                {{ isset($payment['is_iyzipay_enabled']) && $payment['is_iyzipay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse17"
                                                                aria-labelledby="heading17"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <label class="form-label"
                                                                            for="payfast_mode">{{ __('IyziPay Mode') }}</label>
                                                                        <br>
                                                                        <div class="d-flex">
                                                                            <div class="mr-2"
                                                                                style="margin-right: 15px;">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="iyzipay_mode"
                                                                                                value="sandbox"
                                                                                                class="form-check-input"
                                                                                                {{ !isset($payment['iyzipay_mode']) || $payment['iyzipay_mode'] == '' || $payment['iyzipay_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Sandbox') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mr-2">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="iyzipay_mode"
                                                                                                value="live"
                                                                                                class="form-check-input"
                                                                                                {{ isset($payment['iyzipay_mode']) && $payment['iyzipay_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Live') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('Iyzipay Public Key') }}</label>
                                                                                <input type="text"
                                                                                    name="iyzipay_public_key"
                                                                                    id="iyzipay_public_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['iyzipay_public_key']) || is_null($payment['iyzipay_public_key']) ? '' : $payment['iyzipay_public_key'] }}"
                                                                                    placeholder="{{ __('IyziPay Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_key"
                                                                                    class="form-label">{{ __('Iyzipay Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="iyzipay_secret_key"
                                                                                    id="iyzipay_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['iyzipay_secret_key']) || is_null($payment['iyzipay_secret_key']) ? '' : $payment['iyzipay_secret_key'] }}"
                                                                                    placeholder="{{ __('Iyzipay Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading18">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse18" aria-expanded="false"
                                                                    aria-controls="collapse18">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('PayTab') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_paytab_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytab_enabled"
                                                                                id="is_paytab_enabled"
                                                                                {{ isset($payment['is_paytab_enabled']) && $payment['is_paytab_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse18"
                                                                aria-labelledby="heading18"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('Paytab Profile Id') }}</label>
                                                                                <input type="text"
                                                                                    name="paytab_profile_id"
                                                                                    id="paytab_profile_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paytab_profile_id']) || is_null($payment['paytab_profile_id']) ? '' : $payment['paytab_profile_id'] }}"
                                                                                    placeholder="{{ __('Paytab Profile Id') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="paytab_region"
                                                                                    class="form-label">{{ __('Paytab Region') }}</label>
                                                                                <input type="text"
                                                                                    name="paytab_region"
                                                                                    id="paytab_region"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paytab_region']) || is_null($payment['paytab_region']) ? '' : $payment['paytab_region'] }}"
                                                                                    placeholder="{{ __('Paytab Region') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="server_key"
                                                                                    class="form-label">{{ __('Server Key') }}</label>
                                                                                <input type="text" name="server_key"
                                                                                    id="server_key" class="form-control"
                                                                                    value="{{ !isset($payment['server_key']) || is_null($payment['server_key']) ? '' : $payment['server_key'] }}"
                                                                                    placeholder="{{ __('Server Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading19">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse19" aria-expanded="false"
                                                                    aria-controls="collapse19">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Benefit') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_benefit_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_benefit_enabled"
                                                                                id="is_benefit_enabled"
                                                                                {{ isset($payment['is_benefit_enabled']) && $payment['is_benefit_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse19"
                                                                aria-labelledby="heading19"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('Secret API Key') }}</label>
                                                                                <input type="text"
                                                                                    name="secret_api_key"
                                                                                    id="secret_api_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['secret_api_key']) || is_null($payment['secret_api_key']) ? '' : $payment['secret_api_key'] }}"
                                                                                    placeholder="{{ __('Secret API Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paytab_region"
                                                                                    class="form-label">{{ __('Publishable API Key') }}</label>
                                                                                <input type="text"
                                                                                    name="publishable_api_key"
                                                                                    id="publishable_api_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['publishable_api_key']) || is_null($payment['publishable_api_key']) ? '' : $payment['publishable_api_key'] }}"
                                                                                    placeholder="{{ __('Publishable API Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading20">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse20" aria-expanded="false"
                                                                    aria-controls="collapse20">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('CashFree') }} </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_cashfree_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_cashfree_enabled"
                                                                                id="is_cashfree_enabled"
                                                                                {{ isset($payment['is_cashfree_enabled']) && $payment['is_cashfree_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse20"
                                                                aria-labelledby="heading20"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_id"
                                                                                    class="form-label">{{ __('CashFree API Key') }}</label>
                                                                                <input type="text"
                                                                                    name="cashfree_api_key"
                                                                                    id="cashfree_api_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['cashfree_api_key']) || is_null($payment['cashfree_api_key']) ? '' : $payment['cashfree_api_key'] }}"
                                                                                    placeholder="{{ __('CashFree API Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="paytab_region"
                                                                                    class="form-label">{{ __('CashFree Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="cashfree_secret_key"
                                                                                    id="cashfree_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['cashfree_secret_key']) || is_null($payment['cashfree_secret_key']) ? '' : $payment['cashfree_secret_key'] }}"
                                                                                    placeholder="{{ __('CashFree Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading21">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse21" aria-expanded="false"
                                                                    aria-controls="collapse21">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('AamarPay') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_aamarpay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_aamarpay_enabled"
                                                                                id="is_aamarpay_enabled"
                                                                                {{ isset($payment['is_aamarpay_enabled']) && $payment['is_aamarpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse21"
                                                                aria-labelledby="heading21"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="store_id"
                                                                                    class="form-label">{{ __('Aamarpay Store Id') }}</label>
                                                                                <input type="text"
                                                                                    name="aamarpay_store_id"
                                                                                    id="aamarpay_store_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['aamarpay_store_id']) || is_null($payment['aamarpay_store_id']) ? '' : $payment['aamarpay_store_id'] }}"
                                                                                    placeholder="{{ __('AamarPay Store Id') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="signature_key"
                                                                                    class="form-label">{{ __('AamarPay Signature Key') }}</label>
                                                                                <input type="text"
                                                                                    name="aamarpay_signature_key"
                                                                                    id="aamarpay_signature_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['aamarpay_signature_key']) || is_null($payment['aamarpay_signature_key']) ? '' : $payment['aamarpay_signature_key'] }}"
                                                                                    placeholder="{{ __('Aamarpay Signature Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="description"
                                                                                    class="form-label">{{ __('AamarPay Description') }}</label>
                                                                                <input type="text"
                                                                                    name="aamarpay_description"
                                                                                    id="aamarpay_description"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['aamarpay_description']) || is_null($payment['aamarpay_description']) ? '' : $payment['aamarpay_description'] }}"
                                                                                    placeholder="{{ __('Aamarpay Description') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading22">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse22" aria-expanded="false"
                                                                    aria-controls="collapse22">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('PayTR') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_paytr_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paytr_enabled"
                                                                                id="is_paytr_enabled"
                                                                                {{ isset($payment['is_paytr_enabled']) && $payment['is_paytr_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse22"
                                                                aria-labelledby="heading22"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="store_id"
                                                                                    class="form-label">{{ __('PayTR Merchant Id') }}</label>
                                                                                <input type="text"
                                                                                    name="paytr_merchant_id"
                                                                                    id="paytr_merchant_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paytr_merchant_id']) || is_null($payment['paytr_merchant_id']) ? '' : $payment['paytr_merchant_id'] }}"
                                                                                    placeholder="{{ __('PayTR Merchant Id') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="signature_key"
                                                                                    class="form-label">{{ __('PayTR Merchant Key') }}</label>
                                                                                <input type="text"
                                                                                    name="paytr_merchant_key"
                                                                                    id="paytr_merchant_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paytr_merchant_key']) || is_null($payment['paytr_merchant_key']) ? '' : $payment['paytr_merchant_key'] }}"
                                                                                    placeholder="{{ __('PayTR Merchant Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="description"
                                                                                    class="form-label">{{ __('PayTR Merchant Salt') }}</label>
                                                                                <input type="text"
                                                                                    name="paytr_merchant_salt"
                                                                                    id="paytr_merchant_salt"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['paytr_merchant_salt']) || is_null($payment['paytr_merchant_salt']) ? '' : $payment['paytr_merchant_salt'] }}"
                                                                                    placeholder="{{ __('PayTR Merchant Salt') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading23">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse23" aria-expanded="false"
                                                                    aria-controls="collapse23">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('Midtrans') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_midtrans_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_midtrans_enabled"
                                                                                id="is_midtrans_enabled"
                                                                                {{ isset($payment['is_midtrans_enabled']) && $payment['is_midtrans_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>

                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse23"
                                                                aria-labelledby="heading23"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="d-flex">
                                                                            <div class="mr-2"
                                                                                style="margin-right: 15px;">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-label text-dark">
                                                                                            <input type="radio"
                                                                                                name="midtrans_mode"
                                                                                                value="sandbox"
                                                                                                class="form-check-input"
                                                                                                {{ !isset($store_settings['midtrans_mode']) || $store_settings['midtrans_mode'] == '' || $store_settings['midtrans_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Sandbox') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mr-2">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label
                                                                                            class="form-check-labe text-dark">
                                                                                            <input type="radio"
                                                                                                name="midtrans_mode"
                                                                                                value="live"
                                                                                                class="form-check-input"
                                                                                                {{ isset($payment['midtrans_mode']) && $payment['midtrans_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                            {{ __('Live') }}
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="store_id"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="midtrans_secret_key"
                                                                                    id="midtrans_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['midtrans_secret_key']) || is_null($payment['midtrans_secret_key']) ? '' : $payment['midtrans_secret_key'] }}"
                                                                                    placeholder="{{ __('Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading24">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse24" aria-expanded="false"
                                                                    aria-controls="collapse24">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('Xendit') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_xendit_enabled" value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_xendit_enabled"
                                                                                id="is_xendit_enabled"
                                                                                {{ isset($payment['is_xendit_enabled']) && $payment['is_xendit_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordion-collapse collapse" id="collapse24"
                                                                aria-labelledby="heading24"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="store_id"
                                                                                    class="form-label">{{ __('API Key') }}</label>
                                                                                <input type="text"
                                                                                    name="xendit_api_key"
                                                                                    id="xendit_api_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['xendit_api_key']) || is_null($payment['xendit_api_key']) ? '' : $payment['xendit_api_key'] }}"
                                                                                    placeholder="{{ __('Xendit API Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="store_id"
                                                                                    class="form-label">{{ __('Token') }}</label>
                                                                                <input type="text"
                                                                                    name="xendit_token"
                                                                                    id="xendit_token"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['xendit_token']) || is_null($payment['xendit_token']) ? '' : $payment['xendit_token'] }}"
                                                                                    placeholder="{{ __('Xendit Token') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="accordion-item card">
                                                            <h2 class="accordion-header" id="heading25">
                                                                <button class="accordion-button collapsed"
                                                                    type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse25" aria-expanded="false"
                                                                    aria-controls="collapse25">
                                                                    <span
                                                                        class="d-flex align-items-center">{{ __('YooKassa') }}</span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div
                                                                            class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_yookassa_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_yookassa_enabled"
                                                                                id="is_yookassa_enabled"
                                                                                {{ isset($payment['is_yookassa_enabled']) && $payment['is_yookassa_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label for="customswitch1-2"
                                                                                class="form-check-label"></label>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>

                                                            <div class="accordian-collapse collapse" id="collapse25"
                                                                aria-labelledby="heading25"
                                                                data-bs-parent="#accoridonExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="shop_id"
                                                                                    class="form-label">{{ __('YooKassa Shop Id') }}</label>
                                                                                <input type="text"
                                                                                    name="yookassa_shop_id"
                                                                                    id="yookassa_shop_id"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['yookassa_shop_id']) || is_null($payment['yookassa_shop_id']) ? '' : $payment['yookassa_shop_id'] }}"
                                                                                    placeholder="{{ __('YooKassa Shop Id') }}">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="yookassa_secret_key"
                                                                                    class="form-label">{{ __('YooKassa Secret Key') }}</label>
                                                                                <input type="text"
                                                                                    name="yookassa_secret_key"
                                                                                    id="yookassa_secret_key"
                                                                                    class="form-control"
                                                                                    value="{{ !isset($payment['yookassa_secret_key']) || is_null($payment['yookassa_shop_id']) ? '' : $payment['yookassa_secret_key'] }}"
                                                                                    placeholder="{{ __('YooKassa Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- paiementpro --}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading26">
                                                                <button class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse26"
                                                                    aria-expanded="true"
                                                                    aria-controls="collapse26">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Paiement Pro') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <label class="form-check-label m-1"
                                                                            for="is_paiementpro_enabled">{{ __('Enable') }}</label>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden"
                                                                                name="is_paiementpro_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_paiementpro_enabled"
                                                                                id="is_paiementpro_enabled"
                                                                                {{ isset($payment['is_paiementpro_enabled']) && $payment['is_paiementpro_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse26"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="heading26"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row pt-2">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                {{ Form::label('paiementpro_merchant_id', __('Merchant Id'), ['class' => 'form-label']) }}
                                                                                {{ Form::text('paiementpro_merchant_id', isset($payment['paiementpro_merchant_id']) ? $payment['paiementpro_merchant_id'] : '', ['class' => 'form-control', 'placeholder' => __('Merchant Id')]) }}<br>
                                                                                @if ($errors->has('paiementpro_merchant_id'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('paiementpro_merchant_id') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Nepalste --}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading27">
                                                                <button class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse27"
                                                                    aria-expanded="true" aria-controls="collapse27">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Nepalste') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <label class="form-check-label m-1"
                                                                            for="is_nepalste_enabled">{{ __('Enable') }}</label>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_nepalste_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_nepalste_enabled"
                                                                                id="is_nepalste_enabled"
                                                                                {{ isset($payment['is_nepalste_enabled']) && $payment['is_nepalste_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse27" class="accordion-collapse collapse"
                                                                aria-labelledby="heading27"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="d-flex">
                                                                        <div class="mr-2" style="margin-right: 15px;">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="nepalste_mode"
                                                                                            value="sandbox"
                                                                                            class="form-check-input"
                                                                                            {{ (isset($payment['nepalste_mode']) && $payment['nepalste_mode'] == '') || (isset($payment['nepalste_mode']) && $payment['nepalste_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Sandbox') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mr-2">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="nepalste_mode"
                                                                                            value="live"
                                                                                            class="form-check-input"
                                                                                            {{ isset($payment['nepalste_mode']) && $payment['nepalste_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Live') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row pt-2">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                {{ Form::label('nepalste_public_key', __('Public Key'), ['class' => 'form-label']) }}
                                                                                {{ Form::text('nepalste_public_key', isset($payment['nepalste_public_key']) ? $payment['nepalste_public_key'] : '', ['class' => 'form-control', 'placeholder' => __('Public Key')]) }}<br>
                                                                                @if ($errors->has('nepalste_public_key'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('nepalste_public_key') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                {{ Form::label('nepalste_secret_key', __('Secret Key'), ['class' => 'form-label']) }}
                                                                                {{ Form::text('nepalste_secret_key', isset($payment['nepalste_secret_key']) ? $payment['nepalste_secret_key'] : '', ['class' => 'form-control', 'placeholder' => __('Secret Key')]) }}<br>
                                                                                @if ($errors->has('nepalste_secret_key'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('nepalste_secret_key') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                         {{-- cinetpay--}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading28">
                                                                <button class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse28"
                                                                    aria-expanded="true" aria-controls="collapse28">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('CinetPay') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <label class="form-check-label m-1"
                                                                            for="is_cinetpay_enabled">{{ __('Enable') }}</label>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_cinetpay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_cinetpay_enabled"
                                                                                id="is_cinetpay_enabled"
                                                                                {{ isset($payment['is_cinetpay_enabled']) && $payment['is_cinetpay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse28" class="accordion-collapse collapse"
                                                                aria-labelledby="heading28"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row pt-2">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                {{ Form::label('cinetpay_api_key', __('CinetPay API Key'), ['class' => 'form-label']) }}
                                                                                {{ Form::text('cinetpay_api_key', isset($payment['cinetpay_api_key']) ? $payment['cinetpay_api_key'] : '', ['class' => 'form-control', 'placeholder' => __('CinetPay API Key')]) }}<br>
                                                                                @if ($errors->has('cinetpay_api_key'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('cinetpay_api_key') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                {{ Form::label('cinetpay_site_id', __('CinetPay Site ID'), ['class' => 'form-label']) }}
                                                                                {{ Form::text('cinetpay_site_id', isset($payment['cinetpay_site_id']) ? $payment['cinetpay_site_id'] : '', ['class' => 'form-control', 'placeholder' => __('CinetPay Site ID')]) }}<br>
                                                                                @if ($errors->has('cinetpay_site_id'))
                                                                                    <span class="invalid-feedback d-block">
                                                                                        {{ $errors->first('cinetpay_site_id') }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        {{--  fedapay  --}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading29">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse29"
                                                                    aria-expanded="false"
                                                                    aria-controls="collapse29">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Fedapay') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}:</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_fedapay_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-1 is_fedapay_enabled"
                                                                                name="is_fedapay_enabled"
                                                                                {{ isset($payment['is_fedapay_enabled']) && $payment['is_fedapay_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse29"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="heading29"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="d-flex">
                                                                        <div class="mr-2" style="margin-right: 15px;">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="fedapay_mode"
                                                                                            value="sandbox"
                                                                                            class="form-check-input"
                                                                                            {{ (isset($payment['fedapay_mode']) && $payment['fedapay_mode'] == '') || (isset($payment['fedapay_mode']) && $payment['fedapay_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Sandbox') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mr-2">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="fedapay_mode"
                                                                                            value="live"
                                                                                            class="form-check-input"
                                                                                            {{ isset($payment['fedapay_mode']) && $payment['fedapay_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Live') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row gy-4">
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="fedapay_public_key">{{ __('Public Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="fedapay_public_key"
                                                                                        id="fedapay_public_key"
                                                                                        class="form-control"
                                                                                        value="{{ !isset($payment['fedapay_public_key']) || is_null($payment['fedapay_public_key']) ? '' : $payment['fedapay_public_key'] }}"
                                                                                        placeholder="{{ __('Public Key') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="fedapay_secret_key">{{ __('Secret Key') }}</label>
                                                                                    <input type="text"
                                                                                        name="fedapay_secret_key"
                                                                                        id="fedapay_secret_key"
                                                                                        class="form-control"
                                                                                        value="{{ isset($payment['fedapay_secret_key']) ? $payment['fedapay_secret_key'] : '' }}"
                                                                                        placeholder="{{ __('Secret Key') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- payhere --}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading30">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse30"
                                                                    aria-expanded="false"
                                                                    aria-controls="collapse30">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('PayHere') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}:</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_payhere_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-1 is_payhere_enabled"
                                                                                name="is_payhere_enabled"
                                                                                {{ isset($payment['is_payhere_enabled']) && $payment['is_payhere_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse30"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="heading30"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="d-flex">
                                                                        <div class="mr-2" style="margin-right: 15px;">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="payhere_mode"
                                                                                            value="sandbox"
                                                                                            class="form-check-input"
                                                                                            {{ (isset($payment['payhere_mode']) && $payment['payhere_mode'] == '') || (isset($payment['payhere_mode']) && $payment['payhere_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Sandbox') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mr-2">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="payhere_mode"
                                                                                            value="live"
                                                                                            class="form-check-input"
                                                                                            {{ isset($payment['payhere_mode']) && $payment['payhere_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Live') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row gy-4">
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="payhere_merchant_id">{{ __('Merchant ID') }}</label>
                                                                                    <input type="text"
                                                                                        name="payhere_merchant_id"
                                                                                        id="payhere_merchant_id"
                                                                                        class="form-control"
                                                                                        value="{{ !isset($payment['payhere_merchant_id']) || is_null($payment['payhere_merchant_id']) ? '' : $payment['payhere_merchant_id'] }}"
                                                                                        placeholder="{{ __('Merchant ID') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="payhere_merchant_secret">{{ __('Merchant Secret') }}</label>
                                                                                    <input type="text"
                                                                                        name="payhere_merchant_secret"
                                                                                        id="payhere_merchant_secret"
                                                                                        class="form-control"
                                                                                        value="{{ isset($payment['payhere_merchant_secret']) ? $payment['payhere_merchant_secret'] : '' }}"
                                                                                        placeholder="{{ __('Merchant Secret') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="payhere_app_id">{{ __('App ID') }}</label>
                                                                                    <input type="text"
                                                                                        name="payhere_app_id"
                                                                                        id="payhere_app_id"
                                                                                        class="form-control"
                                                                                        value="{{ isset($payment['payhere_app_id']) ? $payment['payhere_app_id'] : '' }}"
                                                                                        placeholder="{{ __('App ID') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="input-edits">
                                                                                <div class="form-group">
                                                                                    <label class="form-label"
                                                                                        for="payhere_app_secret">{{ __('App Secret') }}</label>
                                                                                    <input type="text"
                                                                                        name="payhere_app_secret"
                                                                                        id="payhere_app_secret"
                                                                                        class="form-control"
                                                                                        value="{{ isset($payment['payhere_app_secret']) ? $payment['payhere_app_secret'] : '' }}"
                                                                                        placeholder="{{ __('App Secret') }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- khalti --}}
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header" id="heading31">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse31"
                                                                    aria-expanded="false"
                                                                    aria-controls="collapse31">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Khalti') }}
                                                                    </span>
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}:</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_khalti_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                id="customswitchv1-1 is_khalti_enabled"
                                                                                name="is_khalti_enabled"
                                                                                {{ isset($payment['is_khalti_enabled']) && $payment['is_khalti_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        </div>
                                                                    </div>
                                                                </button>
                                                            </h2>
                                                            <div id="collapse31"
                                                                class="accordion-collapse collapse"
                                                                aria-labelledby="heading31"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="d-flex">
                                                                        <div class="mr-2" style="margin-right: 15px;">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="khalti_mode"
                                                                                            value="sandbox"
                                                                                            class="form-check-input"
                                                                                            {{ (isset($payment['khalti_mode']) && $payment['khalti_mode'] == '') || (isset($payment['khalti_mode']) && $payment['khalti_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Sandbox') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mr-2">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label class="form-check-labe text-dark">
                                                                                        <input type="radio"
                                                                                            name="khalti_mode"
                                                                                            value="live"
                                                                                            class="form-check-input"
                                                                                            {{ isset($payment['khalti_mode']) && $payment['khalti_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                        {{ __('Live') }}
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row gy-4">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="khalti_secret_key" class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input class="form-control" placeholder="Enter Secret Key" name="khalti_secret_key" type="text" value="{{ $payment['khalti_secret_key'] ?? '' }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="khalti_public_key" class="form-label">{{ __('Public Key') }}</label>
                                                                                <input class="form-control" placeholder="Enter Public Key" name="khalti_public_key" type="text" value="{{ $payment['khalti_public_key'] ?? '' }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Ozow --}}
                                                        <div class="accordion-item card shadow-none">
                                                            <h2 class="accordion-header" id="heading-2-32">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapse32"
                                                                    aria-expanded="true" aria-controls="collapse32">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Ozow') }}
                                                                    </span>

                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_ozow_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_ozow_enabled" id="is_ozow_enabled"
                                                                                {{ isset($payment['is_ozow_enabled']) && $payment['is_ozow_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>

                                                                </button>
                                                            </h2>

                                                            <div id="collapse32"
                                                                class="accordion-collapse collapse"aria-labelledby="heading-2-32"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <label for="company_ozow_mode" class="form-label">{{ __('Ozow Mode') }}</label>
                                                                            <div class="d-flex">
                                                                                <div class="me-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label class="form-check-labe text-dark {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'sandbox' ? 'active' : '' }}">
                                                                                                <input type="radio"
                                                                                                    name="company_ozow_mode" value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ (isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == '') || (isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>{{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="me-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'live' ? 'active' : '' }}">
                                                                                                <input type="radio"
                                                                                                    name="company_ozow_mode" value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($payment['company_ozow_mode']) && $payment['company_ozow_mode'] == 'live' ? 'checked="checked"' : '' }}>{{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="company_ozow_site_key"
                                                                                    class="form-label">{{ __('Ozow Site Key') }}</label>
                                                                                <input type="text" name="company_ozow_site_key"
                                                                                    id="company_ozow_site_key" class="form-control"
                                                                                    value="{{ !isset($payment['company_ozow_site_key']) || is_null($payment['company_ozow_site_key']) ? '' : $payment['company_ozow_site_key'] }}"
                                                                                    placeholder="{{ __('Ozow Site Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="company_ozow_private_key"
                                                                                    class="form-label">{{ __('Ozow Private Key') }}</label>
                                                                                <input type="text" name="company_ozow_private_key"
                                                                                    id="company_ozow_private_key" class="form-control"
                                                                                    value="{{ !isset($payment['company_ozow_private_key']) || is_null($payment['company_ozow_private_key']) ? '' : $payment['company_ozow_private_key'] }}"
                                                                                    placeholder="{{ __('Ozow Private Key') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="company_ozow_api_key"
                                                                                    class="form-label">{{ __('Ozow Api Key') }}</label>
                                                                                <input type="text" name="company_ozow_api_key"
                                                                                    id="company_ozow_api_key" class="form-control"
                                                                                    value="{{ !isset($payment['company_ozow_api_key']) || is_null($payment['company_ozow_api_key']) ? '' : $payment['company_ozow_api_key'] }}"
                                                                                    placeholder="{{ __('Ozow Api Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Authorizenet --}}
                                                        <div class="accordion-item card shadow-none">
                                                            <h2 class="accordion-header" id="heading-2-33">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapse33"
                                                                    aria-expanded="true" aria-controls="collapse33">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Authorizenet') }}
                                                                    </span>

                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_authorizenet_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_authorizenet_enabled" id="is_authorizenet_enabled"
                                                                                {{ isset($payment['is_authorizenet_enabled']) && $payment['is_authorizenet_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>

                                                                </button>
                                                            </h2>

                                                            <div id="collapse33"
                                                                class="accordion-collapse collapse"aria-labelledby="heading-2-33"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <label for="authorizenet_mode" class="form-label">{{ __('AuthorizeNet Mode') }}</label>
                                                                            <div class="d-flex">
                                                                                <div class="me-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label class="form-check-labe text-dark {{ isset($payment['authorizenet_mode']) && $payment['authorizenet_mode'] == 'sandbox' ? 'active' : '' }}">
                                                                                                <input type="radio"
                                                                                                    name="authorizenet_mode" value="sandbox"
                                                                                                    class="form-check-input"
                                                                                                    {{ (isset($payment['authorizenet_mode']) && $payment['authorizenet_mode'] == '') || (isset($payment['authorizenet_mode']) && $payment['authorizenet_mode'] == 'sandbox') ? 'checked="checked"' : '' }}>{{ __('Sandbox') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="me-2">
                                                                                    <div class="border card p-3">
                                                                                        <div class="form-check">
                                                                                            <label
                                                                                                class="form-check-labe text-dark {{ isset($payment['authorizenet_mode']) && $payment['authorizenet_mode'] == 'live' ? 'active' : '' }}">
                                                                                                <input type="radio"
                                                                                                    name="authorizenet_mode" value="live"
                                                                                                    class="form-check-input"
                                                                                                    {{ isset($payment['authorizenet_mode']) && $payment['authorizenet_mode'] == 'live' ? 'checked="checked"' : '' }}>{{ __('Live') }}
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="merchant_login_id"
                                                                                    class="form-label">{{ __('Merchant Login Id') }}</label>
                                                                                <input type="text" name="merchant_login_id"
                                                                                    id="merchant_login_id" class="form-control"
                                                                                    value="{{ !isset($payment['merchant_login_id']) || is_null($payment['merchant_login_id']) ? '' : $payment['merchant_login_id'] }}"
                                                                                    placeholder="{{ __('Merchant Id') }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="payhere_secret"
                                                                                    class="form-label">{{ __('Merchant Transaction Key') }}</label>
                                                                                <input type="text" name="merchant_transaction_key"
                                                                                    id="merchant_transaction_key" class="form-control"
                                                                                    value="{{ !isset($payment['merchant_transaction_key']) || is_null($payment['merchant_transaction_key']) ? '' : $payment['merchant_transaction_key'] }}"
                                                                                    placeholder="{{ __('Merchant Transaction Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Tap --}}
                                                        <div class="accordion-item card shadow-none">
                                                            <h2 class="accordion-header" id="heading-2-34">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse" data-bs-target="#collapse34"
                                                                    aria-expanded="true" aria-controls="collapse34">
                                                                    <span class="d-flex align-items-center">
                                                                        {{ __('Tap') }}
                                                                    </span>

                                                                    <div class="d-flex align-items-center">
                                                                        <span class="me-2">{{ __('Enable') }}</span>
                                                                        <div class="form-check form-switch custom-switch-v1">
                                                                            <input type="hidden" name="is_tap_enabled"
                                                                                value="off">
                                                                            <input type="checkbox"
                                                                                class="form-check-input input-primary"
                                                                                name="is_tap_enabled" id="is_tap_enabled"
                                                                                {{ isset($payment['is_tap_enabled']) && $payment['is_tap_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="customswitchv1-2"></label>
                                                                        </div>
                                                                    </div>

                                                                </button>
                                                            </h2>

                                                            <div id="collapse34"
                                                                class="accordion-collapse collapse"aria-labelledby="heading-2-34"
                                                                data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-check form-group">
                                                                                <label for="company_tap_secret_key"
                                                                                    class="form-label">{{ __('Secret Key') }}</label>
                                                                                <input type="text" name="company_tap_secret_key"
                                                                                    id="company_tap_secret_key" class="form-control"
                                                                                    value="{{ !isset($payment['company_tap_secret_key']) || is_null($payment['company_tap_secret_key']) ? '' : $payment['company_tap_secret_key'] }}"
                                                                                    placeholder="{{ __('Secret Key') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }} </button>
                                </div>
                            </form>
                        </div>

                        {{-- pusher settings --}}
                        <div class="" id="pusher-settings">
                            {{ Form::open(['route' => 'pusher.settings', 'method' => 'post']) }}
                            <div class="row">
                                <div class="col-lg-12 col-sm-12 col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-lg-8 col-md-8 col-sm-8">
                                                    <h5>{{ __('Pusher Settings') }}</h5>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 text-end text-rtl-start">
                                                    <div class="col switch-width">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" data-toggle="switchbutton"
                                                                data-onstyle="primary" class=""
                                                                name="enable_chat" id="enable_chat"
                                                                {{ !empty($setting['enable_chat']) && $setting['enable_chat'] == 'on' ? 'checked="checked"' : '' }}>
                                                            <label class="custom-control-label form-label px-2"
                                                                for="enable_chat "></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                    <label for="pusher_app_id"
                                                        class="form-label">{{ __('Pusher App Id') }}</label>
                                                    <input class="form-control" placeholder="Enter Pusher App Id"
                                                        name="pusher_app_id" type="text"
                                                        value="{{ !empty($setting['pusher_app_id']) ? $setting['pusher_app_id'] : '' }}"
                                                        id="pusher_app_id">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                    <label for="pusher_app_key"
                                                        class="form-label">{{ __('Pusher App Key') }}</label>
                                                    <input class="form-control " placeholder="Enter Pusher App Key"
                                                        name="pusher_app_key" type="text"
                                                        value="{{ !empty($setting['pusher_app_key']) ? $setting['pusher_app_key'] : '' }}"
                                                        id="pusher_app_key">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                    <label for="pusher_app_secret"
                                                        class="form-label">{{ __('Pusher App Secret') }}</label>
                                                    <input class="form-control " placeholder="Enter Pusher App Secret"
                                                        name="pusher_app_secret" type="text"
                                                        value="{{ !empty($setting['pusher_app_secret']) ? $setting['pusher_app_secret'] : '' }}"
                                                        id="pusher_app_secret">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                    <label for="pusher_app_cluster"
                                                        class="form-label">{{ __('Pusher App Cluster') }}</label>
                                                    <input class="form-control " placeholder="Enter Pusher App Cluster"
                                                        name="pusher_app_cluster" type="text"
                                                        value="{{ !empty($setting['pusher_app_cluster']) ? $setting['pusher_app_cluster'] : '' }}"
                                                        id="pusher_app_cluster">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-end">

                                            {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}

                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>

                        {{-- ReCaptcha --}}
                        <div id="recaptcha-print-settings" class="card" style="margin-bottom: 50px">
                            <div class="col-md-12">
                                <form method="POST" action="{{ route('recaptcha.settings.store') }}"
                                    accept-charset="UTF-8">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-8 mb-3 mb-sm-0">
                                                <h5 class="">{{ __('ReCaptcha Settings') }}</h5>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 text-end text-rtl-start">
                                                <div class="col switch-width">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" data-toggle="switchbutton"
                                                            data-onstyle="primary" class="" value="yes"
                                                            name="recaptcha_module" id="recaptcha_module"
                                                            {{ !empty($setting['recaptcha_module']) && $setting['recaptcha_module'] == 'yes' ? 'checked="checked"' : '' }}>
                                                        <label class="custom-control-label form-control-label px-2"
                                                            for="recaptcha_module "></label><br>
                                                        <a href="https://phppot.com/php/how-to-get-google-recaptcha-site-and-secret-key/"
                                                            target="_blank" class="text-blue">

                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- recaptcha --}}
                                    <div class="card-body">
                                        @csrf
                                        {{-- dropdown --}}
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                <label for="google_recaptcha_version"
                                                    class="form-label">{{ __('Google Recaptcha Version') }}</label>
                                                    <select name="google_recaptcha_version"  id="google_recaptcha_version" class="form-control">
                                                        @foreach($options as $key => $value)
                                                            <option value="{{ $key }}"
                                                                {{ $key == $setting['google_recaptcha_version'] ? 'selected' : '' }}>
                                                                {{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                            </div>
                                        </div>

                                        {{-- credentials --}}
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                <label for="google_recaptcha_key"
                                                    class="form-label">{{ __('Google Recaptcha Key') }}</label>
                                                <input class="form-control"
                                                    placeholder="{{ __('Enter Google Recaptcha Key') }}"
                                                    name="google_recaptcha_key" type="text"
                                                    value="{{ $setting['google_recaptcha_key'] }}"
                                                    id="google_recaptcha_key">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                                <label for="google_recaptcha_secret"
                                                    class="form-label">{{ __('Google Recaptcha Secret') }}</label>
                                                <input class="form-control "
                                                    placeholder="{{ __('Enter Google Recaptcha Secret') }}"
                                                    name="google_recaptcha_secret" type="text"
                                                    value="{{ $setting['google_recaptcha_secret'] }}"
                                                    id="google_recaptcha_secret">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-end">

                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}

                                    </div>
                                </form>
                            </div>
                        </div>

                        <!--storage Setting-->
                        <div id="storage-settings" class="card mb-3">
                            {{ Form::open(['route' => 'storage.setting.store', 'enctype' => 'multipart/form-data']) }}
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10">
                                        <h5 class="">{{ __('Storage Settings') }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="local-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 'local' ? 'checked' : '' }}
                                            value="local" checked>
                                        <label class="btn btn-outline-primary"
                                            for="local-outlined">{{ __('Local') }}</label>
                                    </div>
                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="s3-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 's3' ? 'checked' : '' }} value="s3">
                                        <label class="btn btn-outline-primary" for="s3-outlined">
                                            {{ __('AWS S3') }}</label>
                                    </div>

                                    <div class="pe-2">
                                        <input type="radio" class="btn-check" name="storage_setting"
                                            id="wasabi-outlined" autocomplete="off"
                                            {{ $settings['storage_setting'] == 'wasabi' ? 'checked' : '' }}
                                            value="wasabi">
                                        <label class="btn btn-outline-primary"
                                            for="wasabi-outlined">{{ __('Wasabi') }}</label>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <div
                                        class="local-setting row {{ $setting['storage_setting'] == 'local' ? ' ' : 'd-none' }}">
                                        {{-- <h4 class="small-title">{{ __('Local Settings') }}</h4> --}}
                                        <div class="form-group col-8 switch-width">
                                            <label class="form-label"
                                                for="local_storage_validation">{{ __('Only Upload Files') }}</label>
                                            <div>
                                                <select class="form-control" name="local_storage_validation[]"
                                                    id="choices-multiple-remove-button"
                                                    placeholder="This is a placeholder" multiple>

                                                    @foreach ($file_type as $f)
                                                        <option @if (in_array($f, $local_storage_validations)) selected @endif>
                                                            {{ $f }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="local_storage_max_upload_size">{{ __('Max upload size ( In KB)') }}</label>
                                                <input type="number" name="local_storage_max_upload_size"
                                                    class="form-control"
                                                    value="{{ !isset($settings['local_storage_max_upload_size']) || is_null($settings['local_storage_max_upload_size']) ? '' : $settings['local_storage_max_upload_size'] }}"
                                                    placeholder="{{ __('Max upload size') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="s3-setting row {{ $setting['storage_setting'] == 's3' ? ' ' : 'd-none' }}">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_key">{{ __('S3 Key') }}</label>
                                                    <input type="text" name="s3_key" class="form-control"
                                                        value="{{ !isset($setting['s3_key']) || is_null($setting['s3_key']) ? '' : $setting['s3_key'] }}"
                                                        placeholder="{{ __('S3 Key') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_secret">{{ __('S3 Secret') }}</label>
                                                    <input type="text" name="s3_secret" class="form-control"
                                                        value="{{ !isset($setting['s3_secret']) || is_null($setting['s3_secret']) ? '' : $setting['s3_secret'] }}"
                                                        placeholder="{{ __('S3 Secret') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_region">{{ __('S3 Region') }}</label>
                                                    <input type="text" name="s3_region" class="form-control"
                                                        value="{{ !isset($setting['s3_region']) || is_null($setting['s3_region']) ? '' : $setting['s3_region'] }}"
                                                        placeholder="{{ __('S3 Region') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_bucket">{{ __('S3 Bucket') }}</label>
                                                    <input type="text" name="s3_bucket" class="form-control"
                                                        value="{{ !isset($setting['s3_bucket']) || is_null($setting['s3_bucket']) ? '' : $setting['s3_bucket'] }}"
                                                        placeholder="{{ __('S3 Bucket') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_url">{{ __('S3 URL') }}</label>
                                                    <input type="text" name="s3_url" class="form-control"
                                                        value="{{ !isset($setting['s3_url']) || is_null($setting['s3_url']) ? '' : $setting['s3_url'] }}"
                                                        placeholder="{{ __('S3 URL') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_endpoint">{{ __('S3 Endpoint') }}</label>
                                                    <input type="text" name="s3_endpoint" class="form-control"
                                                        value="{{ !isset($setting['s3_endpoint']) || is_null($setting['s3_endpoint']) ? '' : $setting['s3_endpoint'] }}"
                                                        placeholder="{{ __('S3 Endpoint') }}">
                                                </div>
                                            </div>
                                            <div class="form-group col-8 switch-width">
                                                <div>
                                                    <label class="form-label"
                                                        for="s3_storage_validation">{{ __('Only Upload Files') }}</label>
                                                </div>
                                                <select class="form-control " name="s3_storage_validation[]"
                                                    id="choices-multiple-remove-button1"
                                                    placeholder="This is a placeholder" multiple>
                                                    @foreach ($file_type as $f)
                                                        <option @if (in_array($f, $s3_storage_validations)) selected @endif>
                                                            {{ $f }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_max_upload_size">{{ __('Max upload size ( In KB)') }}</label>
                                                    <input type="number" name="s3_max_upload_size"
                                                        class="form-control"
                                                        value="{{ !isset($settings['s3_max_upload_size']) || is_null($settings['s3_max_upload_size']) ? '' : $settings['s3_max_upload_size'] }}"
                                                        placeholder="{{ __('Max upload size') }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="wasabi-setting row {{ $setting['storage_setting'] == 'wasabi' ? ' ' : 'd-none' }}">
                                        <div class=" row ">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_key">{{ __('Wasabi Key') }}</label>
                                                    <input type="text" name="wasabi_key" class="form-control"
                                                        value="{{ !isset($setting['wasabi_key']) || is_null($setting['wasabi_key']) ? '' : $setting['wasabi_key'] }}"
                                                        placeholder="{{ __('Wasabi Key') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_secret">{{ __('Wasabi Secret') }}</label>
                                                    <input type="text" name="wasabi_secret" class="form-control"
                                                        value="{{ !isset($setting['wasabi_secret']) || is_null($setting['wasabi_secret']) ? '' : $setting['wasabi_secret'] }}"
                                                        placeholder="{{ __('Wasabi Secret') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="s3_region">{{ __('Wasabi Region') }}</label>
                                                    <input type="text" name="wasabi_region" class="form-control"
                                                        value="{{ !isset($setting['wasabi_region']) || is_null($setting['wasabi_region']) ? '' : $setting['wasabi_region'] }}"
                                                        placeholder="{{ __('Wasabi Region') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_bucket">{{ __('Wasabi Bucket') }}</label>
                                                    <input type="text" name="wasabi_bucket" class="form-control"
                                                        value="{{ !isset($setting['wasabi_bucket']) || is_null($setting['wasabi_bucket']) ? '' : $setting['wasabi_bucket'] }}"
                                                        placeholder="{{ __('Wasabi Bucket') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_url">{{ __('Wasabi URL') }}</label>
                                                    <input type="text" name="wasabi_url" class="form-control"
                                                        value="{{ !isset($setting['wasabi_url']) || is_null($setting['wasabi_url']) ? '' : $setting['wasabi_url'] }}"
                                                        placeholder="{{ __('Wasabi URL') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_root">{{ __('Wasabi Root') }}</label>
                                                    <input type="text" name="wasabi_root" class="form-control"
                                                        value="{{ !isset($setting['wasabi_root']) || is_null($setting['wasabi_root']) ? '' : $setting['wasabi_root'] }}"
                                                        placeholder="{{ __('Wasabi Root') }}">
                                                </div>
                                            </div>
                                            <div class="form-group col-8 switch-width">
                                                <label class="form-label"
                                                    for="wasabi_storage_validation">{{ __('Only Upload Files') }}</label>
                                                <div>
                                                    <select class="form-control" name="wasabi_storage_validation[]"
                                                        id="choices-multiple-remove-button2"
                                                        placeholder="This is a placeholder" multiple>
                                                        @foreach ($file_type as $f)
                                                            <option @if (in_array($f, $wasabi_storage_validations)) selected @endif>
                                                                {{ $f }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="form-label"
                                                        for="wasabi_root">{{ __('Max upload size ( In KB)') }}</label>
                                                    <input type="number" name="wasabi_max_upload_size"
                                                        class="form-control"
                                                        value="{{ !isset($settings['wasabi_max_upload_size']) || is_null($settings['wasabi_max_upload_size']) ? '' : $settings['wasabi_max_upload_size'] }}"
                                                        placeholder="{{ __('Max upload size') }}">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <input class="btn btn-print-invoice  btn-primary" type="submit"
                                    value="{{ __('Save Changes') }}">
                            </div>
                            {{ Form::close() }}
                        </div>

                        <div class="" id="SEO">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>{{ __('SEO Settings') }}</h5>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            @if (isset($settings['chatgpt_key']) && !empty($settings['chatgpt_key']))
                                                <a href="#" class="btn btn-primary btn-sm" data-size="md"
                                                    data-ajax-popup-over="true"
                                                    data-url="{{ route('generate', ['seo']) }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="{{ __('Generate') }}"
                                                    data-title="{{ __('Generate SEO Data') }}">
                                                    <i class="fas fa-robot"></i> {{ __(' Generate With AI') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{ Form::open(['url' => route('seo.settings'), 'enctype' => 'multipart/form-data']) }}
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <div class="form-group">

                                                {{ Form::label('Meta Keyword', __('Meta Keyword'), ['class' => 'form-label']) }}
                                                {{ Form::text('meta_keyword', !empty($settings['meta_keyword']) ? $settings['meta_keyword'] : '', ['class' => 'form-control ', 'placeholder' => 'Enter Meta Keyword']) }}
                                            </div>
                                            <div class="">
                                                {{ Form::label('Meta Description', __('Meta Description'), ['class' => 'form-label']) }}
                                                {{-- {{ Form::textarea('meta_description', !empty($settings['meta_description']) ? $settings['meta_description'] : '', ['class' =>  'form-control','placeholder' => 'Enter Meta Description']) }} --}}
                                                <textarea name="meta_description" id="meta_description" cols="30" rows="5" class="form-control">{{ $setting['meta_description'] }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Meta Image', __('Meta Image'), ['class' => 'form-label']) }}
                                            <br>
                                            @if (!empty($settings['meta_image']))
                                                <div class="img">
                                                    <a href="{{ asset('storage/meta/' . $settings['meta_image']) }}"
                                                        target="_blank">
                                                        <img id="meta"
                                                            src="{{ asset('storage/meta/' . $settings['meta_image']) }}"
                                                            class="img-fluid">
                                                    </a>
                                                </div>
                                            @endif
                                            <div class="choose-files mt-5">
                                                <label for="logo">
                                                    <div class=" bg-primary logo_update"> <i
                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                        <input style="margin-top: -20px;" type="file"
                                                            class="form-control file" name="meta_image"
                                                            id="meta_image" data-filename="edit-meta_image"
                                                            accept=".jpeg,.jpg,.png" accept=".jpeg,.jpg,.png"
                                                            onchange="document.getElementById('meta').src = window.URL.createObjectURL(this.files[0])">
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>

                        <div id="clear-cache">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>{{ __('Cache Settings') }}</h5>
                                            <small
                                                class="text-secondary font-weight-bold">{{ __("This is a page meant for more advanced users. Simply ignore it if you don't understamd what cache is.") }}</small>
                                        </div>
                                    </div>
                                </div>
                                {{ Form::open(['url' => route('clear.cache')]) }}
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            {{ Form::label('Current cache size', __('Current cache size'), ['class' => 'form-label']) }}
                                            <div class="input-group mb-5">
                                                <input type="text" class="form-control"
                                                    value="{{ $file_size }}" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"
                                                        id="basic-addon6">{{ __('MB') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Clear Cache') }}
                                    </button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>

                        <div class="card" id="cookie-consent">
                            {{ Form::model($settings, ['route' => 'cookie.store', 'method' => 'post']) }}
                            <div
                                class="card-header flex-column flex-lg-row  d-flex align-items-lg-center gap-2 justify-content-between">
                                <h5>{{ __('Cookie Settings') }}</h5>
                                <div class="d-flex align-items-center">
                                    @if (isset($settings['chatgpt_key']) && !empty($settings['chatgpt_key']))
                                        <a href="#" class="btn btn-primary btn-sm" style="margin-right: 25px"
                                            data-size="md" data-ajax-popup-over="true"
                                            data-url="{{ route('generate', ['cookie_consent']) }}"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ __('Generate') }}"
                                            data-title="{{ __('Generate Cookie Data') }}">
                                            <i class="fas fa-robot"></i> {{ __(' Generate With AI') }}
                                        </a>
                                    @endif
                                    {{ Form::label('enable_cookie', __('Enable cookie'), ['class' => 'form-label p-0 fw-bold me-3']) }}
                                    <div class="custom-control custom-switch" onclick="enablecookie()">
                                        <input type="checkbox" data-toggle="switchbutton" data-onstyle="primary"
                                            name="cookie_consent" class="form-check-input input-primary "
                                            id="cookie_consent"
                                            {{ $settings['cookie_consent'] == 'on' ? ' checked ' : '' }}>
                                        <label class="custom-control-label mb-1" for="enable_cookie"></label>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="card-body cookieDiv {{ $settings['cookie_consent'] == 'off' ? 'disabledCookie ' : '' }}">
                                <div class="row ">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch custom-switch-v1 mb-3" id="cookie_log">
                                            <input type="checkbox" name="cookie_logging"
                                                class="form-check-input input-primary cookie_setting"
                                                id="cookie_logging"
                                                {{ $settings['cookie_logging'] == 'on' ? ' checked ' : '' }}>
                                            <label class="form-check-label"
                                                for="cookie_logging">{{ __('Enable logging') }}</label>
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('cookie_title', __('Cookie Title'), ['class' => 'form-label']) }}
                                            {{ Form::text('cookie_title', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('cookie_description', __('Cookie Description'), ['class' => ' form-label']) }}
                                            {!! Form::textarea('cookie_description', null, ['class' => 'form-control cookie_setting', 'rows' => '3']) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch custom-switch-v1 mb-3">
                                            <input type="checkbox" name="necessary_cookies"
                                                class="form-check-input input-primary" id="necessary_cookies" checked
                                                onclick="return false">
                                            <label class="form-check-label"
                                                for="necessary_cookies">{{ __('Strictly necessary cookies') }}</label>
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('strictly_cookie_title', __(' Strictly Cookie Title'), ['class' => 'form-label']) }}
                                            {{ Form::text('strictly_cookie_title', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('strictly_cookie_description', __('Strictly Cookie Description'), ['class' => ' form-label']) }}
                                            {!! Form::textarea('strickly_cookie_description', null, [
                                                'class' => 'form-control cookie_setting ',
                                                'rows' => '3',
                                            ]) !!}
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <h5>{{ __('More Information') }}</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group ">
                                            {{ Form::label('more_information_description', __('Contact Us Description'), ['class' => 'form-label']) }}
                                            {{ Form::text('contact_us_desc', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group ">
                                            {{ Form::label('contactus_url', __('Contact Us URL'), ['class' => 'form-label']) }}
                                            {{ Form::text('contact_us_url', null, ['class' => 'form-control cookie_setting']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="card-footer d-flex align-items-center gap-2 flex-sm-column flex-lg-row justify-content-between">
                                <div id="csv_file">
                                    @if (isset($settings['cookie_logging']) && $settings['cookie_logging'] == 'on')
                                        <label for="file"
                                            class="form-label">{{ __('Download cookie accepted data') }}</label>
                                        <a href="{{ asset(Storage::url('uploads/sample')) . '/data.csv' }}"
                                            class="btn btn-sm btn-primary btn-icon" title="{{__('Download')}}" data-bs-toggle="tooltip" data-bs-placement="top">
                                            <i class="ti ti-download"></i>
                                        </a>
                                    @endif
                                </div>
                                <input type="submit" value="{{ __('Save Changes') }}" class="btn btn-primary">
                            </div>
                            {{ Form::close() }}
                        </div>

                        <div id="ChatGPT-settings">
                            <div class="card">
                                <div class="card-header">
                                    {{ Form::model($settings, ['route' => 'chatgpt.settings', 'method' => 'post']) }}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>{{ __('ChatGPT Key Settings') }}</h5>
                                            <small>{{ __('Edit your key details') }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group">
                                            {{ Form::label('ChatGPT Key', __('ChatGPT Key'), ['class' => 'form-label']) }}
                                            {{ Form::text('chatgpt_key', isset($settings['chatgpt_key']) ? $settings['chatgpt_key'] : '', ['class' => 'form-control', 'placeholder' => __('Enter ChatGPT Key Here')]) }}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Chatgpt Model', __('ChatGPT Model'), ['class' => 'form-label']) }}
                                            {{ Form::text('chatgpt_model', isset($settings['chatgpt_model']) ? $settings['chatgpt_model'] : '', ['class' => 'form-control', 'placeholder' => __('Enter ChatGPT Model Here')]) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary" type="submit">{{ __('Save Changes') }}</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endsection
        @push('script-page')
            <script type="text/javascript">
                $('document').ready(function() {
                    $('#bank_details').each(function() {
                        $(this).val($(this).val().trim());
                    });
                });

                function enablecookie() {
                    const element = $('#cookie_consent').is(':checked');
                    $('.cookieDiv').addClass('disabledCookie');
                    if (element == true) {
                        $('.cookieDiv').removeClass('disabledCookie');
                        $("#cookie_logging").attr('checked', true);
                    } else {
                        $('.cookieDiv').addClass('disabledCookie');
                        $("#cookie_logging").attr('checked', false);
                    }
                }
            </script>
            <script>
                var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                    target: '#useradd-sidenav',
                    offset: 300
                })

                $('.themes-color-change').on('click', function() {
                    var color_val = $(this).data('value');
                    $('.theme-color').prop('checked', false);
                    $('.themes-color-change').removeClass('active_color');
                    $(this).addClass('active_color');
                    $(`input[value=${color_val}]`).prop('checked', true);

                });
                $(document).on("click", '.send_email', function(e) {
                    e.preventDefault();
                    var title = $(this).attr('data-title');
                    var size = 'md';
                    var url = $(this).attr('data-url');
                    if (typeof url != 'undefined') {
                        $("#commonModal .modal-title").html(title);
                        $("#commonModal .modal-dialog").addClass('modal-' + size);
                        $("#commonModal").modal('show');

                        $.post(url, {
                            _token: '{{ csrf_token() }}',
                            mail_driver: $("#mail_driver").val(),
                            mail_host: $("#mail_host").val(),
                            mail_port: $("#mail_port").val(),
                            mail_username: $("#mail_username").val(),
                            mail_password: $("#mail_password").val(),
                            mail_encryption: $("#mail_encryption").val(),
                            mail_from_address: $("#mail_from_address").val(),
                            mail_from_name: $("#mail_from_name").val(),
                        }, function(data) {

                            $('#commonModal .modal-body').html(data);
                        });
                    }
                });
                $(document).on('submit', '#test_email', function(e) {
                    e.preventDefault();
                    $("#email_sending").show();
                    var post = $(this).serialize();
                    var url = $(this).attr('action');
                    $.ajax({
                        type: "post",
                        url: url,
                        data: post,
                        cache: false,
                        beforeSend: function() {
                            $('#test_email .btn-create').attr('disabled', 'disabled');
                        },
                        success: function(data) {
                            if (data.is_success) {
                                show_toastr('Success', data.message, 'success');
                            } else {
                                show_toastr('Error', data.message, 'error');
                            }
                            $("#email_sending").hide();
                            $('#commonModal').modal('hide');
                        },
                        complete: function() {
                            $('#test_email .btn-create').removeAttr('disabled');
                        },
                    });
                });
            </script>

            <script>
                $(document).on('click', '.list-group-item', function() {
                    $('.list-group-item').removeClass('active');
                    $('.list-group-item').removeClass('text-primary');
                    setTimeout(() => {
                        $(this).addClass('active').removeClass('text-primary');
                    }, 10);
                });

                var type = window.location.hash.substr(1);
                $('.list-group-item').removeClass('active');
                $('.list-group-item').removeClass('text-primary');
                if (type != '') {
                    $('a[href="#' + type + '"]').addClass('active').removeClass('text-primary');
                } else {
                    $('.list-group-item:eq(0)').addClass('active').removeClass('text-primary');
                }

                var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                    target: '#useradd-sidenav',
                    offset: 300,
                })

                $(".list-group-item").click(function() {
                    $('.list-group-item').filter(function() {
                        return this.href == id;
                    }).parent().removeClass('text-primary');
                });

                function check_theme(color_val) {
                    $('#theme_color').prop('checked', false);
                    $('input[value="' + color_val + '"]').prop('checked', true);
                }

                $(document).on('change', '[name=storage_setting]', function() {
                    if ($(this).val() == 's3') {
                        $('.s3-setting').removeClass('d-none');
                        $('.wasabi-setting').addClass('d-none');
                        $('.local-setting').addClass('d-none');
                    } else if ($(this).val() == 'wasabi') {
                        $('.s3-setting').addClass('d-none');
                        $('.wasabi-setting').removeClass('d-none');
                        $('.local-setting').addClass('d-none');
                    } else {
                        $('.s3-setting').addClass('d-none');
                        $('.wasabi-setting').addClass('d-none');
                        $('.local-setting').removeClass('d-none');
                    }
                });
            </script>
            <script>
                var multipleCancelButton = new Choices(
                    '#choices-multiple-remove-button', {
                        removeItemButton: true,
                    }
                );

                var multipleCancelButton = new Choices(
                    '#choices-multiple-remove-button1', {
                        removeItemButton: true,
                    }
                );

                var multipleCancelButton = new Choices(
                    '#choices-multiple-remove-button2', {
                        removeItemButton: true,
                    }
                );
            </script>

            <script>
                $('.colorPicker').on('click', function(e) {
                    $('body').removeClass('custom-color');
                    if (/^theme-\d+$/) {
                        $('body').removeClassRegex(/^theme-\d+$/);
                    }
                    $('body').addClass('custom-color');
                    $('.themes-color-change').removeClass('active_color');
                    $(this).addClass('active_color');
                    const input = document.getElementById("color-picker");
                    setColor();
                    input.addEventListener("input", setColor);

                    function setColor() {
                        $(':root').css('--color-customColor', input.value);
                    }

                    $(`input[name='color_flag`).val('true');
                });

                $('.themes-color-change').on('click', function() {

                    $(`input[name='color_flag`).val('false');

                    var color_val = $(this).data('value');
                    $('body').removeClass('custom-color');
                    if (/^theme-\d+$/) {
                        $('body').removeClassRegex(/^theme-\d+$/);
                    }
                    $('body').addClass(color_val);
                    $('.theme-color').prop('checked', false);
                    $('.themes-color-change').removeClass('active_color');
                    $('.colorPicker').removeClass('active_color');
                    $(this).addClass('active_color');
                    $(`input[value=${color_val}]`).prop('checked', true);
                });

                $.fn.removeClassRegex = function(regex) {
                    return $(this).removeClass(function(index, classes) {
                        return classes.split(/\s+/).filter(function(c) {
                            return regex.test(c);
                        }).join(' ');
                    });
                };
            </script>
        @endpush
