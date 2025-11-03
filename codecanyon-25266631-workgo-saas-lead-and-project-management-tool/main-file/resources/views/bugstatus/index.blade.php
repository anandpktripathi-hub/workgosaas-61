@extends('layouts.admin')
@section('page-title')
    {{__('Manage Bug Status')}}
@endsection
@push('script-page')
    <script src="{{ asset('custom/libs/jquery-ui/jquery-ui.js') }}"></script>
    <script>
        $(function () {
            $(".sortable").sortable();
            $(".sortable").disableSelection();
            $(".sortable").sortable({
                stop: function () {
                    var order = [];
                    $(this).find('li').each(function (index, data) {
                        order[index] = $(data).attr('data-id');
                    });
                    $.ajax({
                        url: "{{route('bugstatus.order')}}",
                        data: {order: order, _token: $('meta[name="csrf-token"]').attr('content')},
                        type: 'POST',
                        success: function (data) {
                        },
                        error: function (data) {
                            data = data.responseJSON;
                            show_toastr('{{__("Error")}}', data.error, 'error')
                        }
                    })
                }
            });
        });
    </script>
@endpush

@section('action-button')
    <div>
        <div class="row">
            @can('create bug status')
            <div class="col-auto">
                <a href="#"  class="btn btn-sm btn-primary btn-icon" data-url="{{ route('bugstatus.create') }}" data-ajax-popup="true" data-title="{{__('Create Bug Status')}}" data-size="md" title="{{__('Create')}}" data-bs-toggle="tooltip" data-bs-placement="top"><i class="ti ti-plus"></i></a>
            </div>
             @endcan
        </div>
    </div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Bug Status')}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <ul class="list-group sortable">
                        @foreach ($bugStatus as $bug)
                            <li class="list-group-item d-flex align-item-center justify-content-between" data-id="{{ $bug->id }}">
                                <h6 class="mb-0">
                                    <i class="me-3" data-feather="move"></i>
                                    <span>{{ $bug->title }}</span>
                                </h6>
                                <div class="d-flex align-item-center">
                                    <span class="me-2"> {{ $bug->created_at }} </span>
                                    <div class="form-check form-switch custom-switch-v1">
                                        @can('edit bug status')
                                            <div class="action-btn me-2">
                                                <a href="#" class="btn btn-sm btn-info btn-icon" title="{{ __('Edit') }}" data-bs-toggle="tooltip" data-bs-placement="top" data-url="{{ URL::to('bugstatus/'.$bug->id.'/edit') }}" data-ajax-popup="true" data-title="{{ __('Edit Bug Status') }}" data-size="md"><span class="text-white"><i class="ti ti-pencil"></i></span></a>
                                            </div>
                                        @endcan
                                        @can('delete bug status')
                                            {{-- <div class="action-btn bg-danger ms-2">
                                                <a href="#" class="bs-pass-para btn btn-sm btn-danger btn-icon" data-confirm="{{ __('Are You Sure?') }}" data-text="{{ __('This action can not be undone. Do you want to continue?') }}" data-confirm-yes="delete-from-{{ $bug->id }}" title="{{ __('Delete Bug Status') }}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                            </div> --}}

                                            <div class="action-btn">
                                                <a href="#" class="bs-pass-para btn btn-sm btn-danger btn-icon"  data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$bug->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                {!! Form::open(['method' => 'GET', 'route' => ['bugstatus.destroyd', $bug->id],'id'=>'delete-form-'.$bug->id]) !!}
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
                {{__('Note')}} : {{__('You can easily change order of Lead stage using drag')}} &amp; {{__('drop.')}}
            </div>
        </div>
    </div>
@endsection
