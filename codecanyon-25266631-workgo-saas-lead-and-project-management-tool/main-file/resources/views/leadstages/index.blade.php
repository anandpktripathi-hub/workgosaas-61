@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Lead Stages') }}
@endsection
@push('script-page')
    <script src="{{ asset('custom/js/jscolor.js') }}"></script>
    <script src="{{ asset('custom/libs/jquery-ui/jquery-ui.js') }}"></script>
    <script>
        $(function() {
            $(".sortable").sortable();
            $(".sortable").disableSelection();
            $(".sortable").sortable({
                stop: function() {
                    var order = [];
                    $(this).find('li').each(function(index, data) {
                        order[index] = $(data).attr('data-id');
                    });
                    $.ajax({
                        url: "{{ route('leadstages.order') }}",
                        data: {
                            order: order,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        type: 'POST',
                        success: function(data) {},
                        error: function(data) {
                            data = data.responseJSON;
                            show_toastr('{{ __('Error') }}', data.error, 'error')
                        }
                    })
                }
            });
        });
    </script>
@endpush

@section('action-button')
    <div>
        @can('create lead stage')
            <div class="row">
                <div class="col-auto">
                    <a href="#" class="btn btn-sm btn-primary btn-icon" data-size="md"
                        data-url="{{ route('leadstages.create') }}" data-ajax-popup="true"
                        data-title="{{ __('Create Lead Stage') }}" title="{{ __('Create') }}" data-bs-toggle="tooltip"
                        data-bs-placement="top">
                        <i class="ti ti-plus"></i>
                    </a>
                </div>
            </div>
        @endcan
    </div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Lead Stages') }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info note-constant text-xs">
                <strong>{{ __('Note') }} :</strong>
                {{ __('System will consider last stage as a completed / done leads.') }}
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <ul class="list-group sortable">
                        @foreach ($leadstages as $leadstage)
                            <li class="list-group-item d-flex align-items-center justify-content-between"
                                data-id="{{ $leadstage->id }}">
                                <h6 class="mb-0">
                                    <i class="me-3" data-feather="move"></i>
                                    <span>{{ $leadstage->name }}</span>
                                </h6>
                                <div class="d-flex align-items-center">
                                    <span class="me-2"> {{ $leadstage->created_at }} </span>
                                    <div class="form-check form-switch custom-switch-v1">
                                        @can('edit lead stage')
                                            <div class="action-btn me-2">
                                                <a href="#" class="btn btn-sm btn-info btn-icon"
                                                    title="{{ __('Edit') }}" data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    data-url="{{ URL::to('leadstages/' . $leadstage->id . '/edit') }}"
                                                    data-ajax-popup="true" data-title="{{ __('Edit Lead Stages') }}"
                                                    data-size="md"><span class="text-white"><i
                                                            class="ti ti-pencil"></i></span></a>
                                            </div>
                                        @endcan
                                        @can('delete lead stage')
                                            <div class="action-btn">
                                                <a href="#" class="bs-pass-para btn btn-sm btn-danger btn-icon"  data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$leadstage->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                {!! Form::open(['method' => 'GET', 'route' => ['leadstages.destroyd', $leadstage->id],'id'=>'delete-form-'.$leadstage->id]) !!}
                                                {!! Form::close() !!}
                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="alert alert-dark" role="alert">
                {{ __('Note') }} : {{ __('You can easily change order of Lead stage using drag') }} &amp;
                {{ __('drop.') }}
            </div>
        </div>
    </div>
@endsection
