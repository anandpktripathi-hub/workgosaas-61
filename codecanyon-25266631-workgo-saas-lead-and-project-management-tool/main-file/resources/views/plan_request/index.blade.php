@extends('layouts.admin')
@section('page-title')
    {{__('Plan-Request')}}
@endsection
@section('title')
    <div class="d-inline-block">
        <h5 class="h4 d-inline-block font-weight-400 mb-0">{{__('Plan Request')}}</h5>
    </div>
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Plan Request')}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style ">
                    <div class="table-responsive">
                        <table class="table dataTable">
                            <thead>
                                <tr>
                                    <th> {{__('Company Name')}}</th>
                                    <th> {{__('Plan Name')}}</th>
                                    <th> {{__('Maximum Users')}}</th>
                                    <th> {{__('Maximum Clients')}}</th>
                                    <th> {{__('Duration')}}</th>
                                    <th> {{__('Request Time')}}</th>
                                    <th> {{__('Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if($plan_requests->count() > 0)
                                @foreach($plan_requests as $prequest)
                                    <tr>
                                        <td>
                                            <div class="font-style font-weight-bold">{{ $prequest->user->name }}</div>
                                        </td>
                                        <td>
                                            <div class="font-style font-weight-bold">{{ $prequest->plan->name }}</div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">
                                                @if($prequest->plan->max_users == '-1')
                                                    {{ __('Unlimited') }}
                                                @else
                                                    {{$prequest->plan->max_users}}
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">
                                                @if($prequest->plan->max_clients == '-1')
                                                    {{ __('Unlimited') }}
                                                @else
                                                    {{ $prequest->plan->max_clients }}
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="font-style font-weight-bold">
                                                {{ ucfirst($prequest->duration) }}
                                            </div>
                                        </td>
                                        <td>{{ \App\Models\Utility::getDateFormated($prequest->created_at,true) }}</td>
                                        <td>
                                            <div>
                                                <a href="{{route('response.request',[$prequest->id,1])}}" title="{{__('Accept')}}" data-bs-toggle="tooltip" class="btn btn-sm btn-success btn-icon me-1">
                                                    <span class="text-white"><i class="ti ti-check"></i></span>
                                                </a>
                                                <a href="{{route('response.request',[$prequest->id,0])}}" title="{{__('Reject')}}" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-icon">
                                                    <span class="text-white"><i class="ti ti-x"></i></span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <th scope="col" colspan="7"><h6 class="text-center">{{__('No Manually Plan Request Found.')}}</h6></th>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
