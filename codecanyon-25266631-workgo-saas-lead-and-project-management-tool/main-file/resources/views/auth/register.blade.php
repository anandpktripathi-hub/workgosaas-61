@extends('layouts.auth')
@section('title')
    {{ __('Register') }}
@endsection
@php
    $logo = asset(Storage::url('uploads/logo/'));
    $languages = App\Models\Utility::languages();
    $setting = App\Models\Utility::settings();
    App\Models\Utility::setCaptchaConfig();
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

@section('language-bar')
    <div class="lang-dropdown-only-desk">
        <li class="dropdown dash-h-item drp-language">
            <a class="dash-head-link dropdown-toggle btn" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="drp-text"> {{ ucFirst($languages[$lang]) }}
                </span>
            </a>
            <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                @foreach ($languages as $code => $language)
                    <a href="{{ route('register', [$ref, $code]) }}" tabindex="0"
                        class="dropdown-item {{ $code == $lang ? 'active' : '' }}">
                        <span>{{ ucFirst($language) }}</span>
                    </a>
                @endforeach
            </div>
        </li>
    </div>
@endsection

@section('content')
    <div class="card-body">
        <form method="POST" action="{{ route('register', ['plan' => $plan]) }}" class="needs-validation" validate="">
            @csrf

            @if (session('status'))
                <div class="mb-4 font-medium text-lg text-green-600 text-danger">
                    {{ __('Email SMTP settings does not configured so please contact to your site admin.') }}
                </div>
            @endif

            <div>
                <h2 class="mb-3 f-w-600">{{ __('Register') }}</h2>
                {{-- <p>{{ __('Sign in by entering the information below?') }}</p> --}}
            </div>
            <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="" id="form-data">
                @csrf
                <div class="custom-login-form">
                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('Full Name') }}</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}"  autocomplete="name" required
                            placeholder="{{ __('Enter Your Name') }}">
                        @error('name')
                            <span class="error invalid-name text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('Email') }}</label>
                        <input id="email" type="email" class="form-control  @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required
                            placeholder="{{ __('Enter Your Email') }}">
                        @error('email')
                            <span class="error invalid-email text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">{{ __('Password') }}</label>
                        <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" autocomplete="new-password" placeholder="{{ __('Enter Your Password') }}"
                            required>
                        @error('password')
                            <span class="error invalid-password text-danger" role="alert">
                                <strong> {{ $message }} </strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="form-label">{{ __('Confirm Password') }}</label>
                        <input type="password" id="password_confirmation"
                            class="form-control @error('password_confirmation') @enderror" name="password_confirmation"
                            autocomplete="new-password" placeholder="{{ __('Confirm Your Password') }}" required>
                        @error('password_confirmation')
                            <span class="error invalid-password text-danger" role="alert">
                                <strong> {{ $message }} </strong>
                            </span>
                        @enderror
                    </div>
                </div>


                {{-- for checkbox and sentence --}}
                @if (count($keyArray) > 0)
                    <div class="form-check custom-checkbox">
                        <input type="checkbox"
                            class="form-check-input @error('terms_condition_check') is-invalid @enderror"
                            id="termsCheckbox" name="terms_condition_check" required>
                        <input type="hidden" name="terms_condition" id="terms_condition" value="off" >

                        <label class="text-sm" for="terms_condition_check">{{ __('I agree to the ') }}
                            @foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value)
                                @if (in_array($value->menubar_page_name, ['Terms and Conditions']) && isset($value->template_name))
                                    <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}"
                                        target="_blank">{{ $value->menubar_page_name }}</a>
                                @endif
                            @endforeach
                            @if (count($keyArray) == 2)
                                {{ __('and the ') }}
                            @endif
                            @foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value)
                                @if (in_array($value->menubar_page_name, ['Privacy Policy']) && isset($value->template_name))
                                    <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}"
                                        target="_blank">{{ $value->menubar_page_name }}</a>
                                @endif
                            @endforeach
                        </label>
                    </div>
                    @error('terms_condition_check')
                        <span class="error invalid-terms_condition_check text-danger" role="alert">
                            <strong>{{ __('Please check this box if you want to proceed.') }}</strong>
                        </span>
                    @enderror
                @endif



                @if ($setting['recaptcha_module'] == 'yes')
                    <div class="form-group col-lg-12 col-md-12 mt-3">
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

                    </div>
                @endif

                <div class="d-grid">
                    <input type="hidden" name="ref_code" value="{{ $ref }}">
                    <button class="btn btn-primary mt-2">
                        {{ __('Register') }}
                    </button>
                </div>
                @if (Utility::getValByName('signup_button') == 'on')
                    <p class="my-4 text-center"> {{ __('Already have an account?') }} <a
                            href="{{ route('login', $lang) }}" tabindex="0">
                            {{ __('Login') }}</a></p>
                @endif
            </form>
    </div>
@endsection

@push('custom-scripts')
    {{-- @if ($setting['recaptcha_module'] == 'yes')
        {!! NoCaptcha::renderJs() !!}
    @endif --}}


@endpush
