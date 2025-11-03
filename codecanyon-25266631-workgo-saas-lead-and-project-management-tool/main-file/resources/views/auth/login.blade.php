@extends('layouts.auth')
@section('title')
    {{ __('Login') }}
@endsection
@php
    $logo = asset(Storage::url('uploads/logo/'));
    $SITE_RTL = App\Models\Utility::getValByName('SITE_RTL');
    $setting = App\Models\Utility::settings();
    App\Models\Utility::setCaptchaConfig();
    $dark_mode = 'off';
    if (!empty($setting['dark_mode'])) {
        $dark_mode = $setting['dark_mode'];
    }

    $color = 'theme-3';
    if (!empty($setting['theme_color'])) {
        $color = $setting['theme_color'];
    }

    $SITE_RTL = 'off';
    if (!empty($setting['SITE_RTL'])) {
        $SITE_RTL = $setting['SITE_RTL'];
    }

    $is_sidebar_transperent = 'off';
    if (!empty($setting['is_sidebar_transperent'])) {
        $is_sidebar_transperent = $setting['is_sidebar_transperent'];
    }
    $languages = App\Models\Utility::languages();
@endphp

@push('custom-scripts')
    {{-- @if ($setting['recaptcha_module'] == 'yes')
        {!! NoCaptcha::renderJs() !!}
    @endif --}}

    @if (isset($setting['recaptcha_module']) && $setting['recaptcha_module'] == 'yes')
        @if (isset($setting['google_recaptcha_version']) && $setting['google_recaptcha_version'] == 'v2-checkbox')
            {!! NoCaptcha::renderJs() !!}
        @else
            {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
            <script src="https://www.google.com/recaptcha/api.js?render={{ $setting['google_recaptcha_key'] }}"></script>
            <script>
                $(document).ready(function() {
                    grecaptcha.ready(function() {
                        grecaptcha.execute('{{ $setting['google_recaptcha_key'] }}', {
                            action: 'submit'
                        }).then(function(token) {
                            $('#g-recaptcha-response').val(token);
                        });
                    });
                });
            </script>
        @endif
    @endif

@endpush

@section('content')
    <div class="card-body">
        <div>
            <h2 class="mb-3 f-w-600">{{ __('Login') }}</h2>
        </div>
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="" id="form-data">
            @csrf
            <div class="custom-login-form">
                <div class="form-group mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" />
                    @error('email')
                        <span class="error invalid-email text-danger" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>
                <div class="form-group mb-3 pass-field">
                    <label class="form-label">{{ __('Password') }}</label>
                    <input type="password" class="form-control" name="password" placeholder="Password" />
                    @error('password')
                        <span class="error invalid-password invalid-feedback text-danger" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                @if (Route::has('passwords.request'))
                    <div class="form-group mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between">
                            <span><a href="{{ route('passwords.request', $lang) }}"
                                    tabindex="0">{{ __('Forgot your password?') }}</a></span>
                        </div>
                    </div>
                @endif

                {{-- recapcha --}}
                @if ($setting['recaptcha_module'] == 'yes')
                    <div class="form-group mb-4">
                        {{-- {!! NoCaptcha::display($setting['dark_mode'] == 'on' ? ['data-theme' => 'dark'] : []) !!} --}}
                            @if (isset($setting['google_recaptcha_version']) && $setting['google_recaptcha_version'] == 'v2-checkbox')
                                <div class="form-group col-lg-12 col-md-12 mt-3">
                                    {!! NoCaptcha::display() !!}
                                    @error('g-recaptcha-response')
                                        <span class="small text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            @else
                                <div class="form-group col-lg-12 col-md-12 mt-3">
                                    <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response" class="form-control">
                                    @error('g-recaptcha-response')
                                        <span class="error small text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            @endif
                        {{-- @error('g-recaptcha-response')
                            <span class="error small text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror --}}
                    </div>
                @endif


                <div class="d-grid">
                    <button class="btn btn-primary mt-2" type="submit">
                        {{ __('Login') }}
                    </button>
                </div>
                @if (Utility::getValByName('signup_button') == 'on')
                    <p class="my-4 text-center"> {{ __("Don't have an account?") }} <a
                            href="{{ route('register', $lang) }}" tabindex="0">
                            {{ __('Register') }}</a></p>
                @endif
            </div>
        </form>
    </div>
@endsection

@section('language-bar')
    <div class="lang-dropdown-only-desk">
        <li class="dropdown dash-h-item drp-language">
            <a class="dash-head-link dropdown-toggle btn" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="drp-text"> {{ ucFirst($languages[$lang]) }}
                </span>
            </a>
            <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                @foreach ($languages as $code => $language)
                    <a href="{{ route('login', $code) }}" tabindex="0"
                        class="dropdown-item  {{ $code == $lang ? 'active' : '' }}">
                        <span>{{ ucFirst($language) }}</span>
                    </a>
                @endforeach
            </div>
        </li>
    </div>
@endsection

@push('custom-scripts')
    <script src="{{ asset('custom/libs/jquery/dist/jquery.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(".form_data").submit(function(e) {
                $(".login_button").attr("disabled", true);
                return true;
            });
        });
    </script>
    {{-- @if ($setting['recaptcha_module'] == 'yes')
        {!! NoCaptcha::renderJs() !!}
    @endif --}}


@endpush
