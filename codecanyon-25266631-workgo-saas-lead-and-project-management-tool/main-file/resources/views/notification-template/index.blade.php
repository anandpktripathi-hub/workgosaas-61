@extends('layouts.admin')

@section('page-title')
    {{ __('Notification Template') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Notification Template') }}</li>
@endsection

@push('pre-purpose-css-page')
    <link rel="stylesheet" href="{{ asset('css/summernote/summernote-bs4.css') }}">
@endpush
@push('css-page')
<style>
    .information-tab{
        background: #e2e2e28c;
        border-radius: 4px;
        overflow: hidden;
    }
    .information-tab li .nav-link
    {
        border-radius: 0 ;
    }
</style>
@endpush
@push('script-page')
    <script src="{{ asset('css/summernote/summernote-bs4.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/tinymce/tinymce.min.js') }}"></script>
    <script>
        if ($(".pc-tinymce-2").length) {
            tinymce.init({
                selector: '.pc-tinymce-2',
                height: "400",
                content_style: 'body { font-family: "Inter", sans-serif; }'
            });
        }
    </script>
@endpush

@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp

@section('action-button')
    <ul class="nav nav-pills nav-fill cust-nav information-tab w-100" id="pills-tab"
        role="tablist">
        @foreach ($types as $key => $value)
            <li class="nav-item" role="presentation">
                <a href="{{ route('notifications-templates.index', [$notification_template->id, Request::segment(3) ? Request::segment(3) : \Auth::user()->lang, $key]) }}"
                    class="nav-link {{ $type == $key ? 'text-white active' : '' }}"
                    type="button">{{ $value }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header card-body table-border-style">
                    <h5></h5>
                    <div class="table-responsive">
                        <table class="table datatable" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th scope="col" class="sort p-4" data-sort="name"> {{ __('Name') }}</th>
                                    @if (\Auth::user()->type == 'Owner')
                                        <th class="text-end">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($notification_templates as $notification_template)
                                    <tr>
                                        <td>{{ $notification_template->name }}</td>
                                        <td>
                                            @if (\Auth::user()->type == 'company')
                                                <div class="text-end">
                                                    <div class="dt-buttons">
                                                        <span>
                                                            <div class="action-btn">
                                                                <a href="{{ route('manage.notification.language', [$notification_template->id, \Auth::user()->lang]) }}"
                                                                    class="btn btn-sm bg-warning"
                                                                    data-bs-toggle="tooltip" data-bs-original-title="{{__('View')}}" title="">
                                                                    <span class="text-white"><i class="ti ti-eye"></i></span>
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
