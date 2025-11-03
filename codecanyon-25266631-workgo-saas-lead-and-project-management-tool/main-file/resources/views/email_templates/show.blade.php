@extends('layouts.admin')

@section('page-title')
    {{ __('Email Templates') }}
@endsection

@push('css-page')
    <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}">
@endpush

@push('script-page')
    <script src="{{ asset('custom/libs/summernote/summernote-bs4.js') }}"></script>
    <script>
        $('.summernote').summernote({
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough']],
                ['list', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'unlink']],
            ],
            height: 300,
        });
    </script>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Email Templates') }}</li>
    {{-- <li class="breadcrumb-item active" aria-current="page">{{$emailTemplate->name}}</li> --}}
@endsection

@php
    $chatgpt_key = Utility::settings();
@endphp

@section('content')
<div class="row invoice-row">
    <div class="col-md-4 col-12">
        <div class="card mb-0 h-100">
            <div class="card-header card-body">
                <h5></h5>
                {{ Form::model($emailTemplate, ['route' => ['email_template.update', $emailTemplate->id], 'method' => 'PUT']) }}
                <div class="row">
                    <div class="form-group col-md-12">
                        {{ Form::label('name', __('Name'), ['class' => 'form-label text-dark']) }}
                        {{ Form::text('name', null, ['class' => 'form-control font-style', 'disabled' => 'disabled']) }}
                    </div>
                    <div class="form-group col-md-12">
                        {{ Form::label('from', __('From'), ['class' => 'form-label text-dark']) }}
                        {{ Form::text('from', null, ['class' => 'form-control font-style', 'required' => 'required', 'placeholder' => __('Enter From Name')]) }}
                    </div>
                    {{ Form::hidden('lang', $currEmailTempLang->lang, ['class' => '']) }}
                    <div class="col-12">
                        <input type="submit" value="{{ __('Save') }}"
                            class="btn btn-print-invoice  btn-primary">
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
    <div class="col-md-8 col-12">
        <div class="card mb-0 h-100">
            <div class="card-header card-body">
                <h5></h5>
                <div class="row text-xs">
                    @if ($emailTemplate->name == 'Project Assigned')
                        <div class="row">
                            {{-- <h6 class="font-weight-bold">{{__('Project')}}</h6> --}}
                            <p class="col-4">{{ __('Project Name') }} : <span
                                    class="pull-right text-primary">{project_name}</span></p>
                            <p class="col-4">{{ __('Project Label') }} : <span
                                    class="pull-right text-primary">{project_label}</span></p>
                            <p class="col-4">{{ __('Project Status') }} : <span
                                    class="pull-right text-primary">{project_status}</span></p>
                        </div>
                    @endif

                    @if ($emailTemplate->name == 'Task Created' || $emailTemplate->name == 'Task Moved')
                        <div class="row">
                            {{-- <h6 class="font-weight-bold">{{__('Task')}}</h6> --}}
                            <p class="col-4">{{ __('Task Name') }} : <span
                                    class="pull-right text-primary">{task_name}</span></p>
                            <p class="col-4">{{ __('Task Priority') }} : <span
                                    class="pull-right text-primary">{task_priority}</span></p>
                            <p class="col-4">{{ __('Task Status') }} : <span
                                    class="pull-right text-primary">{task_status}</span></p>
                            <p class="col-4">{{ __('Task Old Stage') }} : <span
                                    class="pull-right text-primary">{task_old_stage}</span></p>
                            <p class="col-4">{{ __('Task New Stage') }} : <span
                                    class="pull-right text-primary">{task_new_stage}</span></p>
                        </div>
                    @endif

                    @if ($emailTemplate->name == 'Estimation Assigned')
                        <div class="row">
                            {{-- <h6 class="font-weight-bold">{{__('Estimation')}}</h6> --}}
                            <p class="col-4">{{ __('Estimation Id') }} : <span
                                    class="pull-right text-primary">{estimation_name}</span></p>
                            <p class="col-4">{{ __('Estimation Client') }} : <span
                                    class="pull-right text-primary">{estimation_client}</span></p>
                            <p class="col-4">{{ __('Estimation Status') }} : <span
                                    class="pull-right text-primary">{estimation_status}</span></p>
                        </div>
                    @endif

                    @if ($emailTemplate->name == 'New Contract')
                        <div class="row">
                            {{-- <h6 class="font-weight-bold pb-3">{{__('Create Contract')}}</h6> --}}
                            <p class="col-4">{{ __('Contract Subject') }} : <span
                                    class="pull-right text-primary">{contract_subject}</span></p>
                            <p class="col-4">{{ __('Contract Client') }} : <span
                                    class="pull-right text-primary">{contract_client}</span></p>
                            <p class="col-4">{{ __('Contract Project') }} : <span
                                    class="pull-right text-primary">{contract_project}</span></p>
                            <p class="col-4">{{ __('Contract Start Date') }} : <span
                                    class="pull-right text-primary">{contract_start_date}</span></p>
                            <p class="col-4">{{ __('Contract End Date') }} : <span
                                    class="pull-right text-primary">{contract_end_date}</span></p>
                        </div>
                    @endif

                    <div class="row">
                        {{-- <h6 class="font-weight-bold">{{__('Other')}}</h6> --}}
                        <p class="col-4">{{ __('App Name') }} : <span
                                class="pull-right text-primary">{app_name}</span></p>
                        <p class="col-4">{{ __('Company Name') }} : <span
                                class="pull-right text-primary">{company_name}</span></p>
                        <p class="col-4">{{ __('App Url') }} : <span
                                class="pull-right text-primary">{app_url}</span></p>
                        <p class="col-4">{{ __('Email') }} : <span
                                class="pull-right text-primary">{email}</span></p>
                        <p class="col-4">{{ __('Password') }} : <span
                                class="pull-right text-primary">{password}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <h5></h5>
        <div class="row">
            <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                <div class="card sticky-top language-sidebar mb-0">
                    <div class="list-group list-group-flush" id="useradd-sidenav">
                        @foreach ($languages as $key => $lang)
                            <a class="list-group-item list-group-item-action border-0 {{ $currEmailTempLang->lang == $key ? 'active' : '' }}"
                                href="{{ route('manage.email.language', [$emailTemplate->id, $key]) }}">
                                {{ Str::ucfirst($lang) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-9 col-sm-9">
                <div class="card h-100 p-3">
                    {{ Form::model($currEmailTempLang, ['route' => ['store.email.language', $currEmailTempLang->parent_id], 'method' => 'POST']) }}
                    <div class="form-group col-12">
                        {{ Form::label('subject', __('Subject'), ['class' => 'form-label text-dark']) }}
                        {{ Form::text('subject', null, ['class' => 'form-control font-style', 'required' => 'required']) }}
                    </div>
                    <div class="form-group col-12">
                        {{Form::label('content',__('Email Message'),['class'=>'form-control-label text-dark mb-2'])}}
                        {{Form::textarea('content',$currEmailTempLang->content,array('class'=>'summernote','required'=>'required'))}}
                    </div>
                    <div class="col-md-12 mb-3">
                        {{ Form::hidden('lang', null) }}
                        <input type="submit" value="{{ __('Save') }}"
                            class="btn btn-print-invoice  btn-primary">
                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
