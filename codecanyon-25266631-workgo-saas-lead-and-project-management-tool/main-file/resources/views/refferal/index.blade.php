@extends('layouts.admin')

@section('page-title')
    {{ __('Referral Program') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Referral Program') }}</li>
@endsection

@php
    $settings = Utility::settingsById(1);
    $currency = isset($settings['currency_symbol']) ? $settings['currency_symbol'] : '$';
@endphp

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                @include('refferal.setup')
                <div class="col-xl-9">
                    @if (\Auth::user()->type == 'super admin')
                        {{-- Transaction --}}
                        <div id="transaction" class="card tab-content">
                            <div class="card-header">
                                <h5>{{ __('Transaction') }}</h5>
                            </div>
                            <div class="card-body table-border-style">
                                <div class="table-responsive">
                                    <table class="table pc-dt-simple" id="transaction">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('Company Name') }}</th>
                                                <th>{{ __('Referral Company Name') }}</th>
                                                <th>{{ __('Plan Name') }}</th>
                                                <th>{{ __('Plan Price') }}</th>
                                                <th>{{ __('Commission (%)') }}</th>
                                                <th>{{ __('Commission Amount') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transactions as $key => $transaction)
                                                <tr>
                                                    <td> {{ ++$key }} </td>
                                                    <td>{{ !empty($transaction->getCompany) ? $transaction->getCompany->name : '-' }}
                                                    </td>
                                                    <td>{{ !empty($transaction->getUser) ? $transaction->getUser->name : '-' }}
                                                    </td>
                                                    <td>{{ !empty($transaction->getPlan) ? $transaction->getPlan->name : '-' }}
                                                    </td>
                                                    <td>{{ $currency . $transaction->plan_price }}</td>
                                                    <td>{{ $transaction->commission }}</td>
                                                    <td>{{ $currency . ($transaction->plan_price * $transaction->commission) / 100 }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- Payout Request --}}
                        <div id="payout-request" class="card tab-content d-none">
                            <div class="card-header">
                                <h5>{{ __('Payout Request') }}</h5>
                            </div>
                            <div class="card-body table-border-style">
                                <div class="table-responsive">
                                    <table class="table pc-dt-simple" id="payout-request">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('Company Name') }}</th>
                                                <th>{{ __('Requested Date') }}</th>
                                                <th>{{ __('Requested Amount') }}</th>
                                                <th>{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($payRequests as $key => $transaction)
                                                <tr>
                                                    <td> {{ ++$key }} </td>
                                                    <td>{{ !empty($transaction->getCompany) ? $transaction->getCompany->name : '-' }}
                                                    </td>
                                                    <td>{{ $transaction->date }}</td>
                                                    <td>{{ $currency . $transaction->req_amount }}</td>
                                                    <td>
                                                        <a href="{{ route('amount.request', [$transaction->id, 1]) }}"
                                                            class="btn btn-success btn-sm me-1" title="{{__('Accept')}}" data-bs-toggle="tooltip">
                                                            <span class="text-white"><i class="ti ti-check"></i></span>
                                                        </a>
                                                        <a href="{{ route('amount.request', [$transaction->id, 0]) }}"
                                                            class="btn btn-danger btn-sm" title="{{__('Reject')}}" data-bs-toggle="tooltip">
                                                            <span class="text-white"><i class="ti ti-x"></i></span>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- Settings --}}
                        <div id="settings" class="card tab-content d-none">
                            {{ Form::open(['route' => 'refferral.program.store', 'method' => 'POST', 'enctype' => 'multipart/form-data', 'class'=>'needs-validation','novalidate']) }}
                            <div
                                class="card-header flex-column flex-lg-row d-flex align-items-lg-center gap-2 justify-content-between">
                                <h5>{{ __('Settings') }}</h5>
                                <div class="form-check form-switch custom-switch-v1" onclick="enablecookie()">
                                    <input type="checkbox" name="is_enable" class="form-check-input input-primary"
                                        id="is_enable"
                                        {{ isset($refferral_setting) && $refferral_setting->is_enable == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_enable">{{ __('Enable') }}</label>
                                </div>
                            </div>
                            {{-- <div class="card-body cookieDiv {{ $refferral_setting['is_enable'] == '0' ? 'disabledCookie ' : '' }}"> --}}
                            <div class="card-body cookieDiv {{ isset($refferral_setting['is_enable']) && $refferral_setting['is_enable'] == '0' ? 'disabledCookie ' : '' }}">
                                <div class="row">
                                    <div class="row ">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {{ Form::label('percentage', __('Commission Percentage (%)'), ['class' => 'form-label']) }}<x-required></x-required>
                                                {{ Form::number('percentage', isset($refferral_setting) ? $refferral_setting->percentage : '', ['class' => 'form-control', 'id' => 'commission','placeholder' => __('Enter Commission Percentage'),'required'=>'required']) }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                {{ Form::label('minimum_threshold_amount', __('Minimum Threshold Amount'), ['class' => 'form-label']) }}<x-required></x-required>
                                                <div class="input-group">
                                                    <span class="input-group-prepend"><span
                                                            class="input-group-text">{{ $currency }}</span></span>
                                                    {{ Form::number('minimum_threshold_amount', isset($refferral_setting) ? $refferral_setting->minimum_threshold_amount : '', ['class' => 'form-control', 'id' => 'threshold_amount','placeholder' => __('Enter Minimum Payout'),'required'=>'required']) }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-12">
                                            {{ Form::label('guideline', __('GuideLines'), ['class' => 'form-label text-dark']) }}
                                            <textarea name="guideline" id="guideline" class="summernote-simple">{{ isset($refferral_setting) ? $refferral_setting->guideline : '' }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button class="btn-submit btn btn-primary" type="submit">
                                    {{ __('Save Changes') }}
                                </button>
                            </div>
                            {{ Form::close() }}
                        </div>
                    @endif

                    @if (\Auth::user()->type == 'company')
                        {{-- Guideline --}}
                        <div id="guideline" class="card tab-content">
                            <div class="card-header">
                                <h5>{{ __('Guideline') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-sm-6 col-md-6">
                                        <div class="border border-2 p-3">
                                            <h4>{{ __('Refer '. Auth::user()->name .' and earn ') . $currency . (isset($refferral_setting) ? $refferral_setting->minimum_threshold_amount : '') . __(' per paid signup!') }}
                                            </h4>
                                            {!! isset($refferral_setting) ? $refferral_setting->guideline : '' !!}
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-md-6 mt-5">
                                        <h4 class="text-center">{{ __('Share Your Link') }}</h4>
                                        <div class="d-flex justify-content-between">
                                            <a href="#!" class="btn btn-light-primary btn-sm w-100 cp_link"
                                                data-link="{{ route('register', ['ref_id' => \Auth::user()->referral_code]) }}"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                                data-bs-original-title="Click to copy business link">
                                                {{ route('register', ['ref' => \Auth::user()->referral_code]) }}<svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-copy ms-1">
                                                    <rect x="9" y="9" width="13" height="13" rx="2"
                                                        ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1">
                                                    </path>
                                                </svg></a>
                                        </div>
                                    </div>
                                    @if ((isset($refferral_setting) && $refferral_setting->is_enable == 0) || !isset($refferral_setting))
                                        <h6 class="text-end text-danger text-md mt-2">
                                            {{ __('Note : super admin has disabled the referral program.') }}</h6>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- Referal Transaction --}}
                        <div id="referal-transaction" class="card tab-content d-none">
                            <div class="card-header">
                                <h5>{{ __('Referral Transaction') }}</h5>
                            </div>
                            <div class="card-body table-border-style">
                                <div class="table-responsive">
                                    <table class="table datatable">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('Company Name') }}</th>
                                                <th>{{ __('Plan Name') }}</th>
                                                <th>{{ __('Plan Price') }}</th>
                                                <th>{{ __('Commission (%)') }}</th>
                                                <th>{{ __('Commission Amount') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transactions as $key => $transaction)
                                                <tr>
                                                    <td> {{ ++$key }} </td>
                                                    <td>{{ !empty($transaction->getUser) ? $transaction->getUser->name : '-' }}
                                                    </td>
                                                    <td>{{ !empty($transaction->getPlan) ? $transaction->getPlan->name : '-' }}
                                                    </td>
                                                    <td>{{ $currency . $transaction->plan_price }}</td>
                                                    <td>{{ $transaction->commission }}</td>
                                                    <td>{{ $currency . ($transaction->plan_price * $transaction->commission) / 100 }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- Payout --}}
                        <div id="payout" class="tab-content d-none">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="">{{ __('PayOut') }}</h5>
                                        </div>
                                        <div class="col-6 text-end">
                                            @if (\Auth::user()->commission_amount > $paidAmount)
                                                @if ($paymentRequest == null)
                                                    <a href="#"
                                                        data-url = "{{ route('request.amount.send', [\Illuminate\Support\Facades\Crypt::encrypt(\Auth::user()->id)]) }}"
                                                        data-ajax-popup="true" class="btn btn-primary btn-sm"
                                                        data-title="{{ __('Send Request') }}" data-bs-toggle="tooltip"
                                                        title="{{ __('Send Request') }}">
                                                        <span class="btn-inner--icon"><i
                                                                class="ti ti-corner-up-right"></i></span>
                                                    </a>
                                                @else
                                                    <a href="{{ route('request.amount.cancel', \Auth::user()->id) }}"
                                                        class="btn btn-danger btn-sm"
                                                        data-title="{{ __('Cancle Request') }}" data-bs-toggle="tooltip"
                                                        title="{{ __('Cancle Request') }}">
                                                        <span class="btn-inner--icon"><i class="ti ti-x"></i></span>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-12 dashboard-card">
                                            <div class="border border-2 p-3">
                                                <div class="row align-items-center justify-content-between">
                                                    <div class="col-auto mb-3 mb-sm-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="theme-avtar bg-primary">
                                                                <i class="ti ti-report-money"></i>
                                                            </div>
                                                            <div class="ms-3">
                                                                <small class="text-muted">{{ __('Total') }}</small>
                                                                <h6 class="m-0">{{ __('Commission Amount') }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <h4 class="m-0">
                                                            {{ $currency . \Auth::user()->commission_amount }}
                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-12 dashboard-card">
                                            <div class="border border-2 p-3">
                                                <div class="row align-items-center justify-content-between">
                                                    <div class="col-auto mb-3 mb-sm-0">
                                                        <div class="d-flex align-items-center">
                                                            <div class="theme-avtar bg-primary">
                                                                <i class="ti ti-report-money"></i>
                                                            </div>
                                                            <div class="ms-3">
                                                                <small class="text-muted">{{ __('Paid') }}</small>
                                                                <h6 class="m-0">{{ __('Commission Amount') }}</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto text-end">
                                                        <h4 class="m-0">{{ $currency . $paidAmount }}</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="">{{ __('Payout History') }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body table-border-style">
                                    <div class="table-responsive">
                                        <table class="table datatable">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('Company Name') }}</th>
                                                    <th>{{ __('Requested Date') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Requested Amount') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($transactionsOrder as $key => $transaction)
                                                    <tr>
                                                        <td>{{ ++$key }}</td>
                                                        <td>{{ \Auth::user()->name }}</td>
                                                        <td>{{ $transaction->date }}</td>
                                                        <td>
                                                            @if ($transaction->status == 0)
                                                                <span
                                                                    class="status_badge badge bg-danger p-2 px-3 rounded">{{ __(\App\Models\TransactionOrder::$status[$transaction->status]) }}</span>
                                                            @elseif($transaction->status == 1)
                                                                <span
                                                                    class="status_badge badge bg-warning p-2 px-3 rounded">{{ __(\App\Models\TransactionOrder::$status[$transaction->status]) }}</span>
                                                            @elseif($transaction->status == 2)
                                                                <span
                                                                    class="status_badge badge bg-primary p-2 px-3 rounded">{{ __(\App\Models\TransactionOrder::$status[$transaction->status]) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $currency . $transaction->req_amount }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 200,
        });

        $('.tab-link').on('click', function() {
            var tabId = $(this).data('tab');
            $('.tab-content').addClass('d-none');
            $('#' + tabId).removeClass('d-none');

            $('.tab-link').removeClass('active');
            $(this).addClass('active');
        });

        $('.cp_link').on('click', function() {
            var value = $(this).attr('data-link');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(value).select();
            document.execCommand("copy");
            $temp.remove();
            show_toastr('Success', '{{ __('Link Copy on Clipboard') }}', 'success')
        });

    </script>
    <script>
        function enablecookie() {
                    const element = $('#cookie_consent').is(':checked');
                    $('.cookieDiv').addClass('disabledCookie');
                    if (element == true) {
                        $('.cookieDiv').removeClass('disabledCookie');
                        $("#cookie_logging").attr('checked', true);
                    } else {
                        $('.cookieDiv').addClass('disabledCookie');
                        $("#cookie_logging").attr('checked', false);
                    }
                }
    </script>
@endpush
