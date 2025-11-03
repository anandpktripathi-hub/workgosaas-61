@extends('layouts.admin')
@push('css-page')
    <link rel="stylesheet" href="{{asset('custom/libs/dropzonejs/dropzone.css')}}">
@endpush
@php
    $logo = \App\Models\Utility::get_file('avatars/');
@endphp
@push('script-page')
    <script src="{{asset('custom/libs/dropzonejs/min/dropzone.min.js')}}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
    <script>
        // Update Project Status
        $(document).on("change", "#submit_status select[name=status]", function () {
            $('#submit_status').submit();
        });
    </script>
@endpush
@section('page-title')
    {{__('Project Detail')}}
@endsection
@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page"><a href="{{route('projects.index')}}">{{__('Project')}}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $project->name }}</li>
@endsection
@section('action-button')
        @if (\Auth::user()->type == 'company')
            <a href="#" data-url="{{ route('project.copy.setting', $project->id) }}" data-ajax-popup="true" data-title="{{__('Project Copy Setting')}}" data-size="md" data-bs-toggle="tooltip" data-bs-placement="top" class="btn btn-xs btn-primary btn-icon me-2" title="{{ __('Shared Project Setting') }}">
                <i class="ti ti-share"></i>
            </a>
        @endif
        @can('manage bug report')
            <a href="{{ route('task.bug',$project->id) }}" class="btn btn-xs btn-primary btn-icon-only width-auto me-2" data-toggle="{{ __('Bug Report') }}" title="{{__('Bug Report')}}" data-bs-toggle="tooltip">
                <span class="text-white">{{__('Bug Report')}}</span>
            </a>
        @endcan
        @can('manage task')
            @if(\Auth::user()->type!='client' || (\Auth::user()->type=='client' && in_array('show task',$perArr)))
                <a href="{{  route('project.taskboard',$project->id) }}" class="btn btn-xs btn-primary btn-icon-only width-auto me-2" title="{{__('Task Kanban')}}" data-toggle="{{ __('Task Kanban') }}" data-bs-toggle="tooltip">
                    <span class="text-white">{{__('Task Kanban')}}</span>
                </a>
            @endif
        @endcan
        @if(\Auth::user()->type!='client')
            <a href="{{ route('projecttime.tracker',$project->id) }}" class="btn btn-xs btn-primary btn-icon-only width-auto me-2" title="{{__('Tracker Detail')}}" data-toggle="{{ __('Tracker Detail') }}" data-bs-toggle="tooltip">
                <span class="text-white">{{__('Tracker Detail')}}</span>
            </a>
        @endif
        @can('edit project')
            <a href="#" class="btn btn-xs btn-primary btn-icon-only width-auto me-2" data-url="{{ route('projects.edit',$project->id) }}" data-ajax-popup="true" data-title="{{__('Edit Project')}}" data-toggle="{{ __('Edit Project') }}" title="{{__('Edit')}}" data-bs-toggle="tooltip" data-size="lg">
                <span class="text-white">{{__('Edit Project')}}</span>
            </a>
        @endcan
        @can('delete task')
            <a href="#" class="btn btn-xs btn-primary btn-icon-only width-auto bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$project->id}}" title="{{__('Delete')}}" data-toggle="{{ __('Delete') }}" data-bs-toggle="tooltip">
                <span class="text-white">{{__('Delete')}}</span>
            </a>
            {!! Form::open(['method' => 'DELETE', 'route' => ['projects.destroy', $project->id],'id'=>'delete-form-'.$project->id]) !!}
            {!! Form::close() !!}
        @endcan
@endsection

@section('content')
    @php
        // $permissions=$project->client_project_permission();
        $perArr=(!empty($permissions)? explode(',',$permissions->permissions):[]);
        $project_last_stage = ($project->project_last_stage($project->id))? $project->project_last_stage($project->id)->id:'';

        $total_task = $project->project_total_task($project->id);
        $completed_task=$project->project_complete_task($project->id,$project_last_stage);

        $percentage=0;
        if($total_task!=0){
            $percentage = intval(($completed_task / $total_task) * 100);
        }

        $label='';
        if($percentage<=15){
            $label='bg-danger badge p-2 px-3';
        }else if ($percentage > 15 && $percentage <= 33) {
            $label='bg-warning badge p-2 px-3';
        } else if ($percentage > 33 && $percentage <= 70) {
            $label='bg-primary badge p-2 px-3';
        } else {
            $label='bg-success badge p-2 px-3';
        }
    @endphp

    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card bg-primary">
                        <div class="card-body">
                            <div class="d-block d-sm-flex align-items-center justify-content-between">
                                <h4 class="text-white">{{$project->name}}
                                    @foreach($project_status as $key => $status)
                                        @if($key== $project->status)
                                            @if($status=='Completed')
                                                @php $status_color ='bg-light-success badge p-2 px-3' @endphp
                                            @elseif($status=='On Going')
                                                @php $status_color ='bg-light-primary badge p-2 px-3' @endphp
                                            @else
                                                @php $status_color ='bg-light-warning badge p-2 px-3' @endphp
                                            @endif
                                            <span class="badge p-2 px-3 {{$status_color}}">{{__($status)}}</span>
                                        @endif
                                    @endforeach
                                    @php
                                        $proj_label = $project->label();
                                    @endphp
                                    @if(!is_null($proj_label) && !empty($proj_label))
                                        <span class="badge p-2 px-3 bg-light-{{$proj_label->color}}">{{$proj_label->name}}</span>
                                    @endif
                                </h4>

                                <div class="row col-9">
                                    <div class="col-3">
                                        <span class="text-white text-sm mb-2 d-block">{{__('Progress')}} : {{$percentage}}%</span>
                                        <h5 class="text-white text-nowrap"  style="padding: 5px !important;">
                                            <div class="progress custom_progress">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="{{$percentage}}" aria-valuemin="0" aria-valuemax="100" style="width:{{$percentage}}%">
                                            </div>
                                        </div></h5>
                                    </div>
                                    <div class="col-3 px-5">
                                        <small class="text-white mb-2 d-block">{{__('Start Date')}}</small>
                                        <h5 class="text-white text-nowrap">{{ \Auth::user()->dateFormat($project->start_date)}}</h5>
                                    </div>
                                    <div class="col-3">
                                        <small class="text-white mb-2 d-block">{{__('Due Date')}}</small>
                                        <h5 class="text-white text-nowrap">{{ \Auth::user()->dateFormat($project->due_date)}}</h5>
                                    </div>
                                    <div class="col-3" style="">
                                        {{ Form::model($project, array('route' => array('projects.update.status', $project->id), 'method' => 'POST','id'=>'submit_status')) }}

                                        <div class="row">
                                            <div class="col-auto">
                                                <span class="text-white text-sm mb-2 d-block">{{__('Status')}}:</span>
                                            </div>
                                            <div class="col-auto">
                                                <h5 class="text-white text-nowrap">
                                                    <select class="daily-text btn btn-sm btn-light text-start" name="status" id="status">
                                                        @foreach($project_status as $key => $value)
                                                            <option value="{{ $key }}" {{ ($project->status == $key) ? 'selected' : '' }}>{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                </h5>
                                            </div>
                                        </div>
                                        {{ Form::close() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @php
                            $datetime1 = new DateTime($project->due_date);
                            $datetime2 = new DateTime(date('Y-m-d'));
                            $interval = $datetime1->diff($datetime2);
                            $days = $interval->format('%a')
                        @endphp
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-success">
                                                <i class="ti ti-building-bank"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Budget')}} </h6>
                                            <h6 class="mb-0">{{ \Auth::user()->priceFormat($project->price) }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-success bg-dark">
                                                <i class="ti ti-star"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Expense')}}</h6>
                                            <h6 class="mb-0">{{ \Auth::user()->priceFormat($project->project_expenses()) }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-warning">
                                                <i class="ti ti-clipboard"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Tasks')}}</h6>
                                            <h6 class="mb-0">{{$project->countTask()}}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-danger">
                                                <i class="ti ti-database"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Comments')}}</h6>
                                            <h6 class="mb-0">{{$project->countTaskComments()}}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-info">
                                                <i class="ti ti-users"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Members')}}</h6>
                                            <h6 class="mb-0">{{$project->project_user()->count()}}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col row">
                                            <div class="theme-avtar bg-secondary">
                                                <i class="ti ti-calendar"></i>
                                            </div>
                                        </div>
                                        <div class="col text-end">
                                            <h6 class="mb-3 text-sm text-muted">{{__('Days Left')}}</h6>
                                            <h6 class="mb-0">{{$days}}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="mb-0">{{__('Staff')}}</h5>
                                @can('invite user project')
                                    <div class="ms-2">
                                        <a href="#" data-url="{{ route('project.invite',$project->id) }}" data-ajax-popup="true" data-title="{{__('Add User')}}" title="{{__('Add Members')}}" data-size="md" data-bs-toggle="tooltip" data-bs-placement="top" class="btn btn-sm btn-primary btn-icon">
                                            <i class="ti ti-plus"></i>
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>

                    <div class="row mt-3 mx-3">
                        <div class="col-lg-3 col-5">
                            <div class="card">
                                @can('client permission project')
                                    <div class="card-header border-0 pb-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <div class="badge p-2 px-3 bg-primary">{{__('Client')}}</div>
                                            </h6>
                                            @if($project->client)  {{-- Check if the client exists --}}
                                                <a class="btn btn-sm bg-warning btn-icon"
                                                    href="#" data-url="{{ route('client.permission', [$project->id, $project->client->id]) }}" data-ajax-popup="true" data-title="{{ __('Client Permission') }}" data-size="md" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Client Permission') }}">
                                                    <i class="ti ti-lock text-white"></i>
                                                </a>
                                            @else
                                            @endif
                                        </div>
                                    </div>
                                @endcan
                                <div class="card-body text-center">
                                    <img alt="image" src="{{(!empty($project->client->avatar))?  asset(Storage::url('productimages/'.$project->client->avatar)) : asset(Storage::url('avatar/avatar.png')) }}" class="rounded border-2 border border-primary"  width="100" height="100" style="width: 120px; height:120px;">
                                    <h4 class="text-primary mt-2">{{(!empty($project->client)?$project->client->name:'')}}</h4>
                                    <small class="text-primary">{{(!empty($project->client)?$project->client->email:'')}}</small>
                                </div>
                            </div>
                        </div>
                        @foreach($project->project_user() as $userProject)
                            @php $user = $userProject->user; @endphp
                            @php $totalTask= $project->user_project_total_task($user->project_id,$user->user_id) @endphp
                            @php $completeTask= $project->user_project_comlete_task($user->project_id,$user->user_id,($project->project_last_stage())?$project->project_last_stage()->id:'' ) @endphp
                            <div class="col-lg-3 col-5">
                                <div class="card">
                                    @can('invite user project')
                                        <div class="card-header border-0 pb-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">
                                                    <div class="badge p-2 px-3 bg-primary">{{ucfirst($user->type)}}</div>
                                                </h6>
                                                <div class="action-btn">
                                                    <a class="btn btn-sm bg-danger btn-icon bs-pass-para" href="#"
                                                        data-confirm="{{ __('Are You Sure?') }}"
                                                        data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                        data-confirm-yes="delete-form-{{ $user->user_id }}"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="{{ __('Delete') }}">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </a>
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['project.remove.user', $project->id,$userProject->user_id], 'id' => 'delete-form-' . $user->user_id]) !!}
                                                    {!! Form::close() !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endcan
                                    <div class="card-body text-center">
                                        <img alt="user-image" class="rounded border-2 border border-primary"  width="100" height="100" src="{{(!empty($user->avatar)? asset(Storage::url('productimages/'.$user->avatar)) : asset(Storage::url('productimages/avatar.png')))}}" style="width: 120px; height:120px;">
                                        <h4 class="text-primary mt-2">{{$user->name}}</h4>
                                        <small class="text-primary">{{$user->email}}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    </div>
                </div>
                <div class="col-xxl-12">
                    <div class="card">
                    <div class="card-header">
                        <h5>{{__('Activity')}}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row timeline-wrapper">
                            @foreach($project->activities as $activity)
                                <div class="col-md-6 col-lg-4 col-xl-3">
                                    <h5 class="my-3">{{ $activity->log_type }}</h5>
                                    <h6 class="text-muted mt-3">{{date('d M Y H:i', strtotime($activity->created_at))}}</h6>
                                    <p class="text-muted text-sm mb-3">{!! $activity->getRemark() !!}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    </div>
                </div>
                {{--Description--}}
                @if(!empty($project->description))
                    <div class="col-xxl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>{{__('Description')}}</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-sm">{{$project->description}}</p>
                            </div>
                        </div>
                    </div>
                @endif
                @if(\Auth::user()->type !='client' || (\Auth::user()->type=='client' && in_array('show milestone',$perArr)))
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5>{{__('Milestones')}} ({{count($project->milestones)}})</h5>
                                @if(\Auth::user()->type!='client' || (\Auth::user()->type=='client' && in_array('create milestone',$perArr)))
                                    <a href="#" class="btn btn-sm btn-primary btn-icon" data-url="{{ route('project.milestone',$project->id) }}" data-ajax-popup="true" data-title="{{__('Create Milestone')}}" title="{{__('Create')}}" data-bs-toggle="tooltip" data-bs-placement="top">
                                        <i class="ti ti-plus"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>{{__('Name')}}</th>
                                            <th>{{__('Cost')}}</th>
                                            <th>{{__('Start Date')}}</th>
                                            <th>{{__('End Date')}}</th>
                                            <th>{{__('Status')}}</th>
                                            <th>{{__('Progress')}}</th>
                                            <th>{{__('Action')}}</th>
                                        </tr>
                                        </thead>
                                    <tbody class="list">
                                        @foreach($project->milestones as $milestone)
                                            <tr>
                                                <td class="Id"><a href="#" data-ajax-popup="true" data-title="{{ __('Milestones Details') }}" data-url="{{route('project.milestone.show',[$milestone->id])}}">{{$milestone->title}}</a></td>
                                                <td class="mile-text"><span>{{Auth::user()->priceFormat($milestone->cost)}}</span></td>
                                                <td class="mile-text">{{($milestone->start_date)}}</td>
                                                <td class="mile-text">{{($milestone->due_date)}}</td>
                                                <td class="Due">
                                                    <div class="date-box">{{ucfirst($milestone->status)}}</div>
                                                </td>
                                                <td>
                                                    <div class="progress_wrapper">
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar"  style="width: {{ $milestone->progress }}px;"
                                                                aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <div class="progress_labels">
                                                        <div class="total_progress">
                                                            <strong> {{ $milestone->progress }}%</strong>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="Action-icon">
                                                    <span>
                                                        @if(\Auth::user()->type!='client' || (\Auth::user()->type=='client' && in_array('edit milestone',$perArr)))
                                                            <div class="action-btn me-2">
                                                                <a href="#" class="btn btn-sm bg-info btn-icon " data-url="{{ route('project.milestone.edit',$milestone->id) }}" data-ajax-popup="true" data-title="{{__('Edit Milestone')}}" title="{{__('Edit')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-pencil"></i></span></a>
                                                            </div>
                                                        @endif
                                                        @if(\Auth::user()->type!='client' || (\Auth::user()->type=='client' && in_array('delete milestone',$perArr)))
                                                            <div class="action-btn">
                                                                <a href="#" class="btn btn-sm bg-danger btn-icon bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$milestone->id}}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Delete')}}"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                            </div>
                                                            {!! Form::open(['method' => 'DELETE', 'route' => ['project.milestone.destroy', $milestone->id],'id'=>'delete-form-'.$milestone->id]) !!}
                                                            {!! Form::close() !!}
                                                        @endif
                                                    </span>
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
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-header">
                            <h5>{{__('Upload File')}}</h5>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12 dropzone mx-428 min-428 browse-file" id="my-dropzone"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ sample-page ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
@endsection
@push('script-page')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script>

        $('.cp_link').on('click', function () {
            var value = $(this).attr('data-link');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(value).select();
            document.execCommand("copy");
            $temp.remove();
            show_toastr('Success', '{{__('Project Link Copy on Clipboard')}}', 'success')
        });

        Dropzone.autoDiscover = false;
        myDropzone = new Dropzone("#my-dropzone", {
            url: "{{route('project.file.upload',[$project->id])}}",
            success: function (file, response) {
                if (response.is_success) {
                    if(response.status == 1)
                    {
                        show_toastr('{{__("Success")}}', response.message, 'success');
                    }
                    else
                    {
                        show_toastr('{{__("Success")}}', 'Attachment Create Successfully!', 'success');
                    }
                } else {
                    myDropzone.removeFile(file);
                    show_toastr('{{__("Error")}}', 'File type must be match with Storage setting.', 'error');
                }
            },
            error: function (file, response) {
                myDropzone.removeFile(file);
                if (response.error) {
                    show_toastr('{{__("Error")}}', response.error, 'error');
                } else {
                    show_toastr('{{__("Error")}}', response.error, 'error');
                }
            }
        });
        myDropzone.on("sending", function (file, xhr, formData) {
            formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
            formData.append("project_id", {{$project->id}});
        });

        function dropzoneBtn(file, response) {
            var download = document.createElement('a');
            download.setAttribute('href', response.download);
            download.setAttribute('class', "action-btn btn-primary mx-1 mt-1 btn btn-sm d-inline-flex align-items-center");
            download.setAttribute('data-bs-toggle', "tooltip");
            download.setAttribute('data-bs-original-title', "{{ __('Download') }}");
            download.setAttribute('title', "{{ __('Download') }}");
            download.innerHTML = "<i class='fas fa-download'></i>";

            var del = document.createElement('a');
            del.setAttribute('href', response.delete);
            del.setAttribute('class', "action-btn btn-danger mx-1 mt-1 btn btn-sm d-inline-flex align-items-center");
            del.setAttribute('data-bs-toggle', "tooltip");
            del.setAttribute('data-original-title', "{{ __('Delete') }}");
            del.setAttribute('title', "{{ __('Delete') }}");
            del.innerHTML = "<i class='ti ti-trash'></i>";

            del.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (confirm("Are you sure ?")) {
                    var btn = $(this);
                    $.ajax({
                        url: btn.attr('href'),
                        data: {_token: $('meta[name="csrf-token"]').attr('content')},
                        type: 'DELETE',
                        success: function (response) {
                            if (response.is_success) {
                                btn.closest('.dz-image-preview').remove();
                            } else {
                                show_toastr('{{__("Error")}}', response.error, 'error');
                            }
                        },
                        error: function (response) {
                            response = response.responseJSON;
                            if (response.is_success) {
                                show_toastr('{{__("Error")}}', response.error, 'error');
                            } else {
                                show_toastr('{{__("Error")}}', response.error, 'error');
                            }
                        }
                    })
                }
            });

            var html = document.createElement('div');
            html.setAttribute('class', "text-center mt-10");
            html.appendChild(download);
            html.appendChild(del);
            file.previewTemplate.appendChild(html);
        }

        @php
            $files = $project->files;

        @endphp

        @foreach($files as $file)
        var mockFile = {name: "{{$file->file_name}}", size: {{\File::size(storage_path('project_files/'.$file->file_path))}}};
        myDropzone.emit("addedfile", mockFile);
        {{--myDropzone.emit("thumbnail", mockFile, "{{asset('storage/project_files/'.$file->file_path)}}");--}}
        myDropzone.emit("thumbnail", mockFile, "{{asset(Storage::url('project_files/'.$file->file_path))}}");
        myDropzone.emit("complete", mockFile);
        dropzoneBtn(mockFile, {download: "{{route('projects.file.download',[$project->id,$file->id])}}", delete: "{{route('projects.file.delete',[$project->id,$file->id])}}"});
        @endforeach
    </script>
@endpush

