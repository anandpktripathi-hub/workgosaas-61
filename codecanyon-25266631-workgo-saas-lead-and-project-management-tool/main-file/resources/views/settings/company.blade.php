@extends('layouts.admin')
@php
    // $logo = asset(Storage::url('logo/'));
    $logo = \App\Models\Utility::get_file('logo/');
    $invoice_logo = \App\Models\Utility::get_file('invoice_logo/');
    $estimation_logo = \App\Models\Utility::get_file('estimation_logo/');
    $color = isset($settings['color']) ? $settings['color'] : 'theme-4';

    $layout_setting = App\Models\Utility::settings();
    $GetLogo = App\Models\Utility::GetLogo();
    $color_flag = $layout_setting['color_flag'];
    //$settings = App\Models\Utility::getsettingsById(\Auth::user()->id);
    if (Auth::user()->type == 'super admin' || Auth::user()->type == 'company') {
            $settings = App\Models\Utility::getsettingsById(\Auth::user()->id);
        } else {
            $settings = App\Models\Utility::getsettingsById(\Auth::user()->created_by);
    }

    $SITE_RTL = 'off';
    if (!empty($layout_setting['SITE_RTL'])) {
        $SITE_RTL = $layout_setting['SITE_RTL'];
    }

    $dark_mode = 'off';
    $company_logo_light = $layout_setting['company_logo_light'];
    $company_logo = $layout_setting['company_logo'];
    $company_favicon = $layout_setting['company_favicon'];

    if (!empty($layout_setting['dark_mode'])) {
        $dark_mode = $layout_setting['dark_mode'];
        $company_logo = $layout_setting['company_logo'];
    }
    $is_sidebar_transperent = 'on';
    if (!empty($layout_setting['is_sidebar_transperent'])) {
        $is_sidebar_transperent = $layout_setting['is_sidebar_transperent'];
    }
@endphp

@section('page-title')
    {{ __('Settings') }}
@endsection

@push('script-page')
    <script>
        $(document).on("change", "select[name='invoice_template'], input[name='invoice_color']", function() {
            var template = $("select[name='invoice_template']").val();
            var color = $("input[name='invoice_color']:checked").val();
            $('#invoice_frame').attr('src', '{{ url('/invoices/preview') }}/' + template + '/' + color);
        });

        $(document).on("change", "select[name='estimation_template'], input[name='estimation_color']", function() {
            var template = $("select[name='estimation_template']").val();
            var color = $("input[name='estimation_color']:checked").val();
            $('#estimation_frame').attr('src', '{{ url('/estimations/preview') }}/' + template + '/' + color);
        });
    </script>

    {{-- qr invoice --}}
    {{-- <script>
        // Wait for the document to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Function to show or hide the QR code based on the checkbox state
            function toggleQRCode() {
                var qrCheckbox = document.getElementById('is_qr_enabled');
                var qrCodeDiv = document.getElementById('view-qrcode'); // Assuming 'qr-code' is the ID of the div containing the QR code

                // If the checkbox is checked, show the QR code; otherwise, hide it
                qrCodeDiv.style.display = qrCheckbox.checked ? 'block' : 'none';
            }

            // Call the function once when the page loads
            toggleQRCode();

            // Listen for changes in the QR code checkbox
            document.getElementById('is_qr_enabled').addEventListener('change', function() {
                // Call the function whenever the checkbox state changes
                toggleQRCode();
            });
        });
    </script> --}}

    {{-- <script type="text/javascript">
        @can('on-off email template')
            $(document).on("click", ".email-template-checkbox", function() {
                var chbox = $(this);
                $.ajax({
                    url: chbox.attr('data-url'),
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        status: chbox.val()
                    },
                    type: 'POST',
                    success: function(response) {
                        if (response.is_success) {
                            show_toastr('{{ __('Success') }}', response.success, 'success');
                            if (chbox.val() == 1) {
                                $('#' + chbox.attr('id')).val(0);
                            } else {
                                $('#' + chbox.attr('id')).val(1);
                            }
                        } else {
                            show_toastr('{{ __('Error') }}', response.error, 'error');
                        }
                    },
                    error: function(response) {
                        response = response.responseJSON;
                        if (response.is_success) {
                            show_toastr('{{ __('Error') }}', response.error, 'error');
                        } else {
                            show_toastr('{{ __('Error') }}', response, 'error');
                        }
                    }
                })
            });
        @endcan
    </script> --}}
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush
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

                            <a href="#business-settings" id="business-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Brand Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#system-settings" id="system-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('System Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#company-settings" id="company-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Company Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#email-settings" id="email-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Email Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a href="#paymeny-settings" id="paymeny-setting-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Payment Settings') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                            <a href="#invoice-print-settings" id="invoice-print-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Invoice Print Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a href="#estimation-print-settings" id="estimation-print-tab"
                                class="list-group-item list-group-item-action border-0">{{ __('Estimation Print Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            <a id="email-notification-tab" data-toggle="tab" href="#email-notification-settings"
                                role="tab" aria-controls="" aria-selected="false"
                                class="list-group-item list-group-item-action border-0">{{ __('Email Notification Settings') }}
                                <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                            </a>

                            @if (Auth::user()->type == 'company')
                                <a href="#time-tracking-settings" id="time-tracking-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Time Tracking Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                                <a href="#zoom-meeting-settings" id="zoom-meeting-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Zoom Meetings') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                                <a href="#slack-settings" id="slack-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Slack Settings') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>

                                <a href="#telegram-settings" id="telegram-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Telegram Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>

                                <a href="#google-calender" id="google-calender-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Google Calendar Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>

                                <a href="#webhook-settings" id="webhook-tab"
                                    class="list-group-item list-group-item-action border-0"> {{ __('Webhook Settings') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                        </div>
                    </div>
                </div>

                <div class="col-xl-9">
                    <div class="" id="business-settings">
                        {{ Form::model($settings, ['route' => 'business.setting', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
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

                                                                <a href="{{ $logo . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png') }}"
                                                                    target="_blank">
                                                                    <img id="blah" alt="your image"
                                                                        src="{{ $logo . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png') . '?' . time() }}"
                                                                        width="150px" class="logo logo-sm">
                                                                </a>

                                                            </div>
                                                            <div class="choose-files mt-5">
                                                                <label for="company_logo">
                                                                    <div class=" bg-primary company_logo_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file" name="company_logo"
                                                                        id="company_logo" accept=".jpeg,.jpg,.png"
                                                                        onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('company_logo')
                                                                <div class="row">
                                                                    <span class="invalid-company_logo" role="alert">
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
                                                                <img src="{{$logo.'/'.(isset($company_logo_light) && !empty($company_logo_light)?$company_logo_light:'logo-light.png')}}
                                                             " id="blah1" class="logo logo-sm img_setting" style="filter: drop-shadow(2px 3px 7px #011c4b);"></a> --}}

                                                                <a href="{{ $logo . (isset($company_logo_light) && !empty($company_logo_light) ? $company_logo_light : 'logo-light.png') }}"
                                                                    target="_blank">
                                                                    <img id="blah1" alt="your image"
                                                                        src="{{ $logo . (isset($company_logo_light) && !empty($company_logo_light) ? $company_logo_light : 'logo-light.png') . '?' . time() }}"
                                                                        width="150px" class="logo logo-sm"
                                                                        style="filter: drop-shadow(2px 3px 7px #011c4b);">
                                                                </a>

                                                            </div>
                                                            <div class="choose-files mt-5">
                                                                <label for="company_logo_light">
                                                                    <div class=" bg-primary dark_logo_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file"
                                                                        name="company_logo_light" id="company_logo_light"
                                                                        onchange="document.getElementById('blah1').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('company_logo_light')
                                                                <div class="row">
                                                                    <span class="invalid-company_logo_light" role="alert">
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
                                                                {{-- <a href="{{$logo.'/'.(isset($company_favicon) && !empty($company_favicon)?$company_favicon:'favicon.png')}}" target="_blank">
                                                                <img src="{{$logo.'/'.(isset($company_favicon) && !empty($company_favicon)?$company_favicon:'favicon.png')}}" width="50px" id="blah2" class="logo logo-sm img_setting"></a> --}}

                                                                <a href="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') }}"
                                                                    target="_blank">
                                                                    <img id="blah2" alt="your image"
                                                                        src="{{ $logo . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') . '?' . time() }}"
                                                                        width="150px" class="logo logo-sm img_setting">
                                                                </a>
                                                            </div>
                                                            <div class="choose-files mt-5">
                                                                <label for="company_favicon">
                                                                    <div class=" bg-primary company_favicon_update"> <i
                                                                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                                    </div>
                                                                    <input style="margin-top: -25px;" type="file"
                                                                        class="form-control file" name="company_favicon"
                                                                        id="company_favicon" accept=".jpeg,.jpg,.png"
                                                                        onchange="document.getElementById('blah2').src = window.URL.createObjectURL(this.files[0])">
                                                                </label>
                                                            </div>
                                                            @error('company_favicon')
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

                                            <div class="col-12">
                                                <div class="pct-body">
                                                    <div class="row">
                                                        <div class="col-12 p-3">
                                                            <h4 class="small-title">{{ __('Theme Customizer') }}</h4>
                                                        </div>
                                                        <div class="col-lg-4 col-xl-4 col-md-4">
                                                            <h6 class="">
                                                                <i data-feather="credit-card"
                                                                    class="me-2"></i>{{ __('Primary color settings') }}
                                                            </h6>
                                                            <hr class="my-2" />
                                                            {{-- <div class="theme-color themes-color">
                                                                <input type="hidden" name="theme_color" id="color_value"
                                                                    value="{{ $setting['theme_color'] }}">
                                                                <a href="#!"
                                                                    class="themes-color-change {{ $setting['theme_color'] == 'theme-1' ? 'active_color' : '' }}"
                                                                    data-value="theme-1"
                                                                    onclick="check_theme('theme-1')"></a>
                                                                <input type="radio" class="theme_color d-none"
                                                                    name="theme_color" value="theme-1"
                                                                    {{ $setting['theme_color'] == 'theme-1' ? 'checked' : '' }}>
                                                                <a href="#!"
                                                                    class="themes-color-change {{ $setting['theme_color'] == 'theme-2' ? 'active_color' : '' }}"
                                                                    data-value="theme-2"
                                                                    onclick="check_theme('theme-2')"></a>
                                                                <input type="radio" class="theme_color d-none"
                                                                    name="theme_color" value="theme-2"
                                                                    {{ $setting['theme_color'] == 'theme-2' ? 'checked' : '' }}>
                                                                <a href="#!"
                                                                    class="themes-color-change {{ $setting['theme_color'] == 'theme-3' ? 'active_color' : '' }}"
                                                                    data-value="theme-3"
                                                                    onclick="check_theme('theme-3')"></a>
                                                                <input type="radio" class="theme_color d-none"
                                                                    name="theme_color" value="theme-3"
                                                                    {{ $setting['theme_color'] == 'theme-3' ? 'checked' : '' }}>
                                                                <a href="#!"
                                                                    class="themes-color-change {{ $setting['theme_color'] == 'theme-4' ? 'active_color' : '' }}"
                                                                    data-value="theme-4"
                                                                    onclick="check_theme('theme-4')"></a>
                                                                <input type="radio" class="theme_color d-none"
                                                                    name="theme_color" value="theme-4"
                                                                    {{ $setting['theme_color'] == 'theme-4' ? 'checked' : '' }}>
                                                            </div> --}}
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
                                                        {{-- <div class="col-4">
                                                            <h6 class=" ">
                                                                <i data-feather="layout"
                                                                    class="me-2"></i>{{ __('Sidebar settings') }}
                                                            </h6>
                                                            <hr class="my-2 " />
                                                            <div class="form-check form-switch ">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="is_sidebar_transperent"
                                                                    name="is_sidebar_transperent"
                                                                    @if ($is_sidebar_transperent == 'on') checked @endif />
                                                                <label class="form-check-label f-w-600 pl-1"
                                                                    for="is_sidebar_transperent">{{ __('Transparent layout') }}</label>
                                                            </div>
                                                        </div> --}}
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
                                                        {{-- <div class="col-4">
                                                            <h6 class=" ">
                                                                <i data-feather="sun"
                                                                    class=""></i>{{ __('Layout settings') }}
                                                            </h6>
                                                            <hr class=" my-2  " />
                                                            <div class="form-check form-switch mt-2 ">
                                                                <input type="checkbox" class="form-check-input"
                                                                    id="dark_mode"
                                                                    name="dark_mode"@if ($dark_mode == 'on') checked @endif />

                                                                <label class="form-check-label f-w-600 pl-1"
                                                                    for="dark_mode">{{ __('Dark Layout') }}</label>
                                                            </div>
                                                        </div> --}}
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
                                            <div class="form-group col-md-6">
                                                {{ Form::label('header_text', __('Title Text'), ['class' => 'form-label']) }}
                                                {{ Form::text('header_text', null, ['class' => 'form-control', 'placeholder' => __('Title Text')]) }}

                                                @error('header_text')
                                                    <span class="invalid-header_text" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('footer_text', __('Footer Text'), ['class' => 'form-label']) }}
                                                {{ Form::text('footer_text', null, ['class' => 'form-control', 'placeholder' => __('Footer Text')]) }}

                                                @error('footer_text')
                                                    <span class="invalid-header_text" role="alert">
                                                        <strong class="text-danger">{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                {{ Form::label('default_language', __('Default Language'), ['class' => 'form-label']) }}
                                                <select name="default_language" id="default_language"
                                                    class="form-select">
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
                                            <div class="col-2">
                                                <div class="col switch-width">
                                                    <div class="form-group ml-2 mr-3">
                                                        {{ Form::label('SITE_RTL', __('Enable RTL'), ['class' => 'form-label']) }}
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
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card-footer ">
                                        <div class="col-sm-12">
                                            <div class="text-end">
                                                {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-xs btn-primary']) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>

                    <div class="" id="system-settings">
                        <div class="card">
                            <div class="card-header">
                                <h5>{{ __('System Settings') }}</h5>
                            </div>
                            {{ Form::model($settings, ['route' => 'system.settings', 'method' => 'post']) }}
                            <div class="card-body">
                                <div class="row company-setting">
                                    <div class="form-group col-md-4">
                                        {{ Form::label('site_currency', __('Currency *'), ['class' => 'form-label']) }}
                                        {{ Form::text('site_currency', null, ['class' => 'form-control','placeholder'=>'Enter Currency']) }}
                                        <small class="text-xs">
                                            {{ __('Note: Add currency code as per three-letter ISO code') }}.
                                            <a href="https://stripe.com/docs/currencies"
                                                target="_blank">{{ __('You can find out how to do that here.') }}</a>
                                        </small>
                                        @error('site_currency')
                                            <br>
                                            <span class="text-xs text-danger invalid-site_currency"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('site_currency_symbol', __('Currency Symbol *'), ['class' => 'form-label']) }}
                                        {{ Form::text('site_currency_symbol', null, ['class' => 'form-control','placeholder'=>'Enter Symbol']) }}
                                        @error('site_currency_symbol')
                                            <span class="text-xs text-danger invalid-site_currency_symbol"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                        <label class="form-label">{{ __('Currency Symbol Position') }}</label>
                                        <div class="d-flex radio-check">
                                            <div class="custom-control custom-radio custom-control-inline m-1">
                                                <input class="form-check-input" type="radio" id="pre"
                                                    value="pre" name="site_currency_symbol_position"
                                                    @if ($settings['site_currency_symbol_position'] == 'pre') checked @endif>
                                                <label class="form-check-labe" for="pre">{{ __('Pre') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline m-1">
                                                <input class="form-check-input" type="radio" id="post"
                                                    value="post" name="site_currency_symbol_position"
                                                    @if ($settings['site_currency_symbol_position'] == 'post') checked @endif>
                                                <label class="form-check-labe" for="post">{{ __('Post') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="site_date_format"
                                            class="form-label">{{ __('Date Format') }}</label>
                                        <select type="text" name="site_date_format" class="form-control"
                                            id="site_date_format">
                                            <option value="M j, Y"
                                                @if (@$settings['site_date_format'] == 'M j, Y') selected="selected" @endif>Jan 1,2015
                                            </option>
                                            <option value="d-m-Y"
                                                @if (@$settings['site_date_format'] == 'd-m-Y') selected="selected" @endif>dd-mm-yyyy
                                            </option>
                                            <option value="m-d-Y"
                                                @if (@$settings['site_date_format'] == 'm-d-Y') selected="selected" @endif>mm-dd-yyyy
                                            </option>
                                            <option value="Y-m-d"
                                                @if (@$settings['site_date_format'] == 'Y-m-d') selected="selected" @endif>yyyy-mm-dd
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="site_time_format"
                                            class="form-label">{{ __('Time Format') }}</label>
                                        <select type="text" name="site_time_format" class="form-control"
                                            id="site_time_format">
                                            <option value="g:i A"
                                                @if (@$settings['site_time_format'] == 'g:i A') selected="selected" @endif>10:30 PM
                                            </option>
                                            <option value="g:i a"
                                                @if (@$settings['site_time_format'] == 'g:i a') selected="selected" @endif>10:30 pm
                                            </option>
                                            <option value="H:i"
                                                @if (@$settings['site_time_format'] == 'H:i') selected="selected" @endif>22:30
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('invoice_prefix', __('Invoice Prefix'), ['class' => 'form-label']) }}
                                        {{ Form::text('invoice_prefix', null, ['class' => 'form-control','placeholder'=>'Enter Invoice Prefix']) }}
                                        @error('invoice_prefix')
                                            <span class="text-xs text-danger invalid-invoice_prefix"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('contract_prefix', __('Contract Prefix'), ['class' => 'form-label']) }}
                                        {{ Form::text('contract_prefix', null, ['class' => 'form-control','placeholder'=>'Enter Contract Prefix']) }}
                                        @error('contract_prefix')
                                            <span class="text-xs text-danger invalid-contract_prefix"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('bug_prefix', __('Bug Prefix'), ['class' => 'form-label']) }}
                                        {{ Form::text('bug_prefix', null, ['class' => 'form-control','placeholder'=>'Enter Bug Prefix']) }}
                                        @error('bug_prefix')
                                            <span class="text-xs text-danger invalid-bug_prefix"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('estimation_prefix', __('Estimation Prefix'), ['class' => 'form-label']) }}
                                        {{ Form::text('estimation_prefix', null, ['class' => 'form-control','placeholder'=>'Enter Estimation Prefix']) }}
                                        @error('estimation_prefix')
                                            <span class="text-xs text-danger invalid-estimation_prefix"
                                                role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="footer_title"
                                            class="form-label">{{ __('Invoice/Estimation Title') }} </label>
                                        <input type="text" name="footer_title" class="form-control" id="footer_title" placeholder="Enter Title"
                                            value="{{ $settings['footer_title'] }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="footer_note"
                                            class="form-label">{{ __('Invoice/Estimation Note') }} </label>
                                        <textarea name="footer_note" class="form-control" id="footer_note" placeholder="Enter Title">{{ $settings['footer_note'] }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer ">
                                <div class="col-sm-12">
                                    <div class="text-end">
                                        {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-print-invoice  btn-primary save_btn_signature']) }}
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>

                    <div class="" id="company-settings">
                        <div class="card">
                            <div class="card-header">
                                <h5>{{ __('Company Settings') }}</h5>
                            </div>
                            {{ Form::model($settings, ['route' => 'company.settings', 'method' => 'post']) }}
                            <div class="card-body">

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_name *', __('Company Name *'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_name', null, ['class' => 'form-control','placeholder'=>'Enter Company Name']) }}

                                        @error('company_name')
                                            <span class="invalid-company_name" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_address', __('Address'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_address', null, ['class' => 'form-control','placeholder'=>'Enter Address']) }}
                                        @error('company_address')
                                            <span class="invalid-company_address" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_city', __('City'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_city', null, ['class' => 'form-control','placeholder'=>'Enter City']) }}
                                        @error('company_city')
                                            <span class="invalid-company_city" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_state', __('State'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_state', null, ['class' => 'form-control','placeholder'=>'Enter State']) }}
                                        @error('company_state')
                                            <span class="invalid-company_state" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_zipcode', __('Zip/Post Code'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_zipcode', null, ['class' => 'form-control','placeholder'=>'Enter Zip/Post Code']) }}
                                        @error('company_zipcode')
                                            <span class="invalid-company_zipcode" role="alert">
                                                <strong class="text-danger">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_country', __('Country'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_country', null, ['class' => 'form-control','placeholder'=>'Enter Country']) }}
                                        @error('company_country')
                                            <span class="invalid-company_country" role="alert"><strong
                                                    class="text-danger">{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-4">
                                        {{ Form::label('company_telephone', __('Telephone'), ['class' => 'form-label']) }}
                                        {{ Form::text('company_telephone', null, ['class' => 'form-control','placeholder'=>'Enter Telephone']) }}
                                        @error('company_telephone')
                                            <span class="invalid-company_telephone" role="alert"><strong
                                                    class="text-danger">{{ $message }}</strong></span>
                                        @enderror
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

                    {{-- email setting --}}
                    <div class="" id="email-settings">
                        {{ Form::open(['route' => 'company.email.settings', 'method' => 'post']) }}
                        <div class="row">
                            <div class="col-lg-12 col-sm-12 col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Email Settings') }}</h5>
                                        {{-- <small>{{ __('This SMTP will be used for sending your company-level email. If this field is empty, then SuperAdmin SMTP will be used for sending emails.') }}</small> --}}
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_driver', __('Mail Driver'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_driver', !empty($settings['mail_driver']) ? $settings['mail_driver'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Driver')]) }}
                                                @error('mail_driver')
                                                    <span class="text-xs text-danger invalid-mail_driver"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_host', __('Mail Host'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_host', !empty($settings['mail_host']) ? $settings['mail_host'] : '', ['class' => 'form-control ', 'placeholder' => __('Enter Mail Host')]) }}
                                                @error('mail_host')
                                                    <span class="text-xs text-danger invalid-mail_driver"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_port', __('Mail Port'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_port', !empty($settings['mail_port']) ? $settings['mail_port'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Port')]) }}
                                                @error('mail_port')
                                                    <span class="text-xs text-danger invalid-mail_port"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_username', __('Mail Username'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_username', !empty($settings['mail_username']) ? $settings['mail_username'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Username')]) }}
                                                @error('mail_username')
                                                    <span class="text-xs text-danger invalid-mail_username"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_password', __('Mail Password'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_password', !empty($settings['mail_password']) ? $settings['mail_password'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Password')]) }}
                                                @error('mail_password')
                                                    <span class="text-xs text-danger invalid-mail_password"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_encryption', __('Mail Encryption'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_encryption', !empty($settings['mail_encryption']) ? $settings['mail_encryption'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail Encryption')]) }}
                                                @error('mail_encryption')
                                                    <span class="text-xs text-danger invalid-mail_encryption"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_from_address', __('Mail From Address'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_from_address', !empty($settings['mail_from_address']) ? $settings['mail_from_address'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Address')]) }}
                                                @error('mail_from_address')
                                                    <span class="text-xs text-danger invalid-mail_from_address"
                                                        role="alert">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{ Form::label('mail_from_name', __('Mail From Name'), ['class' => 'form-label']) }}
                                                {{ Form::text('mail_from_name', !empty($settings['mail_from_name']) ? $settings['mail_from_name'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Mail From Name')]) }}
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

                    {{-- payment --}}
                    <div class="card" id="paymeny-settings">
                        <div class="card-header">
                            <h5>{{ 'Payment Settings' }}</h5>
                            <small class="text-dark font-weight-bold">{{ __('These details will be used to collect invoice payments. Each invoice will have a payment button based on the below configuration.') }}</small>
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
                                                                    {{ __('Bank Transfer') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name=""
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
                                                        <div id="collapse14" class="accordion-collapse collapse"
                                                            aria-labelledby="heading14"
                                                            data-bs-parent="#accordionExample">
                                                            <div class="accordion-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <textarea name="bank_details" id="bank_details" cols="30" rows="6" class="form-control">
                                                                                    {{ !isset($payment['bank_details']) || is_null($payment['bank_details']) ? '' : $payment['bank_details'] }}
                                                                                </textarea>
                                                                        <small class="text-xs">
                                                                            {{ __('Example: bank name </br> Account Number : 0000 0000 </br>') }}
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- stripe --}}
                                                    <div class="accordion-item card">
                                                        <h2 class="accordion-header" id="headingOne">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                                                aria-expanded="false" aria-controls="collapseOne">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Stripe') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_stripe_enabled"
                                                                            value="off">
                                                                        <input type="checkbox"
                                                                            class="form-check-input input-primary"
                                                                            id="customswitchv1-1" name="is_stripe_enabled"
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
                                                                            <input class="form-control "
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

                                                    {{-- paypal --}}
                                                    <div class="accordion-item card">
                                                        <h2 class="accordion-header" id="headingTwo">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                                aria-expanded="false" aria-controls="collapseTwo">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Paypal') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_paypal_enabled"
                                                                            value="off">
                                                                        <input type="checkbox"
                                                                            class="form-check-input input-primary"
                                                                            id="customswitchv1-2" name="is_paypal_enabled"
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
                                                                        <div class="mr-2" style="margin-right: 15px;">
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
                                                                            <input type="text" name="paypal_client_id"
                                                                                id="paypal_client_id" class="form-control"
                                                                                value="{{ !isset($payment['paypal_client_id']) || is_null($payment['paypal_client_id']) ? '' : $payment['paypal_client_id'] }}"
                                                                                placeholder="{{ __('Client ID') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label class="form-label"
                                                                                for="paypal_secret_key">{{ __('Secret Key') }}</label>
                                                                            <input type="text" name="paypal_secret_key"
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

                                                    {{-- paystack --}}
                                                    <div class="accordion-item card">
                                                        <h2 class="accordion-header" id="headingThree">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                                aria-expanded="false" aria-controls="collapseTwo">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Paystack') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_paystack_enabled"
                                                                            value="off">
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                                                aria-expanded="false" aria-controls="collapseTwo">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Flutterwave') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden"
                                                                            name="is_flutterwave_enabled" value="off">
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseFive"
                                                                aria-expanded="false" aria-controls="collapseFive">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Razorpay') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2"> {{ __('Enable') }} </span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_razorpay_enabled"
                                                                            value="off">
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
                                                                                value="{{ !isset($payment['razorpay_public_key']) || is_null($payment['razorpay_public_key']) ? '' : $payment['razorpay_public_key'] }}"
                                                                                placeholder="Public Key">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="paystack_secret_key"
                                                                                class="form-label">
                                                                                {{ __('Secret Key') }}</label>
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseSix"
                                                                aria-expanded="false" aria-controls="collapseSix">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Paytm') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_paytm_enabled"
                                                                            value="off">
                                                                        <input type="checkbox"
                                                                            class="form-check-input input-primary"
                                                                            name="is_paytm_enabled" id="is_paytm_enabled"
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
                                                                            <input type="text" name="paytm_merchant_id"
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
                                                                                <span class="invalid-feedback d-block">
                                                                                    {{ $errors->first('paytm_merchant_key') }}
                                                                                </span>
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseseven"
                                                                aria-expanded="false" aria-controls="collapseseven">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Mercado Pago') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_mercado_enabled"
                                                                            value="off">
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
                                                                                <span class="invalid-feedback d-block">
                                                                                    {{ $errors->first('mercado_access_token') }}
                                                                                </span>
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseeight"
                                                                aria-expanded="false" aria-controls="collapseeight">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Mollie') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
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
                                                                            <input type="text" name="mollie_api_key"
                                                                                id="mollie_api_key" class="form-control"
                                                                                value="{{ !isset($payment['mollie_api_key']) || is_null($payment['mollie_api_key']) ? '' : $payment['mollie_api_key'] }}"
                                                                                placeholder="Mollie Api Key">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="mollie_profile_id"
                                                                                class="form-label">{{ __('Mollie Profile Id') }}</label>
                                                                            <input type="text" name="mollie_profile_id"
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapsenine"
                                                                aria-expanded="false" aria-controls="collapsenine">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Skrill') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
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
                                                                            <label for="skrill_email"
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
                                                                data-bs-toggle="collapse" data-bs-target="#collapseten"
                                                                aria-expanded="false" aria-controls="collapseten">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('CoinGate') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_coingate_enabled"
                                                                            value="off">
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
                                                                                value="{{ !isset($payment['coingate_auth_token']) || is_null($payment['coingate_auth_token']) ? '' : $payment['coingate_auth_token'] }}"
                                                                                placeholder="CoinGate Auth Token">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="accordion-item card">
                                                        <h2 class="accordion-header" id="heading11">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse11"
                                                                aria-expanded="false" aria-controls="collapse11">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('PaymentWall') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse12"
                                                                aria-expanded="false" aria-controls="collapse12">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Toyyibpay') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden"
                                                                            name="is_toyyibpay_enabled" value="off">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse13"
                                                                aria-expanded="false" aria-controls="collapse13">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Payfast') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_payfast_enabled"
                                                                            value="off">
                                                                        <input type="checkbox"
                                                                            class="form-check-input input-primary"
                                                                            name="is_payfast_enabled"
                                                                            {{ isset($payment['is_payfast_enabled']) && $payment['is_payfast_enabled'] == 'on' ? 'checked="checked"' : '' }}>
                                                                        <label for="customswitch1-2"
                                                                            class="form-check-label"></label>
                                                                    </div>
                                                                </div>
                                                            </button>
                                                        </h2>

                                                        <div class="accordion-collapse collapse" id="collapse13"
                                                            aria-labelledby="heading13"
                                                            data-bs-parent="#accprdionExample">
                                                            <div class="accordion-body">
                                                                <div class="row">

                                                                    <label class="form-label"
                                                                        for="payfast_mode">{{ __('Payfast Mode') }}</label>
                                                                    <br>
                                                                    <div class="d-flex">
                                                                        <div class="mr-2" style="margin-right: 15px;">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse16"
                                                                aria-expanded="false" aria-controls="collapse16">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('SSPay') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_sspay_enabled"
                                                                            value="off">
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
                                                                                id="payfast_secret_key"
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse17"
                                                                aria-expanded="false" aria-controls="collapse13">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('IyziPay') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_iyzipay_enabled"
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
                                                                    <div class="row">
                                                                        <div class="d-flex">
                                                                            <div class="mr-2"
                                                                                style="margin-right: 15px">
                                                                                <div class="border card p-3">
                                                                                    <div class="form-check">
                                                                                        <label for=""
                                                                                            class="form-check-label text-dark">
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
                                                                                        <label for=""
                                                                                            class="form-check-label text-dark">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse18"
                                                                aria-expanded="false" aria-controls="collapse18">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('PayTab') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_paytab_enabled"
                                                                            value="off">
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
                                                                            <input type="text" name="paytab_region"
                                                                                id="paytab_region" class="form-control"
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse19"
                                                                aria-expanded="false" aria-controls="collapse19">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('Benefit') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_benefit_enabled"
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
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="merchant_id"
                                                                                class="form-label">{{ __('Secret API Key') }}</label>
                                                                            <input type="text" name="secret_api_key"
                                                                                id="secret_api_key" class="form-control"
                                                                                value="{{ !isset($payment['secret_api_key']) || is_null($payment['secret_api_key']) ? '' : $payment['secret_api_key'] }}"
                                                                                placeholder="{{ __('Secret API Key') }}">

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse20"
                                                                aria-expanded="false" aria-controls="collapse20">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('CashFree') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_cashfree_enabled"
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse21"
                                                                aria-expanded="false" aria-controls="collapse21">
                                                                <span class="d-flex align-items-center">
                                                                    {{ __('AamarPay') }}
                                                                </span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_aamarpay_enabled"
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse22"
                                                                aria-expanded="false" aria-controls="collapse22">
                                                                <span
                                                                    class="d-flex align-items-center">{{ __('PayTR') }}</span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_paytr_enabled"
                                                                            value="off">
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse23"
                                                                aria-expanded="false" aria-controls="collapse23">
                                                                <span
                                                                    class="d-flex align-items-center">{{ __('Midtrans') }}</span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_midtrans_enabled"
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
                                                                        <div class="mr-2" style="margin-right: 15px">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label for=""
                                                                                        class="form-check-label text-dark"></label>
                                                                                    <input type="radio"
                                                                                        name="midtrans_mode"
                                                                                        value="sandbox"
                                                                                        class="form-check-input"
                                                                                        {{ !isset($payment['midtrans_mode']) || $payment['midtrans_mode'] == '' || $payment['midtrans_mode'] == 'sandbox' ? 'checked="checked"' : '' }}>
                                                                                    {{ __('Sandbox') }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mr-2">
                                                                            <div class="border card p-3">
                                                                                <div class="form-check">
                                                                                    <label for=""
                                                                                        class="form-check-label text-dark"></label>
                                                                                    <input type="radio"
                                                                                        name="midtrans_mode"
                                                                                        value="live"
                                                                                        class="form-check-input"
                                                                                        {{ isset($payment['midtrans_mode']) && $payment['midtrans_mode'] == 'live' ? 'checked="checked"' : '' }}>
                                                                                    {{ __('Live') }}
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
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse24"
                                                                aria-expanded="false" aria-controls="collapse24">
                                                                <span
                                                                    class="d-flex align-items-center">{{ __('Xendit') }}</span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_xendit_enabled"
                                                                            value="off">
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
                                                                            <input type="text" name="xendit_api_key"
                                                                                id="xendit_api_key" class="form-control"
                                                                                value="{{ !isset($payment['xendit_api_key']) || is_null($payment['xendit_api_key']) ? '' : $payment['xendit_api_key'] }}"
                                                                                placeholder="{{ __('API Key') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="store_id"
                                                                                class="form-label">{{ __('Token') }}</label>
                                                                            <input type="text" name="xendit_token"
                                                                                id="xendit_token" class="form-control"
                                                                                value="{{ !isset($payment['xendit_token']) || is_null($payment['xendit_token']) ? '' : $payment['xendit_token'] }}"
                                                                                placeholder="{{ __('Token') }}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Yokasaa  --}}
                                                    <div class="accordion-item card">
                                                        <h2 class="accordion-header" id="heading25">
                                                            <button class="accordion-button collapsed" type="button"
                                                                data-bs-toggle="collapse" data-bs-target="#collapse25"
                                                                aria-expanded="false" aria-controls="collapse25">
                                                                <span
                                                                    class="d-flex align-items-center">{{ __('YooKassa') }}</span>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="me-2">{{ __('Enable') }}</span>
                                                                    <div class="form-check form-switch custom-switch-v1">
                                                                        <input type="hidden" name="is_yookassa_enabled"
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

                                                    {{-- paiementPro --}}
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
                                                                            <label for="merchant_transaction_key"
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
                                    {{ __('Save Changes') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- invoice --}}
                    <div class="" id="invoice-print-settings">
                        <div class="card">
                            <div class="card-header">
                                <h5>{{ __('Invoice Print Settings') }}</h5>
                            </div>
                            <form id="setting-form" method="post" action="{{ route('template.setting') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">

                                            <div class="card-header card-body">
                                                <div class="form-group">
                                                    <label for="address"
                                                        class="form-label">{{ __('Invoice Template') }}</label>
                                                    <select class="form-select" name="invoice_template">
                                                        @foreach (App\Models\Utility::templateData()['templates'] as $key => $template)
                                                            <option value="{{ $key }}"
                                                                {{ isset($settings['invoice_template']) && $settings['invoice_template'] == $key ? 'selected' : '' }}>
                                                                {{ $template }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- QR code --}}
                                                <div class="form-group row">
                                                    <label for="qrcode"
                                                        class="col-8">{{ __('QR Display?') }}</label>
                                                    <div class="form-check form-switch custom-switch-v1 col-3 ">
                                                        <input type="checkbox"
                                                            class="form-check-input input-primary "
                                                            name="is_qr_enabled"
                                                            {{ isset($settings['is_qr_enabled']) && $settings['is_qr_enabled'] == 'on' ? 'checked="checked"' :  '' }}
                                                            id="is_qr_enabled" >
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label">{{ __('Color') }}</label>
                                                    <div class="row gutters-xs">
                                                        @foreach (App\Models\Utility::templateData()['colors'] as $key => $color)
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="invoice_color" type="radio"
                                                                        value="{{ $color }}"
                                                                        class="colorinput-input"
                                                                        {{ isset($settings['invoice_color']) && $settings['invoice_color'] == $color ? 'checked' : '' }}>
                                                                    <span class="colorinput-color"
                                                                        style="background: #{{ $color }}"></span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label">{{ __('Invoice Logo') }}</label>
                                                    <div class="choose-files">
                                                        <label for="invoice_logo">
                                                            <div class=" bg-primary invoice_logo_update"
                                                                style="width: 180px"> <i
                                                                    class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                            </div>
                                                            <input type="file" class="form-control file"
                                                                name="invoice_logo" id="invoice_logo"
                                                                onchange="document.getElementById('blah4').src = window.URL.createObjectURL(this.files[0])">
                                                            {{-- <a href="{{$invoice_logo.'/'.(issept($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" target="_blank">
                                                                    <img src="{{$invoice_logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" class="logo logo-sm" id="blah4" width="100%">
                                                                </a> --}}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xxl-8">
                                            <div class="main_invoice">
                                                @if (isset($settings['invoice_template']) && isset($settings['invoice_color']))
                                                    <iframe id="invoice_frame" class="w-100 h-1050" frameborder="0"
                                                        src="{{ route('invoice.preview', [$settings['invoice_template'], $settings['invoice_color']]) }}"
                                                        width="100%" height="1080px"></iframe>
                                                @else
                                                    <iframe id="invoice_frame" class="w-100 h-1050" frameborder="0"
                                                        src="{{ route('invoice.preview', ['template1', 'fffff']) }}"
                                                        width="100%" height="1080px"></iframe>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- estimation --}}
                    <div class="" id="estimation-print-settings">
                        <div class="card">
                            <div class="card-header">
                                <h5>{{ __('Estimation Print Settings') }}</h5>
                            </div>
                            <form id="setting-form" method="post" action="{{ route('template.setting') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">

                                            <div class="card-header card-body">
                                                <div class="form-group">
                                                    <label for="address"
                                                        class="form-label">{{ __('Estimation Template') }}</label>
                                                    <select class="form-select" name="estimation_template">
                                                        @foreach (App\Models\Utility::templateData()['templates'] as $key => $template)
                                                            <option value="{{ $key }}"
                                                                {{ isset($settings['estimation_template']) && $settings['estimation_template'] == $key ? 'selected' : '' }}>
                                                                {{ $template }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- QR code --}}
                                                <div class="form-group row">
                                                    <label for="qrcode"
                                                        class="col-8">{{ __('QR Display?') }}</label>
                                                    <div class="form-check form-switch custom-switch-v1 col-3 ">
                                                        <input type="checkbox"
                                                            class="form-check-input input-primary "
                                                            name="is_qr_estimation_enabled"
                                                            {{ isset($settings['is_qr_estimation_enabled']) && $settings['is_qr_estimation_enabled'] == 'on' ? 'checked="checked"' :  '' }}

                                                            id="is_qr_estimation_enabled" >
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label">{{ __('Color') }}</label>
                                                    <div class="row gutters-xs">
                                                        @foreach (App\Models\Utility::templateData()['colors'] as $key => $color)
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="estimation_color" type="radio"
                                                                        value="{{ $color }}"
                                                                        class="colorinput-input"
                                                                        {{ isset($settings['estimation_color']) && $settings['estimation_color'] == $color ? 'checked' : '' }}>
                                                                    <span class="colorinput-color"
                                                                        style="background: #{{ $color }}"></span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label">{{ __('Estimation Logo') }}</label>
                                                    <div class="choose-files">
                                                        <label for="estimation_logo">
                                                            <div class=" bg-primary estimation_logo_update"
                                                                style="width:180px"> <i
                                                                    class="ti ti-upload px-1"></i>{{ __('Choose file here') }}
                                                            </div>
                                                            <input type="file" class="form-control file"
                                                                name="estimation_logo" id="estimation_logo"
                                                                accept=".jpeg,.jpg,.png"
                                                                onchange="document.getElementById('blah3').src = window.URL.createObjectURL(this.files[0])">
                                                            {{-- <a href="{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" target="_blank">
                                                            <img src="{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" class="logo logo-sm" id="blah3" width="100%"></a> --}}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-xxl-8">
                                            <div class="main_invoice">
                                                @if (isset($settings['estimation_template']) && isset($settings['estimation_color']))
                                                    <iframe id="estimation_frame" frameborder="0" class="w-100 h-1050"
                                                        src="{{ route('estimations.preview', [$settings['estimation_template'], $settings['estimation_color']]) }}"
                                                        height="1080px"></iframe>
                                                @else
                                                    <iframe id="estimation_frame" frameborder="0" class="w-100 h-1050"
                                                        src="{{ route('estimations.preview', ['template1', 'fffff']) }}"
                                                        height="1080px"></iframe>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn-submit btn btn-primary" type="submit">
                                        {{ __('Save Changes') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!--Email Notification Setting-->
                    <div id="email-notification-settings" class="card">
                        <div class="col-md-12">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-8 col-md-8 col-sm-8">
                                        <h5>{{ __('Email Notification Settings') }}</h5>
                                    </div>
                                </div>
                            </div>
                            {{ Form::model($settings, ['route' => ['status.email.language'], 'method' => 'post']) }}
                            @csrf

                            <div class="card-body">
                                <div class="row">
                                    <!-- <div class=""> -->
                                    @foreach ($EmailTemplates as $EmailTemplate)
                                        @can('on-off email template')
                                            <div class="col-lg-4 col-md-6 col-sm-6 form-group">
                                                {{-- <div class="list-group"> --}}
                                                <div class="list-group-item form-switch form-switch-right">
                                                    <label class="form-label"
                                                        style="margin-left:5%;">{{ $EmailTemplate->name }}</label>

                                                    <input class="form-check-input" name='{{ $EmailTemplate->id }}'
                                                        id="email_tempalte_{{ $EmailTemplate->template->id }}"
                                                        type="checkbox"
                                                        @if ($EmailTemplate->template->is_active == 1) checked="checked" @endif
                                                        type="checkbox" value="1"
                                                        data-url="{{ route('status.email.language', [$EmailTemplate->template->id]) }}" />
                                                    <label class="form-check-label"
                                                        for="email_tempalte_{{ $EmailTemplate->template->id }}"></label>
                                                </div>
                                                {{-- </div> --}}
                                            </div>
                                        @endcan
                                    @endforeach
                                    <!-- </div> -->
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="col-sm-12">
                                    <div class="text-end">
                                        <input class="btn btn-print-invoice  btn-primary " type="submit"
                                            value="{{ __('Save Changes') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    </div>

                    @if (Auth::user()->type == 'company')
                        <div class="" id="time-tracking-settings">
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ __('Time Tracking Settings') }}</h5>
                                </div>
                                {{ Form::model($settings, ['route' => 'setting.ZoomSettings', 'method' => 'post']) }}
                                <div class="card-body">
                                    <div class="row company-setting">
                                        <div class="form-group col-md-8">
                                            <label class="form-label">{{ __('Application URL') }}</label> <br>
                                            {{ Form::text('currency', URL::to('/'), ['class' => 'form-control', 'placeholder' => __('Enter Currency'), 'disabled' => 'true']) }}
                                            <small>{{ __('Application URL to log into the app.') }}</small>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">{{ __('Tracking Interval') }}</label> <br>
                                            {{ Form::number('interval_time', isset($settings['interval_time']) ? $settings['interval_time'] : '10', ['class' => 'form-control', 'placeholder' => __('Enter Tracking Interval'), 'required' => 'required']) }}
                                            <small>{{ __('Image Screenshot Take Interval time ( 1 = 1 min )') }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer ">
                                    <div class="col-sm-12">
                                        <div class="text-end">
                                            {{ Form::submit(__('Save Changes'), ['class' => 'btn btn-print-invoice  btn-primary save_btn_signature']) }}
                                        </div>
                                    </div>
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                        <div class="" id="zoom-meeting-settings">
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ __('Zoom Meetings') }}</h5>
                                </div>
                                {{ Form::open(['url' => route('setting.ZoomSettings'), 'enctype' => 'multipart/form-data']) }}
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Zoom Account ID', __('Zoom Account Id'), ['class' => 'form-label']) }}
                                            {{ Form::text('zoom_account_id', !empty($settings['zoom_account_id']) ? $settings['zoom_account_id'] : '', ['class' => 'form-control ', 'placeholder' => 'Zoom Account Id']) }}
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Zoom Client Id', __('Zoom Client Id'), ['class' => 'form-label']) }}
                                            {{ Form::text('zoom_client_id', !empty($settings['zoom_client_id']) ? $settings['zoom_client_id'] : '', ['class' => 'form-control', 'placeholder' => 'Zoom Client Id']) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 from-group">
                                            {{ Form::label('Zoom Client Secret Key', __('Zoom Client Secret Key'), ['class' => 'form-label']) }}
                                            {{ Form::text('zoom_client_secret', !empty($settings['zoom_client_secret']) ? $settings['zoom_client_secret'] : '', ['class' => 'form-control', 'placeholder' => 'Zoom Client Secret Key']) }}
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

                        <div class="" id="slack-settings">
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ __('Slack Settings') }}</h5>
                                </div>
                                {{ Form::open(['route' => 'slack.setting', 'id' => 'slack-setting', 'method' => 'post', 'class' => 'd-contents']) }}
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            {{ Form::label('Slack Webhook URL', __('Slack Webhook URL'), ['class' => 'form-label']) }}
                                            {{ Form::text('slack_webhook', isset($settings['slack_webhook']) ? $settings['slack_webhook'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Slack Webhook URL')]) }}
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group mb-3">
                                            {{ Form::label('Module Setting', __('Module Settings'), ['class' => 'form-label']) }}
                                        </div>
                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Lead create', __('New Lead'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('lead_notificaation', '1', isset($settings['lead_notificaation']) && $settings['lead_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'lead_notificaation']) }}
                                                        <label class="form-label" for="lead_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Estimation create', __('New Estimation'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('estimation_notificaation', '1', isset($settings['estimation_notificaation']) && $settings['estimation_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'estimation_notificaation']) }}
                                                        <label class="form-label"
                                                            for="estimation_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Project create', __('New Project'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('project_notificaation', '1', isset($settings['project_notificaation']) && $settings['project_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'project_notificaation']) }}
                                                        <label class="form-label"
                                                            for="project_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task create', __('New Task'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('task_notificaation', '1', isset($settings['task_notificaation']) && $settings['task_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'task_notificaation']) }}
                                                        <label class="form-label" for="task_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task move', __('Task Moved'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('taskmove_notificaation', '1', isset($settings['taskmove_notificaation']) && $settings['taskmove_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'taskmove_notificaation']) }}
                                                        <label class="form-label"
                                                            for="taskmove_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task comment', __('New Task Comment'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('taskcom_notificaation', '1', isset($settings['taskcom_notificaation']) && $settings['taskcom_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'taskcom_notificaation']) }}
                                                        <label class="form-label"
                                                            for="taskcom_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Milestone create', __('New Milestone'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('milestone_notificaation', '1', isset($settings['milestone_notificaation']) && $settings['milestone_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'milestone_notificaation']) }}
                                                        <label class="form-label"
                                                            for="milestone_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Milestone status', __('Milestone Status Updated'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('milestonest_notificaation', '1', isset($settings['milestonest_notificaation']) && $settings['milestonest_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'milestonest_notificaation']) }}
                                                        <label class="form-label"
                                                            for="milestonest_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Invoice create', __('New Invoice'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('invoice_notificaation', '1', isset($settings['invoice_notificaation']) && $settings['invoice_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'invoice_notificaation']) }}
                                                        <label class="form-label"
                                                            for="invoice_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Invoice status updated', __('Invoice Status Updated'), ['class' => 'form-control-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('invoicest_notificaation', '1', isset($settings['invoicest_notificaation']) && $settings['invoicest_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'invoicest_notificaation']) }}
                                                        <label class="form-label"
                                                            for="invoicest_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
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

                        <div class="" id="telegram-settings">
                            <div class="card">
                                <div class="card-header">
                                    <h5>{{ __('Telegram Settings') }}</h5>
                                </div>
                                {{ Form::open(['route' => 'telegram.setting', 'id' => 'telegram-setting', 'method' => 'post', 'class' => 'd-contents']) }}
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                            {{ Form::label('Telegram Access Token', __('Telegram Access Token'), ['class' => 'form-label']) }}
                                            {{ Form::text('telegram_token', isset($settings['telegram_token']) ? $settings['telegram_token'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Telegram Access Token'), 'required' => 'required']) }}
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 form-group">
                                            {{ Form::label('Telegram ChatID', __('Telegram ChatID'), ['class' => 'form-label']) }}
                                            {{ Form::text('telegram_chatid', isset($settings['telegram_chatid']) ? $settings['telegram_chatid'] : '', ['class' => 'form-control', 'placeholder' => __('Enter Telegram ChatID'), 'required' => 'required']) }}
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group mb-3">
                                            {{ Form::label('Module Setting', __('Module Settings'), ['class' => 'form-label']) }}
                                        </div>

                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Lead create', __('New Lead'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_lead_notificaation', '1', isset($settings['telegram_lead_notificaation']) && $settings['telegram_lead_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_lead_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_lead_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Estimation create', __('New Estimation'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_estimation_notificaation', '1', isset($settings['telegram_estimation_notificaation']) && $settings['telegram_estimation_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_estimation_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_estimation_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Project create', __('New Project'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_project_notificaation', '1', isset($settings['telegram_project_notificaation']) && $settings['telegram_project_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_project_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_project_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task create', __('New Task'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_task_notificaation', '1', isset($settings['telegram_task_notificaation']) && $settings['telegram_task_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_task_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_task_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task move', __('Task Moved'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_taskmove_notificaation', '1', isset($settings['telegram_taskmove_notificaation']) && $settings['telegram_taskmove_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_taskmove_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_taskmove_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Task comment', __('New Task Comment'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_taskcom_notificaation', '1', isset($settings['telegram_taskcom_notificaation']) && $settings['telegram_taskcom_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_taskcom_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_taskcom_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Milestone create', __('New Milestone'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_milestone_notificaation', '1', isset($settings['telegram_milestone_notificaation']) && $settings['telegram_milestone_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_milestone_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_milestone_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Milestone status', __('Milestone Status Updated'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_milestonest_notificaation', '1', isset($settings['telegram_milestonest_notificaation']) && $settings['telegram_milestonest_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_milestonest_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_milestonest_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="col-md-4">
                                            <ul class="list-group">
                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Invoice create', __('New Invoice'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_invoice_notificaation', '1', isset($settings['telegram_invoice_notificaation']) && $settings['telegram_invoice_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_invoice_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_invoice_notificaation"></label>
                                                    </div>
                                                </li>

                                                <li
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    {{ Form::label('Invoice status updated', __('Invoice Status Updated'), ['class' => 'form-label']) }}
                                                    <div class="form-check form-switch d-inline-block float-right">
                                                        {{ Form::checkbox('telegram_invoicest_notificaation', '1', isset($settings['telegram_invoicest_notificaation']) && $settings['telegram_invoicest_notificaation'] == '1' ? 'checked' : '', ['class' => 'form-check-input', 'id' => 'telegram_invoicest_notificaation']) }}
                                                        <label class="form-label"
                                                            for="telegram_invoicest_notificaation"></label>
                                                    </div>
                                                </li>
                                            </ul>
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
                        <div class="" id="google-calender">
                            <div class="card">
                                {{ Form::open(['url' => route('google.calender.settings'), 'enctype' => 'multipart/form-data']) }}
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>{{ __('Google Calendar Settings') }}</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-lg-4 col-md-4 col-sm-4 text-end" style="float: right">
                                                <div class="col switch-width">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" data-toggle="switchbutton"
                                                            data-onstyle="primary" class=""
                                                            name="google_calendar_enable" id="google_calendar_enable"
                                                            {{ isset($settings['google_calendar_enable']) && $settings['google_calendar_enable'] == 'on' ? 'checked="checked"' : '' }}>
                                                        <label class="custom-control-label form-control-label px-2"
                                                            for="google_calendar "></label><br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Google calendar id', __('Google Calendar Id'), ['class' => 'form-label']) }}
                                            {{ Form::text('google_clender_id', !empty($settings['google_clender_id']) ? $settings['google_clender_id'] : '', ['class' => 'form-control ', 'placeholder' => 'Google Calendar Id']) }}
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Google calendar json file', __('Google Calendar json File'), ['class' => 'form-label']) }}
                                            <input type="file" class="form-control"
                                                name="google_calender_json_file" id="file">
                                            {{-- {{Form::text('zoom_secret_key', !empty($settings['zoom_secret_key']) ? $settings['zoom_secret_key'] : '' ,array('class'=>'form-control', 'placeholder'=>'Google Calendar json File'))}} --}}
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

                        <div id="webhook-settings">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>{{ __('Webhook Settings') }}</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-lg-4 col-md-4 text-end" style="float: right">
                                                <a href="#" class="btn btn-sm btn-primary btn-icon"
                                                    data-ajax-popup="true"
                                                    data-title="{{ __('Create Webhook Settings') }}"
                                                    data-url="{{ route('webhook.create') }}" data-size="md"
                                                    title="{{ __('Create') }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top">
                                                    <i class="ti ti-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-striped">
                                            <thead>
                                                <th> {{ __('Module') }} </th>
                                                <th> {{ __('URL') }} </th>
                                                <th> {{ __('Method') }} </th>
                                                <th class="text-end"> {{ __('Action') }} </th>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $wh)
                                                    <tr>
                                                        <td>{{ $wh->module }}</td>
                                                        <td>{{ $wh->url }}</td>
                                                        <td>{{ $wh->method }}</td>
                                                        <td class="text-end">
                                                            <div class="action-btn bg-info ms-2">
                                                                <a href="#" data-size="md"
                                                                    data-url="{{ route('webhook.edit', $wh->id) }}"
                                                                    data-ajax-popup="true"
                                                                    data-title="{{ __('Edit Webhook Settings') }}"
                                                                    class="btn btn-sm btn-info btn-icon"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="{{ __('Edit') }}"><i
                                                                        class="ti ti-pencil text-white"></i></a>
                                                            </div>

                                                            <div class="action-btn bg-danger ms-2">
                                                                <a href="#"
                                                                    class="btn btn-sm btn-danger btn-icon bs-pass-para"
                                                                    data-confirm="{{ __('Are You Sure?') }}"
                                                                    data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                                    data-confirm-yes="delete-form-{{ $wh->id }}"
                                                                    title="{{ __('Delete') }}"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-placement="top"><span class="text-white"><i
                                                                            class="ti ti-trash"></i></span></a>
                                                                {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['webhook.destroy', $wh->id],
                                                                    'id' => 'delete-form-' . $wh->id,
                                                                ]) !!}
                                                                {!! Form::close() !!}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-page')
    <script>
        $('document').ready(function() {
            $('#bank_details').each(function() {
                $(this).val($(this).val().trim());
            });
        });

        $(document).on('click', 'input[name="theme_color"]', function() {
            var eleParent = $(this).attr('data-theme');
            $('#themefile').val(eleParent);
            var imgpath = $(this).attr('data-imgpath');
            $('.' + eleParent + '_img').attr('src', imgpath);
        });

        $(document).ready(function() {
            setTimeout(function(e) {
                var checked = $("input[type=radio][name='theme_color']:checked");
                $('#themefile').val(checked.attr('data-theme'));
                $('.' + checked.attr('data-theme') + '_img').attr('src', checked.attr('data-imgpath'));
            }, 300);
        });

        function check_theme(color_val) {
            $('.theme-color').prop('checked', false);
            $('input[value="' + color_val + '"]').prop('checked', true);
            $('#color_value').val(color_val);
        }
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

        $('.themes-color-change').on('click', function() {
            var color_val = $(this).data('value');
            $('.theme-color').prop('checked', false);
            $('.themes-color-change').removeClass('active_color');
            $(this).addClass('active_color');
            $(`input[value=${color_val}]`).prop('checked', true);

        });
    </script>

    <script>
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
