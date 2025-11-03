@extends('layouts.admin')

@section('page-title')
    {{ __('Manage Orders') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Orders') }}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table dataTable">
                            <thead>
                                <tr>
                                    <th>{{ __('Order Id') }}</th>
                                    <th>{{ __('User Name') }}</th>
                                    <th>{{ __('Plan Name') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Payment Type') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Coupon') }}</th>
                                    <th>{{ __('Invoice') }}</th>
                                    @if (\Auth::user()->type == 'super admin')
                                        <th>{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_id }}</td>
                                        <td>{{ $order->user_name }}</td>
                                        <td>{{ $order->plan_name }}</td>
                                        <td>${{ number_format($order->price) }}</td>
                                        <td>
                                            @if ($order->payment_status == 'succeeded')
                                                <i class="mdi mdi-circle text-success"></i>
                                                {{ ucfirst($order->payment_status) }}
                                            @else
                                                <i class="mdi mdi-circle text-danger"></i>
                                                {{ ucfirst($order->payment_status) }}
                                            @endif
                                        </td>
                                        <td>{{ $order->payment_type }}</td>
                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                        <td>{{ !empty($order->use_coupon) ? $order->use_coupon->coupon_detail->name : '' }}
                                        </td>
                                        <td class="Id">
                                            @if (!empty($order->receipt) && $order->payment_type == 'Bank Transfer')
                                                <a href="{{ asset('storage/payment_recipt/' . $order->receipt) }}"
                                                    class="btn  btn-outline-primary" target="_blank"><i
                                                        class="fas fa-file-invoice"></i> {{ __('Invoice') }}</a>
                                            @elseif($order->payment_type == 'STRIPE')
                                                <a href="{{ $order->receipt }}" class="btn  btn-outline-primary"
                                                    target="_blank"><i class="fas fa-file-invoice"></i>
                                                    {{ __('Invoice') }}</a>
                                            @else
                                                {{ __('-') }}
                                            @endif
                                        </td>
                                        @if (\Auth::user()->type == 'super admin')
                                            <td>
                                                <span>
                                                    @if ($order->payment_type == 'Bank Transfer' && $order->payment_status == 'Pending')
                                                        <div class="action-btn me-2">
                                                            <a href="#" data-size="md"
                                                                data-url="{{ route('order.show', $order->id) }}"
                                                                data-ajax-popup="true"
                                                                data-title="{{ __('Payment Status') }}"
                                                                class="btn btn-sm btn-success btn-icon"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="{{ __('Payment Status') }}">
                                                                <i class="ti ti-caret-right text-white"></i>
                                                            </a>
                                                        </div>
                                                    @endif

                                                    <div class="action-btn me-2">
                                                        <a href="#"
                                                            class="btn btn-sm btn-danger btn-icon bs-pass-para"
                                                            data-confirm="{{ __('Are You Sure?') }}"
                                                            data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                            data-confirm-yes="delete-form-{{ $order->id }}"
                                                            title="{{ __('Delete') }}" data-bs-toggle="tooltip"
                                                            data-bs-placement="top"><span class="text-white"><i
                                                                    class="ti ti-trash"></i></span></a>
                                                        {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'route' => ['order.destroy', $order->id],
                                                            'id' => 'delete-form-' . $order->id,
                                                        ]) !!}
                                                        {!! Form::close() !!}
                                                    </div>

                                                    @if (
                                                        \App\Models\Order::LatestOrder($order->user_id) == $order->id &&
                                                            $order->plan_id != 1 &&
                                                            ($order->payment_status == 'succeeded' ||
                                                                $order->payment_status == 'Approval' ||
                                                                $order->payment_status == 'success' ||
                                                                $order->payment_type == 'Bank Transfer') &&
                                                            $order->payment_type != 'Manually Upgrade By Super Admin')
                                                        <div class="btn bg-primary p-2 px-3">
                                                            <a href="{{ route('order.refund', $order->user_id) }}"
                                                                title="{{ __('Payment Refund') }}" data-bs-toggle="tooltip"
                                                                    data-bs-placement="top"
                                                                data-title="{{ __('Payment Refund') }}"
                                                                class="d-inline-flex align-items-center text-white p-0 m-0">
                                                                {{ __('Refund') }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                </span>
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
