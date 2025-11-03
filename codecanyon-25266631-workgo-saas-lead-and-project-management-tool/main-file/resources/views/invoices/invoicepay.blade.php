@extends('layouts.invoicepayheader')

@section('page-title')
    {{ __('Invoice Detail') }}
@endsection

@push('script-page')
    <script>
        function getTask(obj, project_id) {
            $('#task_id').empty();
            var milestone_id = obj.value;
            $.ajax({
                url: '{!! route('invoices.milestone.task') !!}',
                data: {
                    "milestone_id": milestone_id,
                    "project_id": project_id,
                    "_token": $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                dataType: 'JSON',
                cache: false,
                success: function(data) {
                    $('#task_id').empty();
                    var html = '';
                    for (var i = 0; i < data.length; i++) {
                        html += '<option value=' + data[i].id + '>' + data[i].title + '</option>';
                    }
                    $('#task_id').append(html);
                    $('#task_id').select2('refresh');
                },
                error: function(data) {
                    data = data.responseJSON;
                    show_toastr('{{ __('Error') }}', data.error, 'error')
                }
            });
        }


        $('.cp_link').on('click', function() {
            var value = $(this).attr('data-link');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(value).select();
            document.execCommand("copy");
            $temp.remove();
            show_toastr('Success', '{{ __('Link Copy on Clipboard') }}', 'success')
        });

        function hide_show(obj) {
            if (obj.value == 'milestone') {
                document.getElementById('milestone').style.display = 'block';
                document.getElementById('other').style.display = 'none';
            } else {
                document.getElementById('other').style.display = 'block';
                document.getElementById('milestone').style.display = 'none';
            }
        }
    </script>

    @if ($invoice->getDue() > 0 && $settings['site_enable_stripe'] == 'on')
        <?php $stripe_session = Session::get('stripe_session'); ?>
        <?php if(isset($stripe_session) && $stripe_session): ?>
        <script src="https://js.stripe.com/v3/"></script>
        <script>
            var stripe = Stripe('{{ $admin_payment_setting['stripe_key'] }}');
            stripe.redirectToCheckout({
                sessionId: '{{ $stripe_session->id }}',
            }).then((result) => {
                console.log(result);
            });
        </script>
        <?php endif ?>
    @endif

    @if (
        $invoice->getDue() > 0 &&
            isset($payment_setting['is_paystack_enabled']) &&
            $payment_setting['is_paystack_enabled'] == 'on')
        <script src="https://js.paystack.co/v1/inline.js"></script>

        <script type="text/javascript">
            $(document).on("click", "#pay_with_paystack", function() {

                $('#paystack-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var coupon_id = res.coupon;

                        var paystack_callback = "{{ url('/invoice-pay-with-paystack') }}";
                        var order_id = '{{ time() }}';
                        var handler = PaystackPop.setup({
                            key: '{{ $payment_setting['paystack_public_key'] }}',
                            email: res.email,
                            amount: res.total_price * 100,
                            currency: res.currency,
                            ref: 'pay_ref_id' + Math.floor((Math.random() * 1000000000) +
                                1
                            ), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
                            metadata: {
                                custom_fields: [{
                                    display_name: "Email",
                                    variable_name: "email",
                                    value: res.email,
                                }]
                            },

                            callback: function(response) {
                                console.log(response.reference, order_id);
                                window.location.href = "{{ url('/invoice/paystack') }}/" + response
                                    .reference + "/{{ encrypt($invoice->id) }}";
                            },
                            onClose: function() {
                                alert('window closed');
                            }
                        });
                        handler.openIframe();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        </script>
    @endif

    @if (
        $invoice->getDue() > 0 &&
            isset($payment_setting['is_flutterwave_enabled']) &&
            $payment_setting['is_flutterwave_enabled'] == 'on')
        <script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>

        <script type="text/javascript">
            //    Flaterwave Payment
            $(document).on("click", "#pay_with_flaterwave", function() {

                $('#flaterwave-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var coupon_id = res.coupon;
                        var API_publicKey = '';
                        if ("{{ isset($payment_setting['flutterwave_public_key']) }}") {
                            API_publicKey = "{{ $payment_setting['flutterwave_public_key'] }}";
                        }
                        var nowTim = "{{ date('d-m-Y-h-i-a') }}";
                        var flutter_callback = "{{ url('/invoice-pay-with-flaterwave') }}";
                        var x = getpaidSetup({
                            PBFPubKey: API_publicKey,
                            customer_email: '{{ $users->email }}',
                            amount: res.total_price,
                            currency: '{{ $payment_setting['currency'] }}',
                            txref: nowTim + '__' + Math.floor((Math.random() * 1000000000)) +
                                'fluttpay_online-' +
                                {{ date('Y-m-d') }},
                            meta: [{
                                metaname: "payment_id",
                                metavalue: "id"
                            }],
                            onclose: function() {},
                            callback: function(response) {
                                var txref = response.tx.txRef;
                                if (response.tx.chargeResponseCode == "00" || response.tx
                                    .chargeResponseCode == "0") {
                                    window.location.href = "{{ url('/invoice/flaterwave') }}/" +
                                        txref + "/{{ encrypt($invoice->id) }}";
                                } else {
                                    // redirect to a failure page.
                                }
                                x.close(); // use this to close the modal immediately after payment.
                            }
                        });
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        </script>
    @endif

    @if (
        $invoice->getDue() > 0 &&
            isset($payment_setting['is_razorpay_enabled']) &&
            $payment_setting['is_razorpay_enabled'] == 'on')
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

        <script type="text/javascript">
            // Razorpay Payment
            $(document).on("click", "#pay_with_razorpay", function() {
                $('#razorpay-payment-form').ajaxForm(function(res) {

                    if (res.flag == 1) {

                        var razorPay_callback = "{{ url('/invoice-pay-with-razorpay') }}";
                        var totalAmount = res.total_price * 100;
                        var coupon_id = res.coupon;
                        var API_publicKey = '';
                        if ("{{ isset($payment_setting['razorpay_public_key']) }}") {
                            API_publicKey = "{{ $payment_setting['razorpay_public_key'] }}";
                        }
                        var options = {
                            "key": API_publicKey, // your Razorpay Key Id
                            "amount": totalAmount,
                            "name": 'Invoice Payment',
                            "currency": '{{ $payment_setting['currency'] }}',
                            "description": "",
                            "handler": function(response) {
                                window.location.href = "{{ url('/invoice/razorpay') }}/" + response
                                    .razorpay_payment_id + "/{{ encrypt($invoice->id) }}";
                            },
                            "theme": {
                                "color": "#528FF0"
                            }
                        };
                        var rzp1 = new Razorpay(options);
                        rzp1.open();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }
                }).submit();
            });
        </script>
    @endif

    @if (
        $invoice->getDue() > 0 &&
            isset($payment_setting['is_payfast_enabled']) &&
            $payment_setting['is_payfast_enabled'] == 'on')
        <script>
            $(".input_payfast").keyup(function() {
                var invoice_amount = $('#payfast_amount').val();
                get_payfast_status(invoice_amount);
            });

            // $(document).ready(function() {
            //     // get_payfast_status(amount = 0);
            // })

            function get_payfast_status(amount) {
                var invoice_id = $('#invoice_id').val();
                console.log(invoice_id);
                var invoice_amount = $('#payfast_amount').val();

                $.ajax({
                    url: '{{ route('invoice-pay-with-payfast') }}',
                    method: 'POST',
                    data: {
                        'invoice_id': invoice_id,
                        'amount': invoice_amount,
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.success == true) {
                            $('#get-payfast-inputs').append(data.inputs);
                        } else {
                            show_toastr('Error', data.inputs, 'error');
                        }
                    }
                });
            }
        </script>
    @endif

    <!-- Khalti Payment -->
    @if (isset($payment_setting['is_khalti_enabled']) && $payment_setting['is_khalti_enabled'] == 'on')
        <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                // Khalti Checkout Configuration
                var config = {
                    "publicKey": "{{ isset($payment_setting['khalti_public_key']) ? $payment_setting['khalti_public_key'] : '' }}",
                    "productIdentity": "1234567890",
                    "productName": "demo",
                    "productUrl": "{{ env('APP_URL') }}",
                    "paymentPreference": [
                        "KHALTI",
                        "EBANKING",
                        "MOBILE_BANKING",
                        "CONNECT_IPS",
                        "SCT",
                    ],
                    "eventHandler": {
                        onSuccess(payload) {
                            $.ajax({
                                url: "{{ route('invoice.get.khalti.status') }}",
                                method: 'POST',
                                data: {
                                    'payload': payload,
                                    'invoice_id': $('.khalti_invoice_id').val(),
                                    'amount': $('.khalti_amount').val(),
                                },
                                beforeSend: function() {
                                    $(".loader-wrapper").removeClass('d-none');
                                },
                                success: function(data) {
                                    $(".loader-wrapper").addClass('d-none');
                                    if (data.status_code === 200) {
                                        setTimeout(() => {
                                            window.location.href =
                                                "{{ route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}";
                                        }, 1000);
                                    } else {
                                        show_toastr('Error', 'Payment Failed', 'msg');
                                    }
                                },
                                error: function(err) {
                                    show_toastr('Error', err.responseText, 'msg');
                                },
                            });
                        },
                        onError(error) {
                            show_toastr('Error', error, 'msg');
                        },
                        onClose() {}
                    }
                };

                var checkout = new KhaltiCheckout(config);

                // Trigger Khalti payment when button is clicked
                $(document).on("click", "#pay_with_khalti", function(event) {
                    event.preventDefault();
                    var invoice_id = $('.khalti_invoice_id').val();
                    var amount = $('.khalti_amount').val();
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: "{{ route('invoice.with.khalti') }}",
                        method: 'POST',
                        data: {
                            'invoice_id': invoice_id,
                            'amount': amount,
                        },
                        beforeSend: function() {
                            $(".loader-wrapper").removeClass('d-none');
                        },
                        success: function(data) {
                            $(".loader-wrapper").addClass('d-none');
                            if (data == 0) {
                                show_toastr('Error', 'Enter valid amount', 'danger');
                                setTimeout(() => {
                                    window.location.href =
                                        '{{ route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)) }}';
                                }, 1000);
                            } else {
                                let price = data * 100; // Convert to paisa
                                checkout.show({
                                    amount: price
                                });
                            }
                        },
                        error: function(xhr) {
                            $(".loader-wrapper").addClass('d-none');
                            show_toastr('Error', xhr.responseText, 'msg');
                        }
                    });
                });
            });
        </script>
    @endif

@endpush

@push('css-page')
    <style>
        #card-element {
            border: 1px solid #e4e6fc;
            border-radius: 5px;
            padding: 10px;
        }
    </style>
@endpush

@section('action-button')
    <div class="row align-items-center m-1">
        @if ($invoice->getDue() > 0 && count($payment_setting) > 0)
            <div class="col-auto pe-0">
                <button type="button" class="btn p-2 px-3 btn-primary btn-icon-only">
                    <a href="#" class="text_white" title="{{ __('Pay Now') }}"
                        data-bs-toggle="modal" data-bs-target="#paymentModal"><span class="text-white"><i class="fas fa-plus"></i> {{ __('Pay Now') }}</span></a>
                </button>
            </div>
        @endif
        <div class="col-auto pe-0">
            <button type="button" class="btn btn-print-invoice  btn-primary">
                <a href="{{ route('get.invoice', Crypt::encrypt($invoice->id)) }}" class="text_white"
                    title="{{ __('Print') }}"><span class="text-white"><i
                            class="ti ti-printer text-white"></i>{{ __('Print') }}</span>
                </a>
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="card" id="printTable">
                <div class="card-header">
                    <h5 class="text-end">{{ App\Models\Utility::invoiceNumberFormat($invoice->invoice_id) }}</h5>
                </div>
                <div class="card-body" style="margin-top: -30px;">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="invoice-contact">
                                <div class="invoice-box row">
                                    <div class="col-sm-12">
                                        <h6>{{ __('From') }}:</h6>
                                        @if ($settings['company_name'])
                                            <h6 class="m-0">{{ $settings['company_name'] }}</h6>
                                        @endif

                                        @if ($settings['company_address'])
                                            {{ $settings['company_address'] }} ,
                                            <br>
                                        @endif

                                        @if ($settings['company_city'])
                                            {{ $settings['company_city'] }},
                                        @endif
                                        @if ($settings['company_state'])
                                            {{ $settings['company_state'] }},
                                        @endif

                                        @if ($settings['company_zipcode'])
                                            -{{ $settings['company_zipcode'] }},<br>
                                        @endif
                                        @if ($settings['company_country'])
                                            {{ $settings['company_country'] }},<br>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-3 invoice-client-info">
                            <div class="invoice-contact">
                                <div class="invoice-box row">
                                    <h5>{{ __('To') }}:</h5>
                                    {{-- @if ($client) --}}
                                    <p>{{ !empty($user) ? $user->name : '' }}<br>
                                        {{ !empty($user) ? $user->email : '' }}<br>
                                    </p>
                                    {{-- @endif --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3  invoice-client-info">
                            <div class="invoice-contact">

                                <div class="col-sm-12">
                                    <h5>{{ __('Description') }}</h5>
                                    <table class="">
                                        <tbody>
                                            <tr>
                                                <th>{{ __('Issue Date') }} :</th>
                                                {{-- <td>{{ Auth::user()->dateFormat($invoice->issue_date) }}</td> --}}
                                                @php
                                                    $user = \App\Models\User::where(
                                                        'id',
                                                        $invoice->created_by,
                                                    )->first();
                                                @endphp
                                                <td>{{ $user->dateFormat($invoice->issue_date) }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('Due Date') }} :</th>
                                                {{-- <td>{{ Auth::user()->dateFormat($invoice->due_date) }}</td> --}}
                                                @php
                                                    $user = \App\Models\User::where(
                                                        'id',
                                                        $invoice->created_by,
                                                    )->first();
                                                @endphp
                                                <td>{{ $user->dateFormat($invoice->due_date) }}</td>
                                            </tr>
                                            <tr>
                                                <div>
                                                    <th>{{ __('Status') }} :</th>
                                                    @if ($invoice->status == 0)
                                                        <td>
                                                            <span
                                                                class="badge p-2 px-3 bg-secondary">{{ __(\App\Models\Invoice::$statues[$invoice->status]) }}</span>
                                                        </td>
                                                    @elseif($invoice->status == 1)
                                                        <td>
                                                            <span
                                                                class="badge p-2 px-3 bg-danger">{{ __(\App\Models\Invoice::$statues[$invoice->status]) }}</span>
                                                        </td>
                                                    @elseif($invoice->status == 2)
                                                        <td>
                                                            <span
                                                                class="badge p-2 px-3 bg-success">{{ __(\App\Models\Invoice::$statues[$invoice->status]) }}</span>
                                                        </td>
                                                    @elseif($invoice->status == 3)
                                                        <td>
                                                            <span
                                                                class="badge p-2 px-3 bg-warning">{{ __(\App\Models\Invoice::$statues[$invoice->status]) }}</span>
                                                        </td>
                                                    @elseif($invoice->status == 4)
                                                        <td>
                                                            <span
                                                                class="badge p-2 px-3 bg-info">{{ __(\App\Models\Invoice::$statues[$invoice->status]) }}</span>
                                                        </td>
                                                    @endif
                                                </div>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2  qr_code">
                            <div class="text-end" style="margin: 26px 0px 0px 0px;">
                                @if ($settings['is_qr_enabled'] == 'on')
                                    {!! DNS2D::getBarcodeHTML(
                                        route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)),
                                        'QRCODE',
                                        2,
                                        2,
                                    ) !!}
                                @else
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 text-end m-b-10">
                        <div class="justify-content-between align-items-center d-flex">
                            <h5>{{ __('ORDER SUMMARY') }}</h5>
                        </div>
                    </div>

                    <div class="row" style="padding: 20px;">
                        <div class="col-sm-12">
                            <div class="table-responsive mb-4">
                                <table class="table invoice-detail-table m-t-10">
                                    <thead>
                                        <tr class="thead-default">
                                            <th>#</th>
                                            <th>{{ __('Item') }}</th>
                                            <th>{{ __('Price') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i=0; @endphp
                                        @foreach ($invoice->items as $items)
                                            <tr>
                                                <td>
                                                    {{ ++$i }}
                                                </td>
                                                <td width="600" style="white-space: normal;">
                                                    {{ $items->iteam }}
                                                </td>
                                                <td>
                                                    {{ $users->priceFormat($items->price) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 mb-4">
                            <div class="invoice-total">
                                <table class="table invoice-table ">
                                    <tbody>
                                        <tr>
                                            @php
                                                $subTotal = $invoice->getSubTotal();
                                                $tax = $invoice->getTax();
                                            @endphp
                                            <th>{{ __('Subtotal') }} :</th>
                                            <td>{{ $users->priceFormat($subTotal) }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Discount') }} :</th>
                                            <td>{{ $users->priceFormat($invoice->discount) }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ !empty($invoice->tax) ? $invoice->tax->name : 'Tax' }}
                                                ({{ !empty($invoice->tax) ? $invoice->tax->rate : '0' }} %) :</th>
                                            <td>{{ $users->priceFormat($tax) }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Due Amount') }} :</th>
                                            <td>{{ $users->priceFormat($invoice->getDue()) }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <hr />
                                                <h5 class="text-primary m-r-10">{{ __('Total') }}</h5>
                                            </td>
                                            <td>
                                                <hr />
                                                <h5 class="text-primary">
                                                    {{ $users->priceFormat($subTotal - $invoice->discount + $tax) }}</h5>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row invoive-info">
                        <div class="col-sm-12">
                            <h6 class="m-0">{{ __('Payment History') }}</h6>
                        </div>
                    </div>
                    <div class="row" style="margin-top: -20px; padding: 20px;">
                        <div class="col-sm-12">
                            <div class="table-responsive mb-4">
                                <table class="table invoice-detail-table m-t-10">
                                    <thead>
                                        <tr class="thead-default">
                                            <th>{{ __('Transaction ID') }}</th>
                                            <th>{{ __('Payment Date') }}</th>
                                            <th>{{ __('Payment Method') }}</th>
                                            <th>{{ __('Payment Type') }}</th>
                                            <th>{{ __('Note') }}</th>
                                            <th class="text-right">{{ __('Amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i=0; @endphp
                                        @foreach ($invoice->payments as $payment)
                                            <tr>
                                                <td>{{ sprintf('%05d', $payment->transaction_id) }}</td>
                                                <td>{{ $users->dateFormat($payment->date) }}</td>
                                                <td>{{ !empty($payment->payment) ? $payment->payment->name : '-' }}</td>
                                                <td>{{ $payment->payment_type }}</td>
                                                <td>{{ !empty($payment->notes) ? $payment->notes : '-' }}</td>
                                                <td class="text-right">{{ $users->priceFormat($payment->amount) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @if ($invoice->getDue() > 0)
        <div class="modal fade bd-example-modal-lg" id="paymentModal" tabindex="-1" data-backdrop="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="paymentModalLabel">{{ __('Add Payment') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row pb-3 px-2">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                @if (isset($payment_setting['is_stripe_enabled']) && $payment_setting['is_stripe_enabled'] == 'on')
                                    @if (isset($payment_setting['stripe_key']) &&
                                            !empty($payment_setting['stripe_key']) &&
                                            (isset($payment_setting['stripe_secret']) && !empty($payment_setting['stripe_secret'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2 active" id="pills-home-tab" data-bs-toggle="pill"
                                                href="#stripe-payment" role="tab" aria-controls="pills-home"
                                                aria-selected="true">{{ __('Stripe') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_bank_transfer_enabled']) && $payment_setting['is_bank_transfer_enabled'] == 'on')
                                    @if (isset($payment_setting['bank_details']) && !empty($payment_setting['bank_details']))
                                        <li class="nav-item">
                                            <a href="#bank-transfer-payment" class="nav-link" id="pills-banktransfer-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="banktransfer"
                                                aria-selected="false">{{ __('Bank Transfer') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_paypal_enabled']) && $payment_setting['is_paypal_enabled'] == 'on')
                                    @if (isset($payment_setting['paypal_client_id']) &&
                                            !empty($payment_setting['paypal_client_id']) &&
                                            (isset($payment_setting['paypal_secret_key']) && !empty($payment_setting['paypal_secret_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paypal-tab" data-bs-toggle="pill"
                                                href="#paypal-payment" role="tab" aria-controls="paypal"
                                                aria-selected="false">{{ __('Paypal') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_paystack_enabled']) && $payment_setting['is_paystack_enabled'] == 'on')
                                    @if (isset($payment_setting['paystack_public_key']) &&
                                            !empty($payment_setting['paystack_public_key']) &&
                                            (isset($payment_setting['paystack_secret_key']) && !empty($payment_setting['paystack_secret_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paystack-tab" data-bs-toggle="pill"
                                                href="#paystack-payment" role="tab" aria-controls="paystack"
                                                aria-selected="false">{{ __('Paystack') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_flutterwave_enabled']) && $payment_setting['is_flutterwave_enabled'] == 'on')
                                    @if (isset($payment_setting['flutterwave_secret_key']) &&
                                            !empty($payment_setting['flutterwave_secret_key']) &&
                                            (isset($payment_setting['flutterwave_public_key']) && !empty($payment_setting['flutterwave_public_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-flutterwave-tab" data-bs-toggle="pill"
                                                href="#flutterwave-payment" role="tab" aria-controls="flutterwave"
                                                aria-selected="false">{{ __('Flutterwave') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_razorpay_enabled']) && $payment_setting['is_razorpay_enabled'] == 'on')
                                    @if (isset($payment_setting['razorpay_public_key']) &&
                                            !empty($payment_setting['razorpay_public_key']) &&
                                            (isset($payment_setting['razorpay_secret_key']) && !empty($payment_setting['razorpay_secret_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-razorpay-tab" data-bs-toggle="pill"
                                                href="#razorpay-payment" role="tab" aria-controls="razorpay"
                                                aria-selected="false">{{ __('Razorpay') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_mercado_enabled']) && $payment_setting['is_mercado_enabled'] == 'on')
                                    @if (isset($payment_setting['mercado_access_token']) && !empty($payment_setting['mercado_access_token']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-mercado-tab" data-bs-toggle="pill"
                                                href="#mercado-payment" role="tab" aria-controls="mercado"
                                                aria-selected="false">{{ __('Mercado Pago') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_paytm_enabled']) && $payment_setting['is_paytm_enabled'] == 'on')
                                    @if (isset($payment_setting['paytm_merchant_id']) &&
                                            !empty($payment_setting['paytm_merchant_id']) &&
                                            (isset($payment_setting['paytm_merchant_key']) && !empty($payment_setting['paytm_merchant_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paytm-tab" data-bs-toggle="pill"
                                                href="#paytm-payment" role="tab" aria-controls="paytm"
                                                aria-selected="false">{{ __('Paytm') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_mollie_enabled']) && $payment_setting['is_mollie_enabled'] == 'on')
                                    @if (isset($payment_setting['mollie_api_key']) &&
                                            !empty($payment_setting['mollie_api_key']) &&
                                            (isset($payment_setting['mollie_profile_id']) && !empty($payment_setting['mollie_profile_id'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-mollie-tab" data-bs-toggle="pill"
                                                href="#mollie-payment" role="tab" aria-controls="mollie"
                                                aria-selected="false">{{ __('Mollie') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_skrill_enabled']) && $payment_setting['is_skrill_enabled'] == 'on')
                                    @if (isset($payment_setting['skrill_email']) && !empty($payment_setting['skrill_email']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-skrill-tab" data-bs-toggle="pill"
                                                href="#skrill-payment" role="tab" aria-controls="skrill"
                                                aria-selected="false">{{ __('Skrill') }}</a>
                                        </li>
                                    @endif
                                @endif
                                @if (isset($payment_setting['is_coingate_enabled']) && $payment_setting['is_coingate_enabled'] == 'on')
                                    @if (isset($payment_setting['coingate_auth_token']) && !empty($payment_setting['coingate_auth_token']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-coingate-tab" data-bs-toggle="pill"
                                                href="#coingate-payment" role="tab" aria-controls="coingate"
                                                aria-selected="false">{{ __('CoinGate') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_paymentwall_enabled']) && $payment_setting['is_paymentwall_enabled'] == 'on')
                                    @if (isset($payment_setting['paymentwall_public_key']) &&
                                            !empty($payment_setting['paymentwall_public_key']) &&
                                            (isset($payment_setting['paymentwall_private_key']) && !empty($payment_setting['paymentwall_private_key'])))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paymentwall-tab" data-bs-toggle="pill"
                                                href="#paymentwall-payment" role="tab" aria-controls="paymentwall"
                                                aria-selected="false">{{ __('PaymentWall') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_toyyibpay_enabled']) && $payment_setting['is_toyyibpay_enabled'] == 'on')
                                    @if (isset($payment_setting['toyyibpay_secret_key']) &&
                                            !empty($payment_setting['toyyibpay_secret_key']) &&
                                            (isset($payment_setting['toyyibpay_secret_key']) && !empty($payment_setting['toyyibpay_secret_key'])))
                                        <li class="nav-item">
                                            <a href="#toyyibpay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-toyyibpay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="toyyibpay"
                                                aria-selected="false">{{ __('Toyyibpay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_payfast_enabled']) && $payment_setting['is_payfast_enabled'] == 'on')
                                    @if (isset($payment_setting['payfast_merchant_id']) &&
                                            !empty($payment_setting['payfast_merchant_id']) &&
                                            (isset($payment_setting['payfast_merchant_key']) && !empty($payment_setting['payfast_merchant_key'])))
                                        <li class="nav-item">
                                            <a href="#payfast-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-payfast-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="payfast"
                                                aria-selected="false">{{ __('Payfast') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_sspay_enabled']) && $payment_setting['is_sspay_enabled'] == 'on')
                                    @if (isset($payment_setting['sspay_category_code']) &&
                                            !empty($payment_setting['sspay_category_code']) &&
                                            (isset($payment_setting['sspay_secret_key']) && !empty($payment_setting['sspay_secret_key'])))
                                        <li class="nav-item">
                                            <a href="#sspay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-sspay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="sspay"
                                                aria-selected="false">{{ __('SSPay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_iyzipay_enabled']) && $payment_setting['is_iyzipay_enabled'] == 'on')
                                    @if (isset($payment_setting['iyzipay_public_key']) &&
                                            !empty($payment_setting['iyzipay_public_key']) &&
                                            (isset($payment_setting['iyzipay_secret_key']) && !empty($payment_setting['iyzipay_secret_key'])))
                                        <li class="nav-item">
                                            <a href="#iyzipay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-iyzipay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="iyzipay"
                                                aria-selected="false">{{ __('IyziPay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_paytab_enabled']) && $payment_setting['is_paytab_enabled'] == 'on')
                                    @if (isset($payment_setting['paytab_profile_id']) &&
                                            !empty($payment_setting['paytab_profile_id']) &&
                                            (isset($payment_setting['paytab_region']) && !empty($payment_setting['paytab_region'])))
                                        <li class="nav-item">
                                            <a href="#paytab-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paytab-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="paytab"
                                                aria-selected="false">{{ __('Paytab') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_benefit_enabled']) && $payment_setting['is_benefit_enabled'] == 'on')
                                    @if (isset($payment_setting['secret_api_key']) &&
                                            !empty($payment_setting['secret_api_key']) &&
                                            (isset($payment_setting['publishable_api_key']) && !empty($payment_setting['publishable_api_key'])))
                                        <li class="nav-item">
                                            <a href="#benefit-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-benefit-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="benefit"
                                                aria-selected="false">{{ __('Benefit') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_cashfree_enabled']) && $payment_setting['is_cashfree_enabled'] == 'on')
                                    @if (isset($payment_setting['cashfree_api_key']) &&
                                            !empty($payment_setting['cashfree_api_key']) &&
                                            (isset($payment_setting['cashfree_secret_key']) && !empty($payment_setting['cashfree_secret_key'])))
                                        <li class="nav-item">
                                            <a href="#cashfree-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-cashfree-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="cashfree"
                                                aria-selected="false">{{ __('CashFree') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_aamarpay_enabled']) && $payment_setting['is_aamarpay_enabled'] == 'on')
                                    @if (isset($payment_setting['aamarpay_store_id']) &&
                                            !empty($payment_setting['aamarpay_store_id']) &&
                                            (isset($payment_setting['aamarpay_signature_key']) && !empty($payment_setting['aamarpay_signature_key'])))
                                        <li class="nav-item">
                                            <a href="#aamarpay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-aamarpay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="aamarpay"
                                                aria-selected="false">{{ __('AamarPay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_paytr_enabled']) && $payment_setting['is_paytr_enabled'] == 'on')
                                    @if (isset($payment_setting['paytr_merchant_id']) &&
                                            !empty($payment_setting['paytr_merchant_id']) &&
                                            (isset($payment_setting['paytr_merchant_key']) && !empty($payment_setting['paytr_merchant_key'])))
                                        <li class="nav-item">
                                            <a href="#paytr-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paytr-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="paytr"
                                                aria-selected="false">{{ __('PayTR') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_midtrans_enabled']) && $payment_setting['is_midtrans_enabled'] == 'on')
                                    @if (isset($payment_setting['midtrans_secret_key']) && !empty($payment_setting['midtrans_secret_key']))
                                        <li class="nav-item">
                                            <a href="#midtrans-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-midtrans-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="midtrans"
                                                aria-selected="false">{{ __('Midtrans') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_xendit_enabled']) && $payment_setting['is_xendit_enabled'] == 'on')
                                    @if (isset($payment_setting['xendit_api_key']) && !empty($payment_setting['xendit_api_key']))
                                        <li class="nav-item">
                                            <a href="#xendit-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-xendit-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="xendit"
                                                aria-selected="false">{{ __('Xendit') }}</a>
                                        </li>
                                    @endif
                                @endif

                                @if (isset($payment_setting['is_yookassa_enabled']) && $payment_setting['is_yookassa_enabled'] == 'on')
                                    @if (isset($payment_setting['yookassa_shop_id']) && !empty($payment_setting['yookassa_secret_key']))
                                        <li class="nav-item">
                                            <a href="#yookassa-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-yookassa-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="yookassa"
                                                aria-selected="false">{{ __('YooKassa') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check paiementPro is enable or not --}}
                                @if (isset($payment_setting['is_paiementpro_enabled']) && $payment_setting['is_paiementpro_enabled'] == 'on')
                                    @if (isset($payment_setting['paiementpro_merchant_id']) && !empty($payment_setting['paiementpro_merchant_id']))
                                        <li class="nav-item">
                                            <a href="#paiementpro-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-paiementpro-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="paiementpro"
                                                aria-selected="false">{{ __('PaiementPro') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check nepalste is enable or not --}}
                                @if (isset($payment_setting['is_nepalste_enabled']) && $payment_setting['is_nepalste_enabled'] == 'on')
                                    @if (isset($payment_setting['nepalste_public_key']) && !empty($payment_setting['nepalste_secret_key']))
                                        <li class="nav-item">
                                            <a href="#nepalste-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-nepalste-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="nepalste"
                                                aria-selected="false">{{ __('Nepalste') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check cinetpay is enable or not --}}
                                @if (isset($payment_setting['is_cinetpay_enabled']) && $payment_setting['is_cinetpay_enabled'] == 'on')
                                    @if (isset($payment_setting['cinetpay_api_key']) && !empty($payment_setting['cinetpay_site_id']))
                                        <li class="nav-item">
                                            <a href="#cinetpay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-cinetpay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="cinetpay"
                                                aria-selected="false">{{ __('Cinetpay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check fedapay is enable or not --}}
                                @if (isset($payment_setting['is_fedapay_enabled']) && $payment_setting['is_fedapay_enabled'] == 'on')
                                    @if (isset($payment_setting['fedapay_public_key']) && !empty($payment_setting['fedapay_secret_key']))
                                        <li class="nav-item">
                                            <a href="#fedapay-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-fedapay-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="fedapay"
                                                aria-selected="false">{{ __('Fedapay') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check payhere is enable or not --}}
                                @if (isset($payment_setting['is_payhere_enabled']) && $payment_setting['is_payhere_enabled'] == 'on')
                                    @if (isset($payment_setting['payhere_merchant_id']) &&
                                            !empty($payment_setting['payhere_merchant_secret']) &&
                                            !empty($payment_setting['payhere_app_id']) &&
                                            !empty($payment_setting['payhere_merchant_secret']))
                                        <li class="nav-item">
                                            <a href="#payhere-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-payhere-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="payhere"
                                                aria-selected="false">{{ __('PayHere') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check khalti is enable or not --}}
                                @if (isset($payment_setting['is_khalti_enabled']) && $payment_setting['is_khalti_enabled'] == 'on')
                                    @if (isset($payment_setting['khalti_secret_key']) && !empty($payment_setting['khalti_secret_key']))
                                        <li class="nav-item">
                                            <a href="#khalti-payment" class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-khalti-tab"
                                                data-bs-toggle="pill" role="tab" aria-controls="khalti"
                                                aria-selected="false">{{ __('Khalti') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check Ozow is enable or not --}}
                                @if (isset($payment_setting['is_ozow_enabled']) && $payment_setting['is_ozow_enabled'] == 'on')
                                    @if (isset($payment_setting['company_ozow_api_key']) && !empty($payment_setting['company_ozow_api_key']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-ozow-tab" data-bs-toggle="pill"
                                                href="#ozow-payment" role="tab" aria-controls="ozow"
                                                aria-selected="false">{{ __('Ozow') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check Authorizenet is enable or not --}}
                                @if (isset($payment_setting['is_authorizenet_enabled']) && $payment_setting['is_authorizenet_enabled'] == 'on')
                                    @if (isset($payment_setting['merchant_login_id']) && !empty($payment_setting['merchant_login_id']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-authorizenet-tab" data-bs-toggle="pill"
                                                href="#authorizenet-payment" role="tab" aria-controls="authorizenet"
                                                aria-selected="false">{{ __('Authorizenet') }}</a>
                                        </li>
                                    @endif
                                @endif

                                {{-- check Tap is enable or not --}}
                                @if (isset($payment_setting['is_tap_enabled']) && $payment_setting['is_tap_enabled'] == 'on')
                                    @if (isset($payment_setting['company_tap_secret_key']) && !empty($payment_setting['company_tap_secret_key']))
                                        <li class="nav-item">
                                            <a class="nav-link badge p-2 px-3 nav-tab-link me-2" id="pills-tap-tab" data-bs-toggle="pill"
                                                href="#tap-payment" role="tab" aria-controls="tap"
                                                aria-selected="false">{{ __('Tap') }}</a>
                                        </li>
                                    @endif
                                @endif

                            </ul>
                        </div>


                        <div class="tab-content">
                            @if (isset($payment_setting['is_stripe_enabled']) && $payment_setting['is_stripe_enabled'] == 'on')
                                @if (isset($payment_setting['stripe_key']) &&
                                        !empty($payment_setting['stripe_key']) &&
                                        (isset($payment_setting['stripe_secret']) && !empty($payment_setting['stripe_secret'])))
                                    <div class="tab-pane fade {{ isset($payment_setting['is_stripe_enabled']) && $payment_setting['is_stripe_enabled'] == 'on' ? 'show active' : '' }}"
                                        id="stripe-payment" role="tabpanel" aria-labelledby="stripe-payment">
                                        <form class="w3-container w3-display-middle w3-card-4 " method="POST"
                                            id="payment-form" action="{{ route('invoice.pay.with.stripe') }}">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ $payment_setting['currency_symbol'] }}</div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                    @error('amount')
                                                        <span class="invalid-amount text-danger text-xs"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_bank_transfer_enabled']) && $payment_setting['is_bank_transfer_enabled'] == 'on')
                                @if (isset($payment_setting['bank_details']) && !empty($payment_setting['bank_details']))
                                    <div class="tab-pane fade" id="bank-transfer-payment" role="tabpanel"
                                        aria-labelledby="bank-transfer-payment">
                                        <form action="{{ route('invoice.pay.with.bank.transfer') }}"
                                            class="w3-container w3-display-middle w3-card-4" method="POST"
                                            id="payment-form" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    {!! isset($payment_setting['bank_details']) ? $payment_setting['bank_details'] : '' !!}
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="payment_receipt"
                                                        class="form-label">{{ __('Payment Receipt :') }}</label>
                                                    <input type="file" name="payment_receipt" class="form-control">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control" required="required"
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                    @error('amount')
                                                        <span class="invalid-amount text-danger text-x5"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-primary btn-print-invoice m-r-10">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_paypal_enabled']) && $payment_setting['is_paypal_enabled'] == 'on')
                                @if (isset($payment_setting['paypal_client_id']) &&
                                        !empty($payment_setting['paypal_client_id']) &&
                                        (isset($payment_setting['paypal_secret_key']) && !empty($payment_setting['paypal_secret_key'])))
                                    <div class="tab-pane fade" id="paypal-payment" role="tabpanel"
                                        aria-labelledby="paypal-payment">

                                        <form class="w3-container w3-display-middle w3-card-4 " method="POST"
                                            id="payment-form"
                                            action="{{ route('client.pay.with.paypal', $invoice->id) }}">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                    @error('amount')
                                                        <span class="invalid-amount text-danger text-xs"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10">
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_paystack_enabled']) && $payment_setting['is_paystack_enabled'] == 'on')
                                @if (isset($payment_setting['paystack_public_key']) &&
                                        !empty($payment_setting['paystack_public_key']) &&
                                        (isset($payment_setting['paystack_secret_key']) && !empty($payment_setting['paystack_secret_key'])))
                                    <div class="tab-pane fade" id="paystack-payment" role="tabpanel"
                                        aria-labelledby="paystack-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.paystack') }}"
                                            class="require-validation" id="paystack-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="button" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10"
                                                    id="pay_with_paystack">
                                            </div>
                                        </form>

                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_flutterwave_enabled']) && $payment_setting['is_flutterwave_enabled'] == 'on')
                                @if (isset($payment_setting['flutterwave_secret_key']) &&
                                        !empty($payment_setting['flutterwave_secret_key']) &&
                                        (isset($payment_setting['flutterwave_public_key']) && !empty($payment_setting['flutterwave_public_key'])))
                                    <div class="tab-pane fade " id="flutterwave-payment" role="tabpanel"
                                        aria-labelledby="flutterwave-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.flaterwave') }}"
                                            class="require-validation" id="flaterwave-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="button" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10"
                                                    id="pay_with_flaterwave">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_razorpay_enabled']) && $payment_setting['is_razorpay_enabled'] == 'on')
                                @if (isset($payment_setting['razorpay_public_key']) &&
                                        !empty($payment_setting['razorpay_public_key']) &&
                                        (isset($payment_setting['razorpay_secret_key']) && !empty($payment_setting['razorpay_secret_key'])))
                                    <div class="tab-pane fade " id="razorpay-payment" role="tabpanel"
                                        aria-labelledby="flutterwave-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.razorpay') }}"
                                            class="require-validation" id="razorpay-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="button" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10"
                                                    id="pay_with_razorpay">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_mollie_enabled']) && $payment_setting['is_mollie_enabled'] == 'on')
                                @if (isset($payment_setting['mollie_api_key']) &&
                                        !empty($payment_setting['mollie_api_key']) &&
                                        (isset($payment_setting['mollie_profile_id']) && !empty($payment_setting['mollie_profile_id'])))
                                    <div class="tab-pane fade " id="mollie-payment" role="tabpanel"
                                        aria-labelledby="mollie-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.mollie') }}"
                                            class="require-validation" id="mollie-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_mercado_enabled']) && $payment_setting['is_mercado_enabled'] == 'on')
                                @if (isset($payment_setting['mercado_access_token']) && !empty($payment_setting['mercado_access_token']))
                                    <div class="tab-pane fade " id="mercado-payment" role="tabpanel"
                                        aria-labelledby="mercado-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.mercado') }}"
                                            class="require-validation" id="mercado-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif

                            @if (isset($payment_setting['is_paytm_enabled']) && $payment_setting['is_paytm_enabled'] == 'on')
                                @if (isset($payment_setting['paytm_merchant_id']) &&
                                        !empty($payment_setting['paytm_merchant_id']) &&
                                        (isset($payment_setting['paytm_merchant_key']) && !empty($payment_setting['paytm_merchant_key'])))
                                    <div class="tab-pane fade " id="paytm-payment" role="tabpanel"
                                        aria-labelledby="paytm-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.paytm') }}"
                                            class="require-validation" id="paytm-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">

                                                    <div class="form-group">

                                                        <label for="mobile"
                                                            class="col-form-label">{{ __('Mobile Number') }}</label>
                                                        <input type="text" id="mobile" name="mobile"
                                                            class="form-control mobile" data-from="mobile"
                                                            placeholder="{{ __('Enter Mobile Number') }}" required>
                                                    </div>
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif
                            @if (isset($payment_setting['is_skrill_enabled']) && $payment_setting['is_skrill_enabled'] == 'on')
                                @if (isset($payment_setting['skrill_email']) && !empty($payment_setting['skrill_email']))
                                    <div class="tab-pane fade " id="skrill-payment" role="tabpanel"
                                        aria-labelledby="skrill-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.skrill') }}"
                                            class="require-validation" id="skrill-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            @php
                                                $skrill_data = [
                                                    'transaction_id' => md5(
                                                        date('Y-m-d') . strtotime('Y-m-d H:i:s') . 'user_id',
                                                    ),
                                                    'user_id' => 'user_id',
                                                    'amount' => 'amount',
                                                    'currency' => 'currency',
                                                ];
                                                session()->put('skrill_data', $skrill_data);
                                            @endphp
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10">
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif
                            @if (isset($payment_setting['is_coingate_enabled']) && $payment_setting['is_coingate_enabled'] == 'on')
                                @if (isset($payment_setting['coingate_auth_token']) && !empty($payment_setting['coingate_auth_token']))
                                    <div class="tab-pane fade " id="coingate-payment" role="tabpanel"
                                        aria-labelledby="coingate-payment">

                                        <form method="post" action="{{ route('invoice.pay.with.coingate') }}"
                                            class="require-validation" id="coingate-payment-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10">
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endif

                            {{-- paiement pro --}}
                            @if (isset($payment_setting['is_paiementpro_enabled']) && $payment_setting['is_paiementpro_enabled'] == 'on')
                                <div class="tab-pane fade" id="paiementpro-payment" role="tabpanel"
                                    aria-labelledby="paiementpro-payment">
                                    <form method="post" action="{{ route('invoice.with.paiementpro') }}"
                                        class="require-validation" id="paiementpro-payment-form">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="amount">{{ __('Amount') }}</label>
                                                <div class="input-group">
                                                    <span class="input-group-prepend"><span
                                                            class="input-group-text">{{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}</span></span>


                                                    <input class="form-control" required="required" min="0"
                                                        name="amount" type="number" value="{{ $invoice->getDue() }}"
                                                        min="0" step="0.01" max="{{ $invoice->getDue() }}"
                                                        id="amount">
                                                    <input type="hidden" value="{{ $invoice->id }}"
                                                        name="invoice_id">

                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <div class="form-group">
                                                    <label for="mobile_number">{{ __('Mobile Number') }}</label>
                                                    <input type="text" id="paiementpro_mobile_number"
                                                        name="mobile_number" class="form-control mobile_number"
                                                        data-from="mobile_number"
                                                        placeholder="{{ __('Enter Mobile Number') }}" required>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <div class="form-group">
                                                    <label for="channel">{{ __('Channel') }}</label>
                                                    <input type="text" id="paiementpro_channel" name="channel"
                                                        class="form-control channel" data-from="channel"
                                                        placeholder="{{ __('Enter Channel') }}" required>
                                                    <small
                                                        class="text-danger">{{ __('Example : OMCIV2,MOMO,CARD,FLOOZ ,PAYPAL') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('Make Payment') }}</button>
                                        </div>
                                    </form>
                                </div>
                            @endif

                            {{-- nepalste --}}
                            @if (isset($payment_setting['is_nepalste_enabled']) && $payment_setting['is_nepalste_enabled'] == 'on')
                                @if (isset($payment_setting['nepalste_public_key']) && !empty($payment_setting['nepalste_public_key']))
                                    <div class="tab-pane fade" id="nepalste-payment" role="tabpanel"
                                        aria-labelledby="nepalste-payment">

                                        <form class="w3-container w3-display-middle w3-card-4 " method="POST"
                                            id="payment-form"
                                            action="{{ route('invoice.with.nepalste', $invoice->id) }}">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                    @error('amount')
                                                        <span class="invalid-amount text-danger text-xs"
                                                            role="alert">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10">
                                                </div>
                                            </div>
                                        </form>


                                    </div>
                                @endif
                            @endif


                            {{-- cinetpay --}}
                            @if (isset($payment_setting['is_cinetpay_enabled']) && $payment_setting['is_cinetpay_enabled'] == 'on')
                                <div class="tab-pane fade " id="cinetpay-payment" role="tabpanel"
                                    aria-labelledby="cinetpay-payment">
                                    <form method="post" action="{{ route('invoice.pay.cinetpay') }}"
                                        class="require-validation" id="cinetpay-payment-form">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="amount">{{ __('Amount') }}</label>
                                                <div class="input-group">
                                                    <span class="input-group-prepend"><span
                                                            class="input-group-text">{{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}</span></span>
                                                    <input class="form-control" required="required" min="0"
                                                        name="amount" type="number" value="{{ $invoice->getDue() }}"
                                                        min="0" step="0.01" max="{{ $invoice->getDue() }}"
                                                        id="amount">
                                                    <input type="hidden" value="{{ $invoice->id }}"
                                                        name="invoice_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('Make Payment') }}</button>
                                        </div>
                                    </form>
                                </div>
                            @endif

                            {{-- fedapay --}}
                            @if (isset($payment_setting['is_fedapay_enabled']) && $payment_setting['is_fedapay_enabled'] == 'on')
                                <div class="tab-pane fade " id="fedapay-payment" role="tabpanel"
                                    aria-labelledby="fedapay-payment">
                                    <form method="post" action="{{ route('invoice.pay.fedapay') }}"
                                        class="require-validation" id="fedapay-payment-form">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="amount">{{ __('Amount') }}</label>
                                                <div class="input-group">
                                                    <span class="input-group-prepend"><span
                                                            class="input-group-text">{{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}</span></span>
                                                    <input class="form-control" required="required" min="0"
                                                        name="amount" type="number" value="{{ $invoice->getDue() }}"
                                                        min="" step="0.01" max="{{ $invoice->getDue() }}"
                                                        id="amount">
                                                    <input type="hidden" value="{{ $invoice->id }}"
                                                        name="invoice_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('Make Payment') }}</button>
                                        </div>
                                    </form>
                                </div>
                            @endif

                            {{-- payHere --}}
                            @if (isset($payment_setting['is_payhere_enabled']) && $payment_setting['is_payhere_enabled'] == 'on')
                                <div class="tab-pane fade " id="payhere-payment" role="tabpanel"
                                    aria-labelledby="payhere-payment">
                                    <form method="post" action="{{ route('invoice.pay.payhere') }}"
                                        class="require-validation" id="payhere-payment-form">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="amount">{{ __('Amount') }}</label>
                                                <div class="input-group">
                                                    <span class="input-group-prepend"><span
                                                            class="input-group-text">{{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}</span></span>
                                                    <input class="form-control" required="required" min="0"
                                                        name="amount" type="number" value="{{ $invoice->getDue() }}"
                                                        min="0" step="0.01" max="{{ $invoice->getDue() }}"
                                                        id="amount">
                                                    <input type="hidden" value="{{ $invoice->id }}"
                                                        name="invoice_id">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button class="btn btn-primary"
                                                type="submit">{{ __('Make Payment') }}</button>
                                        </div>
                                    </form>
                                </div>
                            @endif


                            <div class="tab-pane fade" id="paymentwall-payment" role="tabpanel"
                                aria-labelledby="paymentwall-payment-tab">
                                @if (isset($payment_setting['is_paymentwall_enabled']) && $payment_setting['is_paymentwall_enabled'] == 'on')
                                    @if (isset($payment_setting['paymentwall_public_key']) &&
                                            !empty($payment_setting['paymentwall_public_key']) &&
                                            (isset($payment_setting['paymentwall_private_key']) && !empty($payment_setting['paymentwall_private_key'])))
                                        <form method="post" action="{{ route('paymentwall.invoice') }}"
                                            class="require-validation" id="paymentwall-payment-form">
                                            @csrf
                                            <div class="row">

                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10"
                                                    id="pay_with_paymentwall">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="toyyibpay-payment" role="tabpanel"
                                aria-labelledby="toyyibpay-payment-tab">
                                @if (isset($payment_setting['is_toyyibpay_enabled']) && $payment_setting['is_toyyibpay_enabled'] == 'on')
                                    @if (isset($payment_setting['toyyibpay_secret_key']) &&
                                            !empty($payment_setting['toyyibpay_secret_key']) &&
                                            (isset($payment_setting['toyyibpay_category_code']) && !empty($payment_setting['toyyibpay_category_code'])))
                                        <form method="post" action="{{ route('invoice.pay.with.toyyibpay') }}"
                                            class="require-validation" id="toyyibpay-payment-form">
                                            @csrf
                                            <div class="row">

                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice  btn-primary m-r-10"
                                                    id="pay_with_toyyibpay">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="payfast-payment" role="tabpanel"
                                aria-labelledby="payfast-payment-tab">
                                @if (isset($payment_setting['is_payfast_enabled']) && $payment_setting['is_payfast_enabled'] == 'on')
                                    @if (isset($payment_setting['payfast_merchant_id']) &&
                                            !empty($payment_setting['payfast_merchant_id']) &&
                                            (isset($payment_setting['payfast_merchant_key']) && !empty($payment_setting['payfast_merchant_key'])))
                                        @php
                                            $pfHost =
                                                $payment_setting['payfast_mode'] == 'sandbox'
                                                    ? 'sandbox.payfast.co.za'
                                                    : 'www.payfast.co.za';
                                        @endphp
                                        <form action={{ 'https://' . $pfHost . '/eng/process' }} method="post"
                                            class="require-validation" id="payfast-form">
                                            {{-- <form action="{{ route('invoice-pay-with-payfast') }}" method="post" class="require-validation" id="payfast-payment-form"> --}}
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-lable">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_payfast" required
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="payfast_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="get-payfast-inputs"></div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_payfast">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="sspay-payment" role="tabpanel"
                                aria-labelledby="sspay-payment-tab">
                                @if (isset($payment_setting['is_sspay_enabled']) && $payment_setting['is_sspay_enabled'] == 'on')
                                    @if (isset($payment_setting['sspay_category_code']) &&
                                            !empty($payment_setting['sspay_category_code']) &&
                                            (isset($payment_setting['sspay_secret_key']) && !empty($payment_setting['sspay_secret_key'])))
                                        <form method="post" action="{{ route('customer.pay.with.sspay') }}"
                                            class="require-validation" id="sspay-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_sspay" required
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="sspay_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_sspay">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="iyzipay-payment" role="tabpanel"
                                aria-labelledby="iyzipay-payment-tab">
                                @if (isset($payment_setting['is_iyzipay_enabled']) && $payment_setting['is_iyzipay_enabled'] == 'on')
                                    @if (isset($payment_setting['iyzipay_public_key']) &&
                                            !empty($payment_setting['iyzipay_public_key']) &&
                                            (isset($payment_setting['iyzipay_secret_key']) && !empty($payment_setting['iyzipay_secret_key'])))
                                        <form method="post" action="{{ route('customer.pay.with.iyzipay') }}"
                                            class="require-validation" id="iyzipay-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_iyzipay"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="iyzipay_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_iyzipay">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="paytab-payment" role="tabpanel"
                                aria-labelledby="paytab-payment-tab">
                                @if (isset($payment_setting['is_paytab_enabled']) && $payment_setting['is_paytab_enabled'] == 'on')
                                    @if (isset($payment_setting['paytab_profile_id']) &&
                                            !empty($payment_setting['paytab_profile_id']) &&
                                            (isset($payment_setting['paytab_region']) && !empty($payment_setting['paytab_region'])))
                                        <form method="post" action="{{ route('invoice-pay-with-paytab') }}"
                                            class="require-validation" id="paytab-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_paytab" required
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="paytab_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_paytab">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="benefit-payment" role="tabpanel"
                                aria-labelledby="benefit-payment-tab">
                                @if (isset($payment_setting['is_benefit_enabled']) && $payment_setting['is_benefit_enabled'] == 'on')
                                    @if (isset($payment_setting['secret_api_key']) &&
                                            !empty($payment_setting['secret_api_key']) &&
                                            (isset($payment_setting['publishable_api_key']) && !empty($payment_setting['publishable_api_key'])))
                                        <form method="post"
                                            action="{{ route('store.benefit.initiate', $invoice->id) }}"
                                            class="require-validation" id="benefit-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_benefit"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="benefit_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_benefit">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="cashfree-payment" role="tabpanel"
                                aria-labelledby="cashfree-payment-tab">
                                @if (isset($payment_setting['is_cashfree_enabled']) && $payment_setting['is_cashfree_enabled'] == 'on')
                                    @if (isset($payment_setting['cashfree_api_key']) &&
                                            !empty($payment_setting['cashfree_api_key']) &&
                                            (isset($payment_setting['cashfree_secret_key']) && !empty($payment_setting['cashfree_secret_key'])))
                                        <form method="post"
                                            action="{{ route('store.cashfree.initiate', $invoice->id) }}"
                                            class="require-validation" id="cashfree-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_cashfree"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="cashfree_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_cashfree">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="aamarpay-payment" role="tabpanel"
                                aria-labelledby="aamarpay-payment-tab">
                                @if (isset($payment_setting['is_aamarpay_enabled']) && $payment_setting['is_aamarpay_enabled'] == 'on')
                                    @if (isset($payment_setting['aamarpay_store_id']) &&
                                            !empty($payment_setting['aamarpay_store_id']) &&
                                            (isset($payment_setting['aamarpay_signature_key']) && !empty($payment_setting['aamarpay_signature_key'])))
                                        <form method="post"
                                            action="{{ route('store.pay.aamarpay.payment', $invoice->id) }}"
                                            class="require-validation" id="aamarpay-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_aamarpay"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="aamarpay_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_aamarpay">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="paytr-payment" role="tabpanel"
                                aria-labelledby="paytr-payment-tab">
                                @if (isset($payment_setting['is_paytr_enabled']) && $payment_setting['is_paytr_enabled'] == 'on')
                                    @if (isset($payment_setting['paytr_merchant_id']) &&
                                            !empty($payment_setting['paytr_merchant_id']) &&
                                            (isset($payment_setting['paytr_merchant_key']) && !empty($payment_setting['paytr_merchant_key'])))
                                        <form method="post"
                                            action="{{ route('paytr.invoice.payment', $invoice->id) }}"
                                            class="require-validation" id="paytr-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_paytr" required
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="paytr_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_paytr">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="midtrans-payment" role="tabpanel"
                                aria-labelledby="midtrans-payment-tab">
                                @if (isset($payment_setting['is_midtrans_enabled']) && $payment_setting['is_midtrans_enabled'] == 'on')
                                    @if (isset($payment_setting['midtrans_secret_key']) && !empty($payment_setting['midtrans_secret_key']))
                                        <form method="post" action="{{ route('invoice.with.midtrans') }}"
                                            class="require-validation" id="midtrans-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_midtrans"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="midtrans_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_midtrans">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="xendit-payment" role="tabpanel"
                                aria-labelledby="xendit-payment-tab">
                                @if (isset($payment_setting['is_xendit_enabled']) && $payment_setting['is_xendit_enabled'] == 'on')
                                    @if (isset($payment_setting['xendit_api_key']) &&
                                            !empty($payment_setting['xendit_api_key']) &&
                                            (isset($payment_setting['xendit_token']) && !empty($payment_setting['xendit_token'])))
                                        <form method="post" action="{{ route('invoice.with.xendit') }}"
                                            class="require-validation" id="xednit-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_xendit" required
                                                            min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="xendit_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_xendit">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="tab-pane fade" id="yookassa-payment" role="tabpanel"
                                aria-labelledby="yookassa-payment-tab">
                                @if (isset($payment_setting['is_yookassa_enabled']) && $payment_setting['is_yookassa_enabled'] == 'on')
                                    @if (isset($payment_setting['yookassa_shop_id']) &&
                                            !empty($payment_setting['yookassa_shop_id']) &&
                                            (isset($payment_setting['yookassa_secret_key']) && !empty($payment_setting['yookassa_secret_key'])))
                                        <form method="post" action="{{ route('invoice.with.yookassa') }}"
                                            class="require-validation" id="khalti-form">
                                            @csrf
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-12">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input type="number" class="form-control input_yookassa"
                                                            required min="0" name="amount"
                                                            value="{{ $invoice->getDue() }}" step="0.01"
                                                            max="{{ $invoice->getDue() }}" id="yookassa_amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" id="invoice_id">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group mt-3 text-end">
                                                <input type="submit" value="{{ __('Make Payment') }}"
                                                    class="btn btn-print-invoice btn-primary m-r-10"
                                                    id="pay_with_yookassa">
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            {{-- Khalti --}}
                            <div class="tab-pane fade" id="khalti-payment" role="tabpanel"
                                aria-labelledby="khalti-payment-tab">
                                <div class="card-body">
                                    @if (isset($payment_setting['is_khalti_enabled']) && $payment_setting['is_khalti_enabled'] == 'on')
                                        @if (isset($payment_setting['khalti_secret_key']) && !empty($payment_setting['khalti_secret_key']))
                                            <form method="post" action="{{ route('invoice.with.khalti') }}"
                                                class="require-validation" id="khalti-payment-form">
                                                @csrf
                                                <div class="row">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-3">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control khalti_amount" required="required"
                                                            min="0" name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id" class="khalti_invoice_id">
                                                    </div>
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <button class="btn btn-print-invoice btn-sm btn-primary m-r-10"
                                                        type="submit" id="pay_with_khalti">
                                                        {{ __('Make Payment') }}
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            {{-- Ozow --}}
                            <div class="tab-pane fade" id="ozow-payment" role="tabpanel"
                                aria-labelledby="ozow-payment-tab">
                                <div class="card-body">
                                    @if (isset($payment_setting['is_ozow_enabled']) && $payment_setting['is_ozow_enabled'] == 'on')
                                        @if (isset($payment_setting['company_ozow_api_key']) && !empty($payment_setting['company_ozow_api_key']))
                                            <form method="post"
                                                action="{{ route('invoice.pay.with.ozow', [$invoice->id]) }}"
                                                class="require-validation" id="ozow-payment-form">
                                                @csrf
                                                <div class="row">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-3">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10"
                                                        id="ozow">
                                                </div>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            {{-- Authorizenet --}}
                            <div class="tab-pane fade" id="authorizenet-payment" role="tabpanel"
                                aria-labelledby="authorizenet-payment-tab">
                                <div class="card-body">
                                    @if (isset($payment_setting['is_authorizenet_enabled']) && $payment_setting['is_authorizenet_enabled'] == 'on')
                                        @if (isset($payment_setting['merchant_login_id']) && !empty($payment_setting['merchant_login_id']))
                                            <form method="post"
                                                action="{{ route('invoice.pay.with.authorizenet', [$invoice->id]) }}"
                                                class="require-validation" id="authorizenet-payment-form">
                                                @csrf
                                                <div class="row">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-3">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required" min="0"
                                                            name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10"
                                                        id="authorizenet">
                                                </div>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            {{-- Tap --}}
                            <div class="tab-pane fade" id="tap-payment" role="tabpanel"
                                aria-labelledby="tap-payment-tab">
                                <div class="card-body">
                                    @if (isset($payment_setting['is_tap_enabled']) && $payment_setting['is_tap_enabled'] == 'on')
                                        @if (isset($payment_setting['company_tap_secret_key']) && !empty($payment_setting['company_tap_secret_key']))
                                            <form method="post" action="{{ route('invoice.pay.with.tap', [$invoice->id]) }}"
                                                class="require-validation" id="tap-payment-form">
                                                @csrf
                                                <div class="row">
                                                    <label for="amount"
                                                        class="col-form-label">{{ __('Amount') }}</label>
                                                    <div class="input-group col-md-3">
                                                        <div class="input-group-text">
                                                            {{ isset($payment_setting['currency_symbol']) ? $payment_setting['currency_symbol'] : '$' }}
                                                        </div>
                                                        <input class="form-control" required="required"
                                                            min="0" name="amount" type="number"
                                                            value="{{ $invoice->getDue() }}" min="0"
                                                            step="0.01" max="{{ $invoice->getDue() }}"
                                                            id="amount">
                                                        <input type="hidden" value="{{ $invoice->id }}"
                                                            name="invoice_id">
                                                    </div>
                                                </div>
                                                <div class="col-12 form-group mt-3 text-end">
                                                    <input type="submit" value="{{ __('Make Payment') }}"
                                                        class="btn btn-print-invoice  btn-primary m-r-10"
                                                        id="tap">
                                                </div>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
