@extends('layouts.auth')

@section('title')
    {{ __('Forgot Password') }}
@endsection

@php
    $logo = asset(Storage::url('uploads/logo/'));
    $languages = App\Models\Utility::languages();
@endphp

@push('custom-scripts')
    @if (env('RECAPTCHA_MODULE') == 'yes')
        {!! NoCaptcha::renderJs() !!}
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
                    <a href="{{ url('/forgot/password', $code) }}" tabindex="0"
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
        <div>
            <h2 class="mb-3 f-w-600">{{ __('Forgot') }} {{ __('Password') }}</h2>
            @if (session('status'))
                <div class="alert alert-primary">
                    {{ session('status') }}
                </div>
            @endif
        </div>
        <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate="" id="form-data">
            @csrf
            <div class="custom-login-form">
                <div class="form-group mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" />
                </div>
                @error('email')
                    <span class="error invalid-email text-danger" role="alert">
                        <small>{{ $message }}</small>
                    </span>
                @enderror

                @if (env('RECAPTCHA_MODULE') == 'yes')
                    <div class="form-group col-lg-12 col-md-12 mt-3">
                        {!! NoCaptcha::display() !!}
                        @error('g-recaptcha-response')
                            <span class="error small text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                @endif

                <div class="d-grid">
                    <button class="btn btn-primary mt-2">
                        {{ __('Send Password Reset Link') }}
                    </button>
                </div>
                @if (Utility::getValByName('signup_button') == 'on')
                    <p class="my-4 text-center"> <a href="{{ route('login', $lang) }}" tabindex="0">
                            {{ __('Back to Login') }}</a></p>
                @endif
            </div>
        </form>
    </div>
@endsection

@push('custom-scripts')
    @if (env('RECAPTCHA_MODULE') == 'yes')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush
