@extends('layouts.admin')
@section('page-title')
    {{__('Manage Expense Category')}}
@endsection

@section('action-button')
<div>
    <div class="row">
        @can('create expense category')
            <div class="col-auto">
                <a href="#" data-url="{{ route('expensescategory.create') }}" data-ajax-popup="true" data-title="{{__('Create Expense Category')}}" class="btn btn-sm btn-primary btn-icon" data-size="md" title="{{__('Create')}}" data-bs-toggle="tooltip" data-bs-placement="top"><i class="ti ti-plus"></i></a>
            </div>
        @endcan
    </div>
</div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Expense Category')}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table dataTable">
                            <thead>
                            <tr>
                                <th>{{__('Expense Category')}}</th>
                                <th width="250px">{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($expenses as $expense)
                                <tr>
                                    <td>
                                    {{$expense->name}}
                                    </td>
                                        <td>
                                            @can('edit expense category')
                                                <div class="action-btn me-2">
                                                    <a href="#" class="btn btn-sm btn-info btn-icon" title="{{__('Edit')}}" data-bs-toggle="tooltip" data-bs-placement="top" data-url="{{ route('expensescategory.edit',$expense->id) }}" data-ajax-popup="true" data-title="{{__('Edit Expenses Category')}}" data-size="md"><span class="text-white"><i class="ti ti-pencil"></i></span></a>
                                                </div>
                                            @endcan
                                            @can('delete expense category')
                                                <div class="action-btn">
                                                    <a href="#" class="bs-pass-para btn btn-sm btn-danger btn-icon"  data-confirm="{{__('Are You Sure?')}}" data-text="{{__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="delete-form-{{$expense->id}}" title="{{__('Delete')}}" data-bs-toggle="tooltip" data-bs-placement="top"><span class="text-white"><i class="ti ti-trash"></i></span></a>
                                                </div>
                                                {!! Form::open(['method' => 'DELETE', 'route' => ['expensescategory.destroy', $expense->id],'id'=>'delete-form-'.$expense->id]) !!}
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
@endsection
