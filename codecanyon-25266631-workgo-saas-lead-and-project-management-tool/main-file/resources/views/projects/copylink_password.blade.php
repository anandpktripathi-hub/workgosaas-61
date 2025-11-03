@extends('layouts.auth')

@php
    $result = json_decode($project->copylinksetting);
    $logo_path = \App\Models\Utility::get_file('/');
    $color = isset($settings['theme_color']) ? $settings['theme_color'] : 'theme-3';
    $layout_setting = App\Models\Utility::getLayoutsSetting();
    $GetLogo = App\Models\Utility::GetLogo();
    $setting = App\Models\Utility::settings();
    $lang = $setting['default_language'];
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
    $logo = asset(Storage::url('uploads/logo/'));
@endphp

@section('title')
    {{ __('Shared Project') }}
@endsection

@section('content')
    <div class="card-body">
        <div>
            <div class="form-group mb-3">
                <h2 class="h3">{{ __('Password required') }}</h2>
                <h6>{{ __('This document is password-protected. Please enter a password.') }}</h6>
            </div>
            <span class="clearfix"></span>
            <form method="POST" action="{{ route('copy.project', \Illuminate\Support\Facades\Crypt::encrypt($project->id)) }}">
                @csrf

                <div class="form-group mb-2">
                    <label class="form-control-label">{{ __('Password') }}</label>
                    <div class="input-group input-group-merge">
                    <input id="passInput" type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                        required autocomplete="new-password">
                        <div class="input-group-append">
                            <span class="input-group-text" id="showPass">
                                <a href="#" data-toggle="password-text" data-target="#passInput">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </span>
                        </div>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-sm btn-primary btn-icon rounded-pill">
                        <span class="btn-inner--text">{{ __('Save') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
