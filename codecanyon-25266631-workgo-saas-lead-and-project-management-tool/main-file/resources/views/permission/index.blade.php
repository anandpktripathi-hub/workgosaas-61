@extends('layouts.admin')
@push('css-page')
@endpush
@push('script-page')
@endpush
@section('page-title')
    {{__('Permission')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Permission')}}</li>
@endsection
@section('content')
    <section class="section">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between w-100">
                            <h4>{{__('Manage Permission')}}</h4>
                            @can('create permission')
                                <a href="#" data-url="{{ route('permissions.create') }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Create Permission')}}" class="btn btn-sm btn-primary" title="{{ __('Create') }}" data-bs-toggle="tooltip" data-bs-placement="top">
                                    <i class="ti ti-plus"></i>
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table table-striped table-bordered table-hover" id="dataTable">
                                <thead>
                                <tr>
                                    <th> {{__('Permissions')}}</th>
                                    <th class="text-right" width="200px"> {{__('Action')}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($permissions as $permission)
                                    <tr>
                                        <td>{{ $permission->name }}</td>
                                        <td class="action">
                                            @can('create permission')
                                                <a href="#" data-url="{{ route('permissions.edit',$permission->id) }}" data-size="lg" data-ajax-popup="true" title="{{ __('Edit') }}" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" data-title="{{__('Update permission')}}" class="btn btn-sm btn-info btn-icon me-1">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                            @endcan
                                            @can('create permission')
                                                <a href="#" class="btn btn-sm btn-danger btn-icon bs-pass-para" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"  data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{$permission->id}}').submit();">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['permissions.destroy', $permission->id],'id'=>'delete-form-'.$permission->id]) !!}
                                                {!! Form::close() !!}
                                            @endcan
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
    </section>
@endsection
