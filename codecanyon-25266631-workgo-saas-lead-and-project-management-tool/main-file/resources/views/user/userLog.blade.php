@extends('layouts.admin')
@section('page-title')
    {{__('Manage User Log')}}
@endsection

@section('action-button')
<a href="#" class="btn btn-sm btn-primary filter" title="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Filter">
    <i class="ti ti-filter"></i>
</a>
@endsection

@push('css-page')
    <link rel="stylesheet" href="{{url('custom/libs/swiper/dist/css/swiper.min.css')}}">
    <link rel="stylesheet" href="{{url('custom/libs/swiper/dist/css/swiper.min.css')}}">
    <link rel="stylesheet" href="{{ asset('custom/css/datatables.min.css') }}">

    <style>
        .display-none {
            display: none !important;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('User')}}</li>
    <li class="breadcrumb-item active" aria-current="page">{{__('Log')}}</li>
@endsection

@section('content')

<div class="display-none" id="show_filter">
    {{ Form::open(['route' => ['userlog'], 'method' => 'get', 'id' => 'userlogin_filter']) }}
    <div class="d-flex align-items-center justify-content-end row">
        <div class="col-md-3 mx-2">
            <div class="btn-box">
                {{ Form::label('select_month', __('Select Month'), ['class' => 'form-label']) }}
                <input type="month" name="month" class="form-control" value="{{ isset($_GET['month']) ? $_GET['month'] : '' }}" placeholder ="">
            </div>
        </div>
        <div class="col-md-3 mx-2">
            <div class="btn-box">
                {{ Form::label('user', __('user'), ['class' => 'form-label']) }}
                {{ Form::select('user', $usersList, isset($_GET['user']) ? $_GET['user'] : '', ['class' => 'form-control select ','id'=>'user_id']) }}
            </div>
        </div>
        <div class="col-auto float-end ms-2 mt-4">
            <a href="#" class="btn btn-sm btn-primary me-1"
                onclick="document.getElementById('userlogin_filter').submit(); return false;"
                data-bs-toggle="tooltip" title="" data-bs-original-title="apply">
                <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
            </a>
            <a href="{{ route('userlog') }}" class="btn btn-sm btn-danger"
                data-bs-toggle="tooltip" title="" data-bs-original-title="Reset">
                <span class="btn-inner--icon"><i class="ti ti-refresh text-white"></i></span>
            </a>
        </div>
    </div>
    {{ Form::close()}}
</div>

    <div class="row" style="margin-top: 30px">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table mb-0 dataTable" id="selection-datatable1">
                            <thead>
                            <tr>
                                <th> {{__('Name')}}</th>
                                <th>{{ __('Role') }}</th>
                                <th> {{__('Email')}}</th>
                                <th> {{__('Ip')}}</th>
                                <th> {{__('Last Login')}}</th>
                                <th>{{ __('Country') }}</th>
                                <th> {{__('Device Type')}}</th>
                                <th>{{__('OS Name')}}</th>
                                <th class="text-right">{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    @php
                                        $data = json_decode($user->details);
                                        $month = date('m', strtotime($user->date));
                                    @endphp
                                    @if($month == date('m'))
                                        <td>{{$user->user_name}}</td>
                                        <th><div class="badge bg-primary p-2 px-3 status-btn">{{$user->role }}</div></th>
                                        <td>{{$user->user_email}}</td>
                                        <td>{{$user->ip}}</td>
                                        <td>{{$user->date}}</td>
                                        <td>{{ $data->country ?? 'N/A' }}</td>
                                        <td>{{ $data->device_type ?? 'N/A' }}</td>
                                        <td>{{ $data->os_name ?? 'N/A' }}</td>
                                        <td>
                                            <div class="action-btn me-2">
                                                <a href="#" data-url="{{ route('userlog.display', $user->id) }}" class="btn btn-sm bg-warning btn-icon" title="{{__('View')}}" data-bs-toggle="tooltip" data-ajax-popup="true" data-size="xs" data-title="{{__('View User Log')}}">
                                                    <span class="text-white"><i class="ti ti-eye"></i></span>
                                                </a>
                                            </div>
                                            <div class="action-btn">
                                                <a href="#" class="btn btn-sm bg-danger btn-icon align-items-center"  data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$user->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                            </div>
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['userlog.destroy', $user->id],'id'=>'delete-form-'.$user->id]) !!}
                                            {!! Form::close() !!}
                                        </td>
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

@push('script-page')
<script type="text/javascript">
    $(".filter").click(function() {
        $("#show_filter").toggleClass('display-none');
    });
</script>
<script src="{{ asset('custom/js/jquery.dataTables.min.js') }}"></script>
{{-- <script>

    var dataTableLang = {
        paginate: {previous: "<i class='fas fa-angle-left'>", next: "<i class='fas fa-angle-right'>"},
        lengthMenu: "{{__('Show')}} _MENU_ {{__('entries')}}",
        zeroRecords: "{{__('No data available in table.')}}",
        info: "{{__('Showing')}} _START_ {{__('to')}} _END_ {{__('of')}} _TOTAL_ {{__('entries')}}",
        infoEmpty: "{{ __('Showing 0 to 0 of 0 entries') }}",
        infoFiltered: "{{ __('(filtered from _MAX_ total entries)') }}",
        search: "{{__('Search:')}}",
        thousands: ",",
        loadingRecords: "{{ __('Loading...') }}",
        processing: "{{ __('Processing...') }}"
    }

    </script>

<script>
    $(document).ready(function () {
        var table = $("#selection-datatable1").DataTable({
            order: [],
            select: {
                style: "multi"
            },
            "language": dataTableLang,
                drawCallback: function() {
                $(".dataTables_paginate > .pagination").addClass("pagination-rounded")
            }
        });

        $(document).on('click', '.btn-filter', function() {
            getData()
        })


        function getData(){
            table.clear().draw();
            $("#selection-datatable1 tbody tr").html('<td colspan="11" class="text-center"> {{ __('Loading ...') }}</td>');

            var user = $('#all_users').val();
            var month = $('#month').val();

            $.ajax({
                url : '{{ route('userlog.ajax') }}',
                type : 'post',
                data : {
                'user' : user,
                'month' : month,
                '_token': $('meta[name="csrf-token"]').attr('content'),
            },
            success : function(data) {
                table.rows.add(data).draw(true);
                loadConfirm();
            },
            error: function(data) {
                show_toastr('Info', data.error, 'error')
            }
        })
    }
    getData();
})
</script> --}}
@endpush
