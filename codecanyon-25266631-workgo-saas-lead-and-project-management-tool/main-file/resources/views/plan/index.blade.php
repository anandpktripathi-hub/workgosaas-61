@extends('layouts.admin')

@section('page-title')
    {{ __('Manage Plans') }}
@endsection

@section('action-button')
    <div>
        @can('create plan')
            <div class="row">
                <div class="col-auto">
                    <a href="#" class="btn btn-sm btn-primary btn-icon" data-url="{{ route('plans.create') }}"
                        data-size="lg" data-ajax-popup="true" data-title="{{ __('Create Plan') }}" title="{{ __('Create') }}"
                        data-bs-toggle="tooltip" data-bs-placement="top">
                        <i class="ti ti-plus"></i>
                    </a>
                </div>
            </div>
        @endcan
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Plan') }}</li>
@endsection

@section('content')
    <div class="row">
        @foreach ($plans as $plan)
            @if ($plan->is_enabled == 1 || $plan->price == 0 || \Auth::user()->type == 'super admin')
                <div class="col-lg-3 col-md-4 mb-0">
                    <div class="card price-card price-1 wow animate__fadeInUp h-100 mb-0" data-wow-delay="0.2s"
                        style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
                        <div class="card-body" style="min-height: 327px;">
                            <span class="price-badge f-14 badge p-2 px-4 bg-primary">{{ $plan->name }}</span>
                            <div class="d-flex justify-content-between align-items-center m-0 p-0">
                                <div class="col-md-6">
                                    @if (Auth::user()->type == 'super admin' && $plan->price != 0)
                                        <div class="form-check form-switch pt-2">
                                            <input type="hidden" name="plan_enable" value="off">
                                            <input id="switch-shadow" class="form-check-input" name="plan_enable"
                                                data-plan-id="{{ $plan->id }}" onclick="togglePlan(this)"
                                                type="checkbox" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Enable / Diable"
                                                {{ isset($plan['is_enabled']) && $plan['is_enabled'] == 1 ? 'checked="checked"' : '' }}>
                                            <label class="form-check-label" for="switch-shadow"></label>
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex pe-1">
                                    @can('edit plan')
                                        <div class="action-button me-2">
                                            <a href="#" class="btn btn-sm btn-info"
                                                title="{{ __('Edit') }}" data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-ajax-popup="true" data-size="lg" data-title="{{ __('Edit Plan') }}"
                                                data-url="{{ route('plans.edit', $plan->id) }}" data-bs-toggle="tooltip"
                                                data-bs-placement="top">
                                                <span class="text-white"><i class="ti ti-pencil"></i></span>
                                            </a>
                                        </div>
                                    @endcan
                                    @if (Auth::user()->type == 'super admin' && $plan->price != 0)
                                        <div class="action-btn">
                                            <a href="#"
                                                class="btn btn-sm btn-danger btn-icon bs-pass-para"
                                                data-confirm="{{ __('Are You Sure?') }}"
                                                data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                data-confirm-yes="delete-form-{{ $plan->id }}"
                                                title="{{ __('Delete') }}" data-bs-toggle="tooltip"
                                                data-bs-placement="top">
                                                <span class="text-white"><i class="ti ti-trash"></i></span>
                                            </a>
                                            {!! Form::open([
                                                'method' => 'DELETE',
                                                'route' => ['plans.destroy', $plan->id],
                                                'id' => 'delete-form-' . $plan->id,
                                            ]) !!}
                                            {!! Form::close() !!}
                                        </div>
                                    @endif
                                </div>

                                @if (\Auth::user()->type == 'company' && \Auth::user()->plan == $plan->id)
                                    <span class="d-flex align-items-center ms-2">
                                        <i class="f-10 lh-1 fas fa-circle text-success"></i>
                                        <span class="ms-2">{{ __('Active') }}</span>
                                    </span>
                                @endif
                            </div>

                            <span class="mb-4 f-w-600 p-price">{{ !empty($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}{{ number_format($plan->price) }}<small
                                    class="text-sm">/ {{ $plan->duration }}</small></span>
                            <p class="mb-0">
                                {{-- {{ $plan->name }} {{__('Plan')}} --}}
                            </p>

                            <p class="mb-0">
                                {{ __('Free Trial Days : ') }}{{ isset($plan->trial_days) ? $plan->trial_days : 0 }}
                            </p>
                            <p class="mb-0">
                                {{ $plan->description }}
                            </p>

                            <ul class="list-unstyled my-4">
                                <li>
                                    <span class="theme-avtar">
                                        <i class="text-primary ti ti-circle-plus"></i></span>
                                    {{ $plan->max_users < 0 ? __('Unlimited') : $plan->max_users }} {{ __('Users') }}
                                </li>
                                <li>
                                    <span class="theme-avtar">
                                        <i class="text-primary ti ti-circle-plus"></i></span>
                                    {{ $plan->max_clients < 0 ? __('Unlimited') : $plan->max_clients }}
                                    {{ __('Clients') }}
                                </li>
                                <li>
                                    <span class="theme-avtar">
                                        <i class="text-primary ti ti-circle-plus"></i></span>
                                    {{ $plan->max_projects < 0 ? __('Unlimited') : $plan->max_projects }}
                                    {{ __('Projects') }}
                                </li>
                                <li>
                                    <span class="theme-avtar">
                                        <i class="text-primary ti ti-circle-plus"></i>
                                    </span>
                                    {{ $plan->storage_limit }} {{ __('MB Storage Limit') }}
                                </li>
                                <li>
                                    <span class="theme-avtar">
                                        <i class="text-primary ti ti-circle-plus"></i>
                                    </span>
                                    {{ __('ChatGPT : ') }}{{ $plan->enable_chatgpt }}
                                </li>
                            </ul>

                            <div class="row d-flex justify-content-between">
                                @can('buy plan')
                                    @if ($plan->id != \Auth::user()->plan && $plan->price != 0)
                                        <div class="col-5">
                                            <div class="d-grid text-center">
                                                <a href="{{ route('payment', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}"
                                                    class="btn btn-primary btn-sm d-flex justify-content-center align-items-center"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="{{ __('Subscribe') }}">{{ __('Subscribe') }}
                                                    <i class="fas fa-arrow-right m-1"></i></a>
                                                <p></p>
                                            </div>
                                        </div>
                                        @if ($plan->trial == 1 && \Auth::user()->is_trial_done == 0)
                                            <div class="col-4">
                                                <div
                                                    class="d-grid text-center d-flex justify-content-center align-items-center">
                                                    <a href="{{ route('plan.trial', $plan->id) }}"
                                                        class="btn btn-primary btn-sm">{{ __('Start Trial') }}</a>
                                                </div>
                                            </div>
                                        @endif
                                    @elseif($plan->price <= 0)
                                        {{-- <p class="mb-0">
                                            {{ __('Plan Expired : ') }}
                                            {{ !empty($plan_expire_date) ? \Auth::user()->dateFormat($plan_expire_date) : 'Unlimited' }}
                                        </p> --}}
                                    @endif
                                @endcan

                                @if ($plan->id != 1 && \Auth::user()->plan != $plan->id && \Auth::user()->type == 'company')
                                    <div class="col-3">
                                        @if (\Auth::user()->requested_plan != $plan->id)
                                            <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                class="btn btn-primary btn-icon btn-sm"
                                                data-title="{{ __('Send Request') }}" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="{{ __('Send Request') }}">
                                                <span class="btn-inner--icon"><i class="fas fa-share"></i></span>
                                            </a>
                                        @else
                                            <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                class="btn btn-danger btn-icon btn-sm"
                                                data-title="{{ __('Cancle Request') }}" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="{{ __('Cancle Request') }}">
                                                <span class="btn-inner--icon"><i class="fas fa-times"></i></span>
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                @if (\Auth::user()->type == 'company' && \Auth::user()->plan == $plan->id)
                                    @if (empty(\Auth::user()->plan_expire_date))
                                        <p class="mb-0">{{ __('Lifetime') }}</p>
                                    @else
                                        <p class="mb-0">
                                            {{ __('Expire on ') }}
                                            {{ date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                        </p>
                                    @endif
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection

@push('script-page')
    <script>
        function togglePlan(plan) {
            var planId = $(plan).data('plan-id');
            var enableValue = $(plan).prop('checked') ? '1' : '0';

            $.ajax({
                type: 'POST',
                url: '{{ route('update.plan.enable') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'plan_id': planId,
                    'enable': enableValue
                },
                success: function(response) {
                    if (response.success == true) {
                        show_toastr('Success', response.message, 'success');
                    } else {
                        show_toastr('error', response.message, 'error');
                    }
                },
            });
        }
    </script>

    {{-- Plan Trial  --}}
    <script>
        $(document).on('change', '#plan_trial_switch', function() {
            if ($(this).is(':checked')) {
                $('.trial').removeClass('d-none');
                $('#trial_days').attr("required", true);
            } else {
                $('.trial').addClass('d-none');
                $('#trial_days').val(null);
                $('#trial_days').removeAttr("required");
            }
        });
    </script>
@endpush
