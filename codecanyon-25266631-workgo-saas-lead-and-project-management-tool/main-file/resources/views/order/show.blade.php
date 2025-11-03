<div class="row">
    <div class="table">
        <table class="table table-borderless">
        <tr>
            <th>{{ __('Order Id') }}</th>
            <td>{{ $order->order_id }}</td>
        </tr>
        <tr>
            <th>{{ __('Plan Name') }}</th>
            <td>{{ $order->plan_name }}</td>
        </tr>
        <tr>
            <th>{{ __('Plan Price') }}</th>
            <td>{{ $order->price }}</td>
        </tr>
        <tr>
            <th>{{ __('Payment Type') }}</th>
            <td>{{ $order->payment_type }}</td>
        </tr>
        <tr>
            <th>{{ __('Payment Status') }}</th>
            <td>{{ $order->payment_status }}</td>
        </tr>
        <tr>
            <th>{{ __('Bank Details') }}</th>
            <td>{!! $admin_payment_setting['bank_details'] !!}</td>
        </tr>
        <tr>
            <th>{{ __('Payment Receipt') }}</th>
            <td><a href="{{ asset('storage/payment_recipt/'.$order->receipt) }}" class="btn btn-primary btn-sm" download><i class="ti ti-download"></i></a></td>
        </tr>
        <tr>
            <td colspan="2" class="text-end">
                <a href="{{ route('plan.approve', [$order->id, 1]) }}" class="btn btn-success">{{ __('Approval') }}</a>
                <a href="{{ route('plan.reject', [$order->id, 0]) }}" class="btn btn-danger">{{ __('Reject') }}</a>
            </td>
        </tr>
    </table>
    </div>
</div>
