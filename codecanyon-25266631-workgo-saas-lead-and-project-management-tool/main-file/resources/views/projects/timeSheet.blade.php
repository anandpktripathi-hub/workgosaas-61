@extends('layouts.admin')
@section('page-title')
    {{ __('Manage TimeSheet') }}
@endsection

@section('action-button')
    @can('manage timesheet')
        <a href="{{ route('timesheet.export') }}" data-bs-toggle="tooltip" data-bs-placement="top"
            class="btn btn-sm btn-primary btn-icon me-2" title="{{ __('Export') }}"><i class="ti ti-file-export"></i></a>
        <a href="#" data-url="{{ route('task.timesheet') }}" data-bs-toggle="tooltip" data-bs-placement="top"
            data-ajax-popup="true" data-title="{{ __('Create Time Sheet') }}" title="{{ __('Create') }}"
            class="btn btn-sm btn-primary btn-icon">
            <i class="ti ti-plus"></i>
        </a>
    @endcan
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('TimeSheet') }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table mb-0 dataTable">
                            <thead>
                                <tr>
                                    <th> {{ __('Task') }}</th>
                                    @if (\Auth::user()->type == 'company')
                                        <th> {{ __('User') }}</th>
                                    @endif
                                    <th> {{ __('Project') }}</th>
                                    <th> {{ __('Date') }}</th>
                                    <th> {{ __('Time') }}</th>
                                    <th> {{ __('Remark') }}</th>
                                    @if (\Auth::user()->type != 'client')
                                        <th class="text-right"> {{ __('Action') }}</th>
                                    @else
                                        <th>{{ __('User') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timeSheets as $timeSheet)
                                    <tr>
                                        <td class="">{{ !empty($timeSheet->task) ? $timeSheet->task->title : '' }}
                                        </td>
                                        @if (\Auth::user()->type == 'company')
                                            <td class="">
                                                {{ !empty($timeSheet->user) ? $timeSheet->user->name : '' }}</td>
                                        @endif
                                        <td class="">
                                            {{ !empty($timeSheet->project) ? $timeSheet->project->name : '' }}</td>
                                        <td>{{ Auth::user()->dateFormat($timeSheet->date) }}</td>
                                        <td>{{ $timeSheet->time }}</td>
                                        <td class="">{{ $timeSheet->remark }}</td>
                                        @if (\Auth::user()->type != 'client')
                                            <td class="Action">
                                                <div class="action-btn me-2">
                                                    <a href="#"
                                                        class="btn btn-sm bg-info btn-icon"
                                                        data-url="{{ route('task.timesheet.edit', [$timeSheet->id]) }}"
                                                        data-ajax-popup="true" data-title="{{ __('Edit Time Sheet') }}"
                                                        title="{{ __('Edit') }}" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-size="md"><span class="text-white"><i
                                                                class="ti ti-pencil"></i></span></a>
                                                </div>
                                                <div class="action-btn">
                                                    <a href="#"
                                                        class="btn btn-sm bg-danger btn-icon"
                                                        data-confirm="{{ __('Are You Sure?') }}"
                                                        data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                        data-confirm-yes="delete-form-{{ $timeSheet->id }}"
                                                        title="{{ __('Delete') }}" data-bs-toggle="tooltip"
                                                        data-bs-placement="top"><span class="text-white"><i
                                                                class="ti ti-trash"></i></span></a>
                                                </div> {!! Form::open([
                                                    'method' => 'DELETE',
                                                    'route' => ['task.timesheet.destroy', $timeSheet->id],
                                                    'id' => 'delete-form-' . $timeSheet->id,
                                                ]) !!}
                                                {!! Form::close() !!}
                                            </td>
                                        @else
                                            <td>{{ !empty($timeSheet->user()) ? $timeSheet->user->name : '' }}</td>
                                        @endif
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
