@extends('layouts.admin')

@section('page-title')
    {{$contract->subject}}
@endsection

@push('css-page')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
@endpush

@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })

        $(document).ready(function() {
            $('.summernote').summernote({
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough']],
                    ['list', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'unlink']],
                ],
                height: 250,
            });
        });
    </script>
    <script src="{{ asset('custom/libs/dropzonejs/min/dropzone.min.js')}}"></script>
@endpush

@section('page-title')
    {{ __('Lead Detail') }}
@endsection

@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0"></h5>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item" aria-current="page"><a href="{{route('contracts.index')}}">{{__('Contract')}}</a></li>
    <li class="breadcrumb-item active" aria-current="page"></li>{{__('Contract Detail')}}
@endsection

@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp

@section('action-button')
<div class="col-md-6 text-end">
    @if ((\Auth::user()->type == 'company' || \Auth::user()->type == 'client') && (isset($chatgpt_setting['chatgpt_key'])))
        <a href="#" class="btn btn-primary btn-sm btn-icon me-1 " data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['contract_details']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Contract Data') }}">
           <i class="fas fa-robot " style="width:130px;"><span class="ms-1">{{ __('Generate With AI') }}</span></i>
        </a>
    @endif

    @if(\Auth::user()->type=='company' || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
        <a href="{{route('send.mail.contract',$contract->id)}}" class="btn btn-sm btn-primary btn-icon me-1" data-bs-toggle="tooltip" data-bs-original-title="{{__('Send Email')}}">
            <i class="ti ti-mail text-white"></i>
        </a>
    @endif
    @if((\Auth::user()->type=='company') || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
        <a href="#" class="btn btn-sm btn-primary btn-icon me-1" data-url="{{ route('contracts.copy',$contract->id) }}" data-ajax-popup="true" data-title="{{__('Duplicate Contract')}}" data-size="lg" title="{{__('Duplicate')}}" data-bs-toggle="tooltip" data-bs-placement="top">
            <i class="ti ti-files"></i>
        </a>
    @endif
    @if((\Auth::user()->type=='company' || \Auth::user()->type=='client') || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client' || $contract->status == 'accept'))
        <a href="{{route('contract.download.pdf',\Crypt::encrypt($contract->id))}}" class="btn btn-sm btn-primary btn-icon me-1" data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Download')}}" target="_blanks"><i class="ti ti-download"></i></a>
    @endif
    @if((\Auth::user()->type=='company' || \Auth::user()->type=='client') || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
        <a href="{{route('get.contract',$contract->id)}}" target="_blank" class="btn btn-sm btn-primary btn-icon me-1" title="{{__('Preview')}}" data-bs-toggle="tooltip" data-bs-placement="top">
            <i class="ti ti-eye"></i>
        </a>
    @endif
    {{-- @if(((\Auth::user()->type =='company') && ($contract->company_signature == '')||(\Auth::user()->type =='client') && ($contract->client_signature == ''))&&($contract->status=='accept')) --}}
    @if((\Auth::user()->type == 'company' && $contract->company_signature == '') || (\Auth::user()->type == 'client' && ($contract->status == 'accept' && $contract->client_signature == '')) || ((\Auth::user()->type != 'company' && \Auth::user()->type != 'client') && ($contract->company_signature == '')))
        <a href="#" class="btn btn-sm btn-primary btn-icon" data-url="{{ route('signature',$contract->id) }}" data-ajax-popup="true" data-title="{{__('Create Signature')}}" data-size="md" title="{{__('Signature')}}" data-bs-toggle="tooltip" data-bs-placement="top">
            <i class="ti ti-writing-sign"></i>
        </a>
    @endif

    @if(\Auth::user()->type == 'client')
    @php
    $status = App\Models\Contracts::status();
    @endphp
        <ul class="list-unstyled mb-0 ms-1 m-1 drp-languages">
            <li class="dropdown dash-h-item drp-language">
                <a class="dash-head-link dropdown-toggle arrow-none me-0 ms-0 p-2 rounded-1" data-bs-toggle="dropdown" href="#"
                    role="button" aria-haspopup="false" aria-expanded="false">
                    <span class="drp-text hide-mob">
                        <i class=" drp-arrow nocolor hide-mob">{{ ucfirst($contract->status) }}<span class="ti ti-chevron-down"></span></i>
                </a>
                <div class="dropdown-menu dash-h-dropdown">
                    @foreach ($status as $k => $status)
                        <a class="dropdown-item status" data-id="{{ $k }}"
                            data-url="{{ route('contract.status', $contract->id) }}"
                            href="#">{{ ucfirst($status) }}</a>
                    @endforeach
                </div>
            </li>
        </ul>
    @endif
</div>
@endsection

@section('content')
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top" style="top:30px">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            <a href="#general" class="list-group-item list-group-item-action border-0">{{ __('General') }} <div
                                class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            <a href="#attachments" class="list-group-item list-group-item-action border-0">{{ __('Attachment') }} <div
                                class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            <a href="#comment" class="list-group-item list-group-item-action border-0">{{ __('Comment') }} <div
                                class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            <a href="#notes" class="list-group-item list-group-item-action border-0">{{ __('Notes') }} <div
                                class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9">
                    <div id="general">
                        <div class="row">
                            <div class="col-xl-7">
                                <div class="row">
                                    <div class="col-lg-4 col-6">
                                        <div class="card">
                                            <div class="card-body" style="min-height: 205px;">
                                                <div class="theme-avtar bg-primary">
                                                    <i class="ti ti-user-plus"></i>
                                                </div>
                                                <h6 class="mb-3 mt-4">{{ __('Attachment') }}</h6>
                                                    <h3 class="mb-0">{{count($contract->files)}}</h3>
                                                <h3 class="mb-0"></h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6">
                                        <div class="card">
                                            <div class="card-body" style="min-height: 205px;">
                                                <div class="theme-avtar bg-info">
                                                    <i class="ti ti-click"></i>
                                                </div>
                                                <h6 class="mb-3 mt-4">{{ __('Comment') }}</h6>
                                                <h3 class="mb-0">{{count($contract->comment)}}</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6">
                                        <div class="card">
                                            <div class="card-body" style="min-height: 205px;">
                                                <div class="theme-avtar bg-warning">
                                                    <i class="ti ti-file"></i>
                                                </div>
                                                <h6 class="mb-3 mt-4 ">{{ __('Notes') }}</h6>
                                                <h3 class="mb-0">{{count($contract->note)}}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-5">
                                <div class="card report_card total_amount_card">
                                    <div class="card-body pt-0">
                                        <address class="mb-0 text-sm">
                                            <div class="row mt-4 align-items-center">
                                                <!-- Client Name -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Name') }}</div>
                                                <div class="col-sm-8 text-sm"> {{ $contract->clients ? $contract->clients->name : '' }}</div>

                                                <!-- Project Name -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Project') }}</div>
                                                <div class="col-sm-8 text-sm">{{ $contract->projectss ? $contract->projectss->name : '' }}</div>

                                                <!-- Subject -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Subject') }}</div>
                                                <div class="col-sm-8 text-sm"> {{ $contract->subject }}</div>

                                                <!-- Value -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Value') }}</div>
                                                <div class="col-sm-8 text-sm"> {{ Auth::user()->priceFormat($contract->value) }}</div>

                                                <!-- Contract Type Name -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Type') }}</div>
                                                <div class="col-sm-8 text-sm">{{ $contract->contract_type ? $contract->contract_type->name : '' }}</div>

                                                <!-- Start Date -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('Start Date') }}</div>
                                                <div class="col-sm-8 text-sm">{{ Auth::user()->dateFormat($contract->start_date) }}</div>

                                                <!-- End Date -->
                                                <div class="col-sm-4 h6 text-sm">{{ __('End Date') }}</div>
                                                <div class="col-sm-8 text-sm">{{ Auth::user()->dateFormat($contract->end_date) }}</div>
                                            </div>
                                        </address>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">{{ __('Description ') }}</h5>
                            </div>
                            <div class="card-body p-3">
                                {{ Form::open(['route' => ['contract.contract_description.store', $contract->id]]) }}
                                <div class="col-md-12">
                                    <div class="form-group mt-3">
                                        <textarea class="tox-target summernote" name="contract_description"  id="contract_description" rows="8">{!! $contract->contract_description !!}</textarea>
                                    </div>
                                </div>
                                @if(\Auth::user()->type == "company" || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
                                <div class="col-md-12 text-end">
                                        <div class="form-group mt-3 me-3">
                                        {{ Form::submit(__('Add'), ['class' => 'btn  btn-primary']) }}
                                        </div>
                                    </div>
                                    {{ Form::close() }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div id="attachments">
                        <div class="row ">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{__('Attachments')}}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class=" ">
                                            @if($contract->status == 'accept' || \Auth::user()->type == 'company' || (\Auth::user()->type != 'client' && \Auth::user()->type != 'company'))
                                                <div class="col-md-12 dropzone browse-file" id="my-dropzone"></div>
                                            @endif
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <div class="list-group list-group-flush mb-0" id="attachments">
                                                @foreach($contract->files as $file)
                                                    <div class="card mb-3 border shadow-none">
                                                        <div class="px-3 py-3">
                                                            <div class="row align-items-center">
                                                                <div class="col">
                                                                    <h6 class="text-sm mb-0">
                                                                        <a href="#!">{{ $file->files }}</a>
                                                                    </h6>
                                                                    <p class="card-text small text-muted">
                                                                        {{ number_format(\File::size(storage_path('contract_attechment/' . $file->files)) / 1048576, 2) . ' ' . __('MB') }}
                                                                    </p>
                                                                </div>
                                                                @php
                                                                    $attachments=\App\Models\Utility::get_file('contract_attechment');
                                                                @endphp
                                                                <div class="action-btn p-0 m-0 me-2">
                                                                    <a href="{{ $attachments . '/' . $file->files }}"
                                                                        class="btn btn-sm bg-warning btn-icon"
                                                                        download="" data-bs-toggle="tooltip" title="Download">
                                                                    <span class="text-white"><i class="ti ti-download"></i></span>
                                                                    </a>
                                                                </div>

                                                                <div class="action-btn m-0 p-0 mx-1">
                                                                    @if(((\Auth::user()->id == $file->user_id) || (\Auth::user()->type == 'company')) || (\Auth::user()->type != 'client'))
                                                                    <form action=""></form>
                                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['contracts.file.delete', $file->id,$contract->id], 'id' => 'delete-form-' . $file->id]) !!}
                                                                    <a href="#" class="btn btn-sm bg-danger btn-icon bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$file->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                                        {!! Form::close() !!}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="comment" role="tabpanel" aria-labelledby="pills-comments-tab">
                        <div class="row pt-2">
                            <div class="col-12">
                                <div class="card">
                                        <div id="comment">
                                        <div class="card-header">
                                            <h5>{{__('Comments')}}</h5>
                                        </div>
                                        <div class="card-footer">
                                            @if( $contract->status == 'accept' || \Auth::user()->type == 'company' || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
                                            <div class="col-12 d-flex">
                                                <div class="form-group mb-0 form-send w-100">
                                                    <form method="post" class="card-comment-box" id="form-comment" data-action="{{route('comment_store.store',$contract->id)}}">
                                                        <input type="hidden" id="formCommentUrl" value="{{route('comment_store.store',$contract->id)}}">
                                                        <textarea rows="1" id="formComment" class="form-control" name="comment" data-toggle="autosize" placeholder="Add a comment..." spellcheck="false"></textarea><grammarly-extension data-grammarly-shadow-root="true" style="position: absolute; top: 0px; left: 0px; pointer-events: none; z-index: 1;" class="cGcvT"></grammarly-extension><grammarly-extension data-grammarly-shadow-root="true" style="mix-blend-mode: darken; position: absolute; top: 0px; left: 0px; pointer-events: none; z-index: 1;" class="cGcvT"></grammarly-extension>
                                                    </form>
                                                </div>
                                                <button id="comment_submit" class="btn btn-send"><i class="f-16 text-primary ti ti-brand-telegram">
                                                    </i>
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="list-group list-group-flush mb-0" id="comments">
                                        @foreach($contract->comment as $comment)
                                        @php
                                            $user = \App\Models\User::find($comment->user_id);
                                            $logo = \App\Models\Utility::get_file('avatars/');
                                        @endphp
                                            <div class="list-group-item ">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <a href="{{ !empty($contract->client->avatar) ? asset(Storage::url('avatars')) . '/' . $contract->client->avatar : asset(Storage::url('avatars')) . '/avatar.png' }}" target="_blank">
                                                            <img class="rounded border-2 border border-primary"  style="width: 40px; height:40px;" src="{{ !empty($user->avatar) ? asset(Storage::url('productimages/')) . '/' . $user->avatar : asset(Storage::url('avatars/')) . 'avatar.png' }}">
                                                        </a>
                                                    </div>
                                                    <div class="col ml-n2">
                                                        <p class="d-block h6 text-sm font-weight-light mb-0 text-break">{{ $comment->comment }}</p>
                                                        <small class="d-block">{{$comment->created_at->diffForHumans()}}</small>
                                                    </div>
                                                    @if(((\Auth::user()->id == $comment->user_id) || (\Auth::user()->type == 'company') || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client')))
                                                        <div class="col-auto">
                                                            <a href="#" class="btn btn-sm btn-danger btn-icon bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$comment->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>

                                                            {!! Form::open(['method' => 'GET', 'route' => ['comment_store.destroy', $comment->id], 'id' => 'delete-form-' . $comment->id]) !!}
                                                            {!! Form::close() !!}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="notes" role="tabpanel" aria-labelledby="pills-comments-tab">
                        <div class="row pt-2">
                            <div class="col-12">
                                <div id="notes">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>{{__('Notes')}}</h5>
                                        </div>
                                        <div class="card-body">
                                            @if($contract->status == 'accept' || \Auth::user()->type == "company" || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
                                            {{ Form::open(['route' => ['note_store.store', $contract->id]]) }}
                                                <div class="form-group">
                                                    <textarea class="tox-target summernotes" style="width:100%" name="note"  id="summernote"></textarea>
                                                </div>
                                                <div class="col-md-12 text-end mb-0">
                                                    {{ Form::submit(__('Add'), ['class' => 'btn  btn-primary']) }}
                                                </div>
                                                {{ Form::close() }}
                                            @endif
                                            <div class="">
                                                <div class="list-group list-group-flush mb-0" id="comments">
                                                    @foreach($contract->note as $note)
                                                    @php
                                                        $user = \App\Models\User::find($note->user_id);
                                                        $logo = \App\Models\Utility::get_file('avatars/');
                                                    @endphp
                                                    <div class="list-group-item ">
                                                        <div class="row align-items-center">
                                                            <div class="col-auto">
                                                                <a href="{{ !empty($contract->client->avatar) ? asset(Storage::url('avatars')) . '/' . $contract->client->avatar : asset(Storage::url('avatars')) . '/avatar.png' }}" target="_blank">
                                                                    <img class="rounded border-2 border border-primary"  style="width: 40px; height:40px;" src="{{ !empty($user->avatar) ? asset(Storage::url('productimages/')) . '/' . $user->avatar : asset(Storage::url('avatars/')) . 'avatar.png' }}">
                                                                </a>
                                                            </div>
                                                            <div class="col ml-n2">
                                                                <p class="d-block h6 text-sm font-weight-light mb-0 text-break">{{ $note->notes }}</p>
                                                                <small class="d-block">{{$note->created_at->diffForHumans()}}</small>
                                                            </div>
                                                            @if($contract->status == 'accept' || \Auth::user()->type == "company" || (\Auth::user()->type != 'company' && \Auth::user()->type != 'client'))
                                                            <div class="col-auto">
                                                                <a href="#" class="btn btn-sm btn-danger btn-icon bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$comment->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>

                                                                {!! Form::open(['method' => 'GET', 'route' => ['note_store.destroy', $note->id], 'id' => 'delete-form-' . $note->id]) !!}
                                                                {!! Form::close() !!}
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @endforeach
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
@endsection

@push('script-page')
<script>
    Dropzone.autoDiscover = false;

    var myDropzone = new Dropzone("#my-dropzone", {
        maxFiles: 20, // Max number of files
        maxFilesize: 209, // Max filesize in MB (209715200 bytes = 200 MB)
        parallelUploads: 1,
        url: "{{route('contracts.file.upload',[$contract->id])}}", // Your upload route
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') // Add CSRF token for security
        },
        success: function (file, response) {
            if (response.is_success) {
                dropzoneBtn(file, response); // Add buttons for actions
                location.reload(); // Reload after successful upload
            } else {
                myDropzone.removeFile(file);
                show_toastr('{{__("Error")}}', response.error, 'error');
            }
        },
        error: function (file, response) {
            myDropzone.removeFile(file);
            show_toastr('{{__("Error")}}', response.error || "Upload failed", 'error');
        }
    });

    myDropzone.on("sending", function (file, xhr, formData) {
        formData.append("contract_id", {{$contract->id}}); // Pass contract ID in the request
    });

    function dropzoneBtn(file, response) {
    var previewContainer = file.previewElement;

    // Download button
    var download = document.createElement('a');
    download.href = response.download;
    download.className = "btn btn-primary mx-1 mt-1 btn-sm";
    download.title = "{{__('Download')}}";
    download.innerHTML = "<i class='fas fa-download'></i>";
    previewContainer.appendChild(download);

    // Delete button
    var del = document.createElement('a');
    del.href = response.delete;
    del.className = "btn btn-danger mx-1 mt-1 btn-sm";
    del.title = "{{__('Delete')}}";
    del.innerHTML = "<i class='ti ti-trash'></i>";
    del.addEventListener("click", function (e) {
        e.preventDefault();
        if (confirm("{{__('Are you sure?')}}")) {
            $.ajax({
                url: del.href,
                type: 'DELETE',
                data: {_token: $('meta[name="csrf-token"]').attr('content')},
                success: function (response) {
                    if (response.is_success) {
                        $(file.previewElement).remove();
                    } else {
                        show_toastr('{{__("Error")}}', response.error, 'error');
                    }
                },
                error: function () {
                    show_toastr('{{__("Error")}}', '{{__("Something went wrong")}}', 'error');
                }
            });
        }
    });
    previewContainer.appendChild(del);
}
</script>

<script>
    $(document).on('click', '#comment_submit', function (e)
    {
        var curr = $(this);
        var comment = $('#formComment').val();
        var actionUrl = $('#formCommentUrl').val();
        if (comment != '') {
            $.ajax({
                url: actionUrl,
                data: {comment: comment, "_token": "{{ csrf_token() }}",},
                type: 'POST',
                success: function (data) {

                    show_toastr('{{__("Success")}}', 'Comment Added Successfully!', 'success');
                    setTimeout(function () {
                        location.reload();
                    }, 500)

                    data = JSON.parse(data);
                    console.log(data);
                    var html = "<div class='list-group-item px-0'>" +
                        "                    <div class='row align-items-center'>" +
                        "                        <div class='col-auto'>" +
                        "                            <a href='#' class='avatar avatar-sm rounded-circle ms-2'>" +
                        "                                <img src="+data.default_img+" alt='' class='avatar-sm rounded-circle'>" +
                        "                            </a>" +
                        "                        </div>" +
                        "                        <div class='col ml-n2'>" +
                        "                            <p class='d-block h6 text-sm font-weight-light mb-0 text-break'>" + data.comment + "</p>" +
                        "                            <small class='d-block'>"+data.current_time+"</small>" +
                        "                        </div>" +
                        "                        <div class='action-btn bg-danger me-4'><div class='col-auto'><a href='#' class='mx-3 btn btn-sm  align-items-center delete-comment' data-url='" + data.deleteUrl + "'><i class='ti ti-trash text-white'></i></a></div></div>" +
                        "                    </div>" +
                        "                </div>";

                    $("#comments").prepend(html);
                    $("#form-comment textarea[name='comment']").val('');
                    load_task(curr.closest('.task-id').attr('id'));
                    show_toastr('is_success', 'Comment Added Successfully!');
                },
                error: function (data) {
                    show_toastr('error', 'Some Thing Is Wrong!');
                }
            });
        } else {
            show_toastr('error', 'Please write comment!');
        }
    });

    $(document).on("click", ".delete-comment", function () {
        var btn = $(this);

        $.ajax({
            url: $(this).attr('data-url'),
            type: 'DELETE',
            dataType: 'JSON',
            data: {comment: comment, "_token": "{{ csrf_token() }}",},
            success: function (data) {
                load_task(btn.closest('.task-id').attr('id'));
                show_toastr('success', 'Comment Deleted Successfully!');
                btn.closest('.list-group-item').remove();
            },
            error: function (data) {
                data = data.responseJSON;
                if (data.message) {
                    show_toastr('error', data.message);
                } else {
                    show_toastr('error', 'Some Thing Is Wrong!');
                }
            }
        });
    });
</script>

<script>
    $(document).on("click", ".status", function() {
        var status = $(this).attr('data-id');
        var url = $(this).attr('data-url');
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                "status": status,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                show_toastr('{{__("Success")}}', 'Status Update Successfully!', 'success');
                location.reload();
            }
        });
    });
</script>
@endpush

