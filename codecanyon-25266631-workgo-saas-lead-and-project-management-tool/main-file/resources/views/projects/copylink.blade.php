@extends('layouts.invoicepayheader')
@php
    // $data = $data->where('created_by', '=', $project->created_by)->get();
    $settings = DB::table('settings')->where('created_by', '=', $project->created_by)->get();
    foreach ($settings as $row) {
            $themes[$row->name] = $row->value;
        }
    // $user = App\Models\User::find($project->created_by);
    $user_lang = $themes['default_language'];
    $result = json_decode($project->copylinksetting);
    $color = isset($themes['theme_color']) ? $themes['theme_color'] : 'theme-4';
    // $dark_mode = 'off';
    // if (!empty($setting['dark_mode']))
    // {
    //     $dark_mode = $setting['dark_mode'];
    // }

    // $lang = Cookie::get('LANGUAGE_COPY');
    $lang = $user_lang;
    if(!isset($lang))
    {
        $lang = 'en';
    }
    App::setLocale($lang);
@endphp

@section('title')
    {{ __('Project') }}
@endsection

@section('page-title')
    {{ __('Project Details') }}
@endsection

@section('action-button')
<a class="nav-item">
    <select name="language" id="language" class="btn btn btn-primary my-2 me-2 language_option_bg" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
        {{-- @foreach(App\Models\Utility::languages() as $language)
            <option @if($lang == $language) selected @endif value="{{ route('change_lang_copylink',$language) }}">{{Str::upper($language)}}</option>
        @endforeach --}}
        @foreach(App\Models\Utility::languages() as $code => $language)
                <option @if($lang == $code) selected @endif value="{{ route('change_lang_copylink',$code) }}">{{Str::upper($language)}}</option>
            @endforeach
    </select>
</a>
@endsection

<style>
    .application .container-application {
        display: flow-root !important;
    }
</style>

@php
    $logo = \App\Models\Utility::get_file('tasks/');
    $logo_path = \App\Models\Utility::get_file('/');
@endphp

@section('content')
    @php
        $project_last_stage = $project->project_last_stage($project->id) ? $project->project_last_stage($project->id)->id : '';
        $total_task = $project->project_total_task($project->id);
        $completed_task = $project->project_complete_task($project->id, $project_last_stage);

        $percentage = 0;
        if ($total_task != 0) {
            $percentage = intval(($completed_task / $total_task) * 100);
        }

        $label = '';
        if ($percentage <= 15) {
            $label = 'bg-danger badge p-2 px-3';
        } elseif ($percentage > 15 && $percentage <= 33) {
            $label = 'bg-warning badge p-2 px-3';
        } elseif ($percentage > 33 && $percentage <= 70) {
            $label = 'bg-primary badge p-2 px-3';
        } else {
            $label = 'bg-success badge p-2 px-3';
        }
    @endphp
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            @if ($result->basic_details == 'on')
                                <a href="#basic-details" id="basic-details-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Basic Details') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if ($result->member == 'on')
                                <a href="#members" id="members-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Members') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if ($result->milestone == 'on')
                                <a href="#milestone" id="milestone-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Milestone') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if ($result->activity == 'on')
                                <a href="#activity" id="activity-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Activity') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if ($result->attachment == 'on')
                                <a href="#attachment" id="attachment-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Attachments') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if ($result->task == 'on')
                                <a href="#task" id="task-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Task') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if ($result->bug_report == 'on')
                                <a href="#bug_report" id="bug-report"
                                    class="list-group-item list-group-item-action border-0">{{ __('Bug Report') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if ($result->tracker_details == 'on')
                                <a id="tracker-tab" data-toggle="tab" href="#tracker" role="tab" aria-controls=""
                                    aria-selected="false"
                                    class="list-group-item list-group-item-action border-0">{{ __('Tracker Details') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if ($result->timesheet == 'on')
                                <a href="#timesheet" id="timesheet-tab"
                                    class="list-group-item list-group-item-action border-0">{{ __('Timesheet') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if ($result->basic_details == 'on')
                                <a href="#description" id="description"
                                    class="list-group-item list-group-item-action border-0"> {{ __('Description') }}
                                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-9">
                    <div class="" id="">
                        @if($result->basic_details == 'on')
                        <div class="row" id="basic-details">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Basic Details') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-xxl-12">
                                                <div class="card bg-primary">
                                                    <div class="card-body">
                                                        <div
                                                            class="d-block d-sm-flex align-items-center justify-content-between">
                                                            <h4 class="text-white">{{ $project->name }}
                                                                @foreach ($project_status as $key => $status)
                                                                    @if ($key == $project->status)
                                                                        @if ($status == 'Completed')
                                                                            @php $status_color ='bg-light-success badge p-2 px-3' @endphp
                                                                        @elseif($status == 'On Going')
                                                                            @php $status_color ='bg-light-primary badge p-2 px-3' @endphp
                                                                        @else
                                                                            @php $status_color ='bg-light-warning badge p-2 px-3' @endphp
                                                                        @endif
                                                                        <span
                                                                            class="badge p-2 px-3 {{ $status_color }}">{{ __($status) }}</span>
                                                                    @endif
                                                                @endforeach
                                                                @php
                                                                    $proj_label = $project->label();
                                                                @endphp
                                                                @if (!is_null($proj_label) && !empty($proj_label))
                                                                    <span
                                                                        class="badge p-2 px-3 bg-light-{{ $proj_label->color }}">{{ $proj_label->name }}</span>
                                                                @endif
                                                            </h4>

                                                            <div class="row col-9">
                                                                <div class="col-4">
                                                                    <span class="text-light text-sm mb-2 d-block">{{ __('Progress') }}
                                                                        : {{ $percentage }}%</span>
                                                                    <h5 class="text-nowrap"
                                                                        style="padding: 5px !important;">
                                                                        <div class="progress custom_progress">
                                                                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                                                role="progressbar"
                                                                                aria-valuenow="{{ $percentage }}"
                                                                                aria-valuemin="0" aria-valuemax="100"
                                                                                style="width:{{ $percentage }}%">
                                                                            </div>
                                                                        </div>
                                                                    </h5>
                                                                </div>
                                                                <div class="col-4 px-5">
                                                                    <small
                                                                        class="mb-2 d-block text-light">{{ __('Start Date') }}</small>
                                                                    <h5 class="text-nowrap text-light">
                                                                        {{ App\Models\Utility::dateFormat($project->start_date) }}
                                                                    </h5>
                                                                </div>
                                                                <div class="col-4">
                                                                    <small
                                                                        class="mb-2 d-block text-white">{{ __('Due Date') }}</small>
                                                                    <h5 class="text-nowrap text-light">
                                                                        {{ App\Models\Utility::dateFormat($project->due_date) }}
                                                                    </h5>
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

                            <div class="col-md-12">
                                <div class="row">
                                    @php
                                        $datetime1 = new DateTime($project->due_date);
                                        $datetime2 = new DateTime(date('Y-m-d'));
                                        $interval = $datetime1->diff($datetime2);
                                        $days = $interval->format('%a');
                                    @endphp

                                    <div class="col-lg-3 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col row">
                                                        <div class="theme-avtar bg-warning">
                                                            <i class="ti ti-clipboard"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col text-end">
                                                        <h6 class="mb-3 text-sm text-muted">{{ __('Tasks') }}</h6>
                                                        <h6 class="mb-0">{{ $project->countTask() }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col row">
                                                        <div class="theme-avtar bg-danger">
                                                            <i class="ti ti-database"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col text-end">
                                                        <h6 class="mb-3 text-sm text-muted">{{ __('Comments') }}</h6>
                                                        <h6 class="mb-0">{{ $project->countTaskComments() }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col row">
                                                        <div class="theme-avtar bg-info">
                                                            <i class="ti ti-users"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col text-end">
                                                        <h6 class="mb-3 text-sm text-muted">{{ __('Members') }}</h6>
                                                        <h6 class="mb-0">{{ $project->project_user()->count() }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col row">
                                                        <div class="theme-avtar bg-secondary">
                                                            <i class="ti ti-calendar"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col text-end">
                                                        <h6 class="mb-3 text-sm text-muted">{{ __('Days Left') }}</h6>
                                                        <h6 class="mb-0">{{ $days }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                            @if($result->member == 'on')
                            <div class="col-md-12" id="members">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">{{ __('Members') }}</h5>
                                        </div>
                                    </div>
                                    <div class="row mt-3 mx-3">
                                        <div class="col-lg-3 col-5">
                                            <div class="card">
                                                <div class="card-header border-0 pb-0">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0">
                                                            <div class="badge p-2 px-3 bg-primary">
                                                                {{ __('Client') }}
                                                            </div>
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="card-body text-center">
                                                    <img alt="user-image" class="img-fluid rounded-circle card-avatar"
                                                    src="{{ !empty($projects->client()->avatar) ? asset(Storage::url('productimages/' . $projects->client()->avatar)) : asset(Storage::url('avatar/avatar.png')) }}">
                                                    <h4 class="text-primary mt-2">
                                                        {{ !empty($project->client()) ? $project->client()->name : '' }}
                                                    </h4>
                                                    <small
                                                    class="text-primary">{{ !empty($project->client()) ? $project->client()->email : '' }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        @foreach ($project->project_user() as $user)
                                        @php $totalTask= $project->user_project_total_task($user->project_id,$user->user_id) @endphp
                                        @php $completeTask= $project->user_project_comlete_task($user->project_id,$user->user_id,($project->project_last_stage())?$project->project_last_stage()->id:'' ) @endphp
                                        <div class="col-lg-3 col-5">
                                            <div class="card">
                                                @can('invite user project')
                                                <div class="card-header border-0 pb-0">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0">
                                                            <div class="badge p-2 px-3 bg-primary">
                                                                {{ ucfirst($user->type) }}</div>
                                                            </h6>
                                                        </div>
                                                    </div>
                                                    @endcan
                                                    <div class="card-body text-center">
                                                        <img alt="user-image" class="img-fluid rounded-circle card-avatar"
                                                        src="{{ !empty($user->avatar) ? asset(Storage::url('avatar/' . $user->avatar)) : asset(Storage::url('avatar/avatar.png')) }}">
                                                        <h4 class="text-primary mt-2">{{ $user->name }}</h4>
                                                        <small class="text-primary">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($result->milestone == 'on')
                                <div class="col-md-12" id="milestone">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center justify-content-between">
                                            <h5>{{ __('Milestones') }} ({{ count($project->milestones) }})</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('Name') }}</th>
                                                        <th>{{ __('Cost') }}</th>
                                                        <th>{{ __('Start Date') }}</th>
                                                        <th>{{ __('End Date') }}</th>
                                                        <th>{{ __('Status') }}</th>
                                                        <th>{{ __('Progress') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="list">
                                                    @foreach ($project->milestones as $milestone)
                                                    <tr>
                                                        <td class="Id"><a href="#" data-ajax-popup="true"
                                                                    data-title="{{ __('Milestones Details') }}"
                                                                    data-url="{{ route('project.milestone.show', [$milestone->id]) }}">{{ $milestone->title }}</a>
                                                                </td>
                                                            <td class="mile-text">
                                                                <span>{{ $objUser->priceFormat($milestone->cost) }}</span>
                                                            </td>
                                                            <td class="mile-text">{{ $milestone->start_date }}</td>
                                                            <td class="mile-text">{{ $milestone->due_date }}</td>
                                                            <td class="Due">
                                                                <div class="date-box">{{ ucfirst($milestone->status) }}
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="progress_wrapper">
                                                                    <div class="progress">
                                                                        <div class="progress-bar" role="progressbar"
                                                                            style="width: {{ $milestone->progress }}px;"
                                                                            aria-valuenow="55" aria-valuemin="0"
                                                                            aria-valuemax="100"></div>
                                                                        </div>
                                                                        <div class="progress_labels">
                                                                            <div class="total_progress">
                                                                                <strong> {{ $milestone->progress }}%</strong>
                                                                            </div>
                                                                        </div>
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

                                    @if($result->activity == 'on')
                                    <div class="col-md-12" id="activity">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>{{ __('Activity') }}</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row timeline-wrapper">
                                                    @foreach ($project->activities as $activity)
                                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                                        <h5 class="my-3">{{ $activity->log_type }}</h5>
                                                        <h6 class="text-muted mt-3">
                                                            {{ date('d M Y H:i', strtotime($activity->created_at)) }}</h6>
                                                            <p class="text-muted text-sm mb-3">{!! $activity->getRemark() !!}</p>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if($result->attachment == 'on')
                                        <div class="col-md-12" id="attachment">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>{{ __('Attachments') }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="col-md-12 dropzone mx-428 min-428 browse-file" id="my-dropzone"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                            @if($result->task == 'on')
                            <div class="col-md-12" id="task">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Task') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            $json = [];
                                            foreach ($stages as $stage) {
                                                $json[] = 'lead-list-' . $stage->id;
                                            }
                                        @endphp
                                        <div class="row kanban-wrapper horizontal-scroll-cards"
                                            data-containers='{!! json_encode($json) !!}' data-plugin="dragula">
                                            @foreach ($stages as $stage)
                                                @if ($objUser->type == 'client' || $objUser->type == 'company')
                                                    @php $tasks =$stage->tasks($project->id) @endphp
                                                @else
                                                    @php $tasks =$stage->tasks($project->id) @endphp
                                                @endif
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <div class="float-end">
                                                                <button
                                                                    class="btn btn-sm btn-primary btn-icon task-header">
                                                                    <span
                                                                        class="count text-white">{{ count($tasks) }}</span>
                                                                </button>
                                                            </div>
                                                            <h4 class="mb-0">{{ $stage->name }}</h4>
                                                        </div>
                                                        <div id="lead-list-{{ $stage->id }}"
                                                            data-status="{{ $stage->name }}"
                                                            data-id="{{ $stage->id }}" class="card-body kanban-box">
                                                            @foreach ($tasks as $task)
                                                            <div class="card" data-id="{{ $task->id }}">
                                                                <div class="card-header border-0 pb-0 position-relative">
                                                                    <h5 style="margin-top: 35px;">{{ $task->title }}</h5>
                                                                </div>
                                                                            <div class="card-body">
                                                                                <p class="text-muted text-sm">
                                                                                    {{ !empty($task->description) ? $task->description : '-' }}
                                                                                </p>
                                                                                @if ($task->priority == 'low')
                                                                                <div
                                                                                class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                                <div
                                                                                    class="badge bg-success p-2 px-3">
                                                                                    {{ ucfirst($task->priority) }}</div>
                                                                            </div>
                                                                        @elseif($task->priority == 'medium')
                                                                            <div
                                                                                class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                                <div
                                                                                    class="badge bg-warning p-2 px-3">
                                                                                    {{ ucfirst($task->priority) }}</div>
                                                                            </div>
                                                                        @elseif($task->priority == 'high')
                                                                            <div
                                                                                class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                                <div
                                                                                    class="badge bg-danger p-2 px-3">
                                                                                    {{ ucfirst($task->priority) }}</div>
                                                                            </div>
                                                                            @endif
                                                                            <div
                                                                            class="d-flex align-items-center justify-content-between">
                                                                            <ul class="list-inline mb-0">
                                                                                <li
                                                                                class="list-inline-item d-inline-flex align-items-center">
                                                                                <span
                                                                                class="@if ($task->taskCompleteCheckListCount() == $task->taskTotalCheckListCount() && $task->taskCompleteCheckListCount() != 0) text-success @else text-warning @endif">{{ $task->taskCompleteCheckListCount() }}/{{ $task->taskTotalCheckListCount() }}</span>
                                                                            </li>
                                                                            <li
                                                                            class="list-inline-item d-inline-flex align-items-center ms-5">
                                                                            <i
                                                                            class="f-16 text-primary ti ti-calendar-stats"></i><span
                                                                            class="ms-2">{{ $objUser->dateFormat($task->start_date) }}</span>
                                                                        </li>
                                                                    </ul>
                                                                    <div class="user-group">
                                                                        <img alt="image" data-toggle="tooltip"
                                                                        data-original-title="{{ !empty($task->task_user) ? $task->task_user->name : '' }}"
                                                                        src="{{ !empty($task->task_user->avatar) ? asset(Storage::url('productimages/' . $task->task_user->avatar)) : asset(Storage::url('avatar/avatar.png')) }}"
                                                                        class="rounded-circle " width="25"
                                                                        height="25">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($result->bug_report == 'on')
                            <div class="col-md-12" id="bug_report">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Bug Report') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            $json = [];
                                            foreach ($bugStatus as $status) {
                                                $json[] = 'lead-list-' . $status->id;
                                            }
                                        @endphp
                                        <div class="row kanban-wrapper horizontal-scroll-cards"
                                            data-containers='{!! json_encode($json) !!}' data-plugin="dragula">
                                            @foreach ($bugStatus as $status)
                                                @php $bugs = $status->bugs($project->id); @endphp
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <div class="float-end">
                                                                <button
                                                                    class="btn btn-sm btn-primary btn-icon task-header">
                                                                    <span
                                                                    class="count text-white">{{ count($bugs) }}</span>
                                                                </button>
                                                            </div>
                                                            <h4 class="mb-0">{{ $status->title }}</h4>
                                                        </div>
                                                        <div id="lead-list-{{ $status->id }}"
                                                            data-id="{{ $status->id }}" class="card-body kanban-box">
                                                            @foreach ($bugs as $bug)
                                                            <div class="card" data-id="{{ $bug->id }}">
                                                                <div class="card-header border-0 pb-0 position-relative">
                                                                <h5 style="margin-top: 35px;">{{ $bug->title }}
                                                                </h5>
                                                                        </div>
                                                                        <div class="card-body">
                                                                            <p class="text-muted text-sm">
                                                                                {{ !empty($bug->description) ? $bug->description : '-' }}
                                                                            </p>
                                                                            @if ($bug->priority == 'low')
                                                                            <div
                                                                            class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                            <div
                                                                            class="badge bg-success p-2 px-3">
                                                                            {{ ucfirst($bug->priority) }}</div>
                                                                        </div>
                                                                        @elseif($bug->priority == 'medium')
                                                                            <div
                                                                                class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                                <div
                                                                                    class="badge bg-warning p-2 px-3">
                                                                                    {{ ucfirst($bug->priority) }}</div>
                                                                            </div>
                                                                            @elseif($bug->priority == 'high')
                                                                            <div
                                                                            class="position-absolute top-0 start-0 pt-3 ps-3">
                                                                            <div
                                                                            class="badge bg-danger p-2 px-3">
                                                                            {{ ucfirst($bug->priority) }}</div>
                                                                        </div>
                                                                        @endif
                                                                        <div
                                                                        class="d-flex align-items-center justify-content-between">
                                                                        <ul class="list-inline mb-0">
                                                                            <li
                                                                            class="list-inline-item d-inline-flex align-items-center">
                                                                            <i
                                                                            class="f-16 text-primary ti ti-calendar-stats"></i><span
                                                                            class="ms-2">{{ $objUser->dateFormat($bug->start_date) }}</span>
                                                                        </li>
                                                                        <li
                                                                        class="list-inline-item d-inline-flex align-items-center">
                                                                        <i
                                                                        class="f-16 text-primary ti ti-calendar-stats"></i><span
                                                                        class="ms-2">{{ $objUser->dateFormat($bug->due_date) }}</span>
                                                                    </li>
                                                                </ul>
                                                                <div class="user-group">
                                                                    {{-- <img alt="image"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-placement="top"
                                                                    title="{{ !empty($bug->task_user) ? $bug->task_user->name : '' }}"
                                                                    src="{{ !empty($bug->task_user->avatar) ? \App\Models\Utility::get_file($bug->task_user->avatar) : $logo . 'avatar.png' }}"
                                                                    class="img-fluid rounded-circle"
                                                                    width="25" height="25"> --}}
                                                                    <img alt="user-image"
                                                                    class="img-fluid rounded-circle card-avatar"
                                                                    src="{{ !empty($user->avatar) ? asset(Storage::url('productimages/' . $user->avatar)) : asset(Storage::url('avatar/avatar.png')) }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($result->tracker_details == 'on')
                        <div class="col-md-12" id="tracker">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('Tracker Details') }}</h5>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table mb-0 dataTable">
                                                <thead>
                                                    <tr>
                                                        <th> {{ __('Description') }}</th>
                                                        <th> {{ __('Task') }}</th>
                                                        <th> {{ __('Project') }}</th>
                                                        <th> {{ __('Start Time') }}</th>
                                                        <th> {{ __('End Time') }}</th>
                                                        <th>{{ __('Total Time') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($treckers as $trecker)
                                                        @php
                                                            $total_name = Utility::second_to_time($trecker->total_time);
                                                        @endphp
                                                        <tr>
                                                            <td>{{ $trecker->name }}</td>
                                                            <td>{{ $trecker->project_task }}</td>
                                                            <td>{{ $trecker->project_name }}</td>
                                                            <td>{{ date('H:i:s', strtotime($trecker->start_time)) }}</td>
                                                            <td>{{ date('H:i:s', strtotime($trecker->end_time)) }}</td>
                                                            <td>{{ $total_name }}</td>
                                                            <td>

                                                                <div class="action-btn bg-light-dark ms-2">
                                                                    <a href="#"
                                                                        class="view-images mx-3 btn btn-sm d-inline-flex align-items-center"
                                                                        title="{{ __('View Screenshot images') }}"
                                                                        data-id="{{ $trecker->id }}"
                                                                        id="track-images-{{ $trecker->id }}"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top">
                                                                        <span class="text-white"><i
                                                                                class="ti ti-slideshow"></i></span>
                                                                    </a>
                                                                </div>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($result->timesheet == 'on')
                            <div class="col-md-12" id="timesheet">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>{{ __('TimeSheet') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table mb-0 dataTable">
                                                <thead>
                                                    <tr>
                                                        <th> {{ __('Task') }}</th>
                                                        {{-- @if (\Auth::user()->type == 'company')
                                                        <th> {{__('User')}}</th>
                                                                    @endif --}}
                                                                    <th> {{ __('Project') }}</th>
                                                        <th> {{ __('Date') }}</th>
                                                        <th> {{ __('Time') }}</th>
                                                        <th> {{ __('Remark') }}</th>
                                                        {{-- @if (\Auth::user()->type != 'client')
                                                        <th class="text-right"> {{__('Action')}}</th>
                                                        @else
                                                                        <th>{{__('User')}}</th>
                                                                        @endif --}}
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($timeSheets as $timeSheet)
                                                    <tr>
                                                        <td class="">
                                                            {{ !empty($timeSheet->task) ? $timeSheet->task->title : '' }}
                                                        </td>
                                                        {{-- @if (\Auth::user()->type == 'company')
                                                        <td class="">{{ !empty($timeSheet->user())? $timeSheet->user()->name : ''}}</td>
                                                        @endif --}}
                                                        <td class="">
                                                            {{ !empty($timeSheet->project) ? $timeSheet->project->name : '' }}
                                                        </td>
                                                        <td>{{ App\Models\Utility::dateFormat($timeSheet->date) }}
                                                        </td>
                                                        <td>{{ $timeSheet->time }}</td>
                                                        <td class="">{{ $timeSheet->remark }}</td>
                                                        {{-- @if (\Auth::user()->type != 'client')
                                                        <td class="Action">
                                                            <div class="action-btn bg-info ms-2">
                                                                <a href="#" class="mx-3 btn btn-sm d-inline-flex align-items-center"  data-url="{{ route('task.timesheet.edit',[$timeSheet->id]) }}" data-ajax-popup="true" data-title="{{__('Edit Time Sheet')}}" title="{{__('Edit')}}" data-bs-toggle="tooltip" data-bs-placement="top" data-size="md"><span class="text-white"><i class="ti ti-edit"></i></span></a>
                                                            </div>
                                                            <div class="action-btn bg-danger ms-2">
                                                                <a href="#" class="mx-3 btn btn-sm d-inline-flex align-items-center bs-pass-para" data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$timeSheet->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                            </div>                                            {!! Form::open(['method' => 'DELETE', 'route' => ['task.timesheet.destroy', $timeSheet->id],'id'=>'delete-form-'.$timeSheet->id]) !!}
                                                            {!! Form::close() !!}
                                                        </td>
                                                        @else
                                                        <td>{{!empty($timeSheet->user())?$timeSheet->user()->name:''}}</td>
                                                        @endif --}}
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($result->basic_details == 'on')
                                <div class="col-md-12" id="description">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>{{ __('Description') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-xs"> {{ $project->description }} </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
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

@push('script')
    <script src="{{ asset('assets/js/letter.avatar.js') }}"></script>

    <script>
        LetterAvatar.transform();
    </script>
    <script>
        // For Sidebar Tabs
        $(document).ready(function() {
            $('.list-group-item').on('click', function() {
                var href = $(this).attr('data-href');
                $('.tabs-card').addClass('d-none');
                $(href).removeClass('d-none');
                $('#tabs .list-group-item').removeClass('text-primary');
                $(this).addClass('text-primary');
            });
        });

        $(document).on('click', '.custom-control-input', function() {
            var pp = $(this).parents('.tabs-card').removeClass('d-none');
        });
    </script>

    {{-- Project Timesheet  --}}
    <script>
        function ajaxFilterTimesheetTableView() {
            var mainEle = $('.project-timesheet');
            var notfound = $('.notfound-timesheet');
            var week = parseInt($('#weeknumber').val());
            var project_id = '{{ $project->id }}';
            var isowner = $('.owner-timesheet-status').prop('checked');
            var data = {
                week: week,
                project_id: project_id,
            }
            data.isowner = isowner;


        }

        $(function() {
            ajaxFilterTimesheetTableView();
        });

        $(document).on('click', '.weekly-dates-div .action-item', function() {
            var weeknumber = parseInt($('#weeknumber').val());
            if ($(this).hasClass('previous')) {
                weeknumber--;
                $('#weeknumber').val(weeknumber);
            } else if ($(this).hasClass('next')) {
                weeknumber++;
                $('#weeknumber').val(weeknumber);
            }
            ajaxFilterTimesheetTableView();
        });
    </script>
@endpush
