@extends('layouts.auth')

@php
    $logo = asset(Storage::url('uploads/logo/'));

    if (empty($lang)) {
        $lang = Utility::getValByName('default_language');
    }

    $languages = App\Models\Utility::languages();

@endphp
@section('title')
    {{ __('Reset Password') }}
@endsection

@section('content')
    {{-- <div class="card">
        <div class="row align-items-center text-start">
            <div class="col-xl-6">
                <div class="card-body">
                    <div class="">
                        <h2 class="mb-3 f-w-600">{{__('Reset Password')}}</h2>
                        @if (session('status'))
                            <div class="alert alert-primary">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('new.password.store') }}" id="form_data">
                        @csrf
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">
                        <div class="">
                            <div class="form-group mb-3">
                                <label for="email" class="form-label">{{ __('Email') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                <span class="error invalid-email text-danger" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" value="{{ old('password') }}" required autocomplete="password" autofocus>
                                @error('password')
                                <span class="error invalid-password text-danger" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" value="{{ old('password') }}" required autocomplete="password" autofocus>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-submit btn-block mt-2">{{ __('Reset Password') }}</button>
                            </div>
                            <p class="my-4 text-center">{{__('Back to ')}}
                                <a href="{{route('login',$lang)}}" class="my-4 ">{{ __('Login') }}</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-xl-6 img-card-side">
                <div class="auth-img-content">
                    <img src="{{ asset('assets/images/auth/img-auth-3.svg') }}" alt="" class="img-fluid">
                    <h3 class="text-white mb-4 mt-5">{{ __('“Attention is the new currency”') }}</h3>
                    <p class="text-white">{{ __('The more effortless the writing looks, the more effort the writer actually put into the process.')}}</p>
                </div>
            </div>
        </div>
    </div> --}}


    <div class="card-body">
        <div>
            <h2 class="mb-3 f-w-600">{{ __('Reset') }} {{ __('Password') }}</h2>
        </div>
        <form method="POST" action="{{ route('new.password.store') }}" id="form-data">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="custom-login-form">
                <div class="form-group mb-3">
                    <label class="form-label" for="email">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        id="email" value="{{ old('email') }}" autocomplete="email" autofocus required>
                    @error('email')
                        <span class="error invalid-email text-danger" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{{ __('Password') }}</label>
                    <input type="password" class="form-control @error('email') is-invalid @enderror" name="password"
                        id="password" value="{{ old('password') }}" autocomplete="password" autofocus required>
                    @error('password')
                        <span class="error invalid-password invalid-feedback text-danger" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <input type="password" id="password-confirm" class="form-control" name="password_confirmation"
                        value="{{ old('password') }}" autocomplete="password" autofocus required>
                    @error('password-confirmation')
                        <span class="error invalid-password invalid-feedback text-danger" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-block btn-submit mt-2">
                        {{ __('Reset Password') }}
                    </button>
                </div>
                @if (Utility::getValByName('signup_button') == 'on')
                    <p class="my-4 text-center"> {{ __('Back to ') }} <a href="{{ route('login', $lang) }}"
                            tabindex="0">
                            {{ __('Login') }}</a></p>
                @endif
            </div>
        </form>
    </div>
@endsection
