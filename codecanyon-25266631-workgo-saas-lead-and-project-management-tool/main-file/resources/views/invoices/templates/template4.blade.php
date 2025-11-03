@php
    $settings_data = \App\Models\Utility::settings($invoice->id);
    $logo = asset(Storage::url('logo/'));
    $layout_setting = App\Models\Utility::settings();
    $SITE_RTL = 'off';
    if (!empty($layout_setting['SITE_RTL'])) {
        $SITE_RTL = $layout_setting['SITE_RTL'];
    }
@endphp
<!DOCTYPE html>
<html lang="en" dir="{{ $settings_data['SITE_RTL'] == 'on' ? 'rtl' : '' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Lato&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
    <style type="text/css">
        body {
            font-family: 'Lato', sans-serif;
        }

        p,
        li,
        ul,
        ol {
            margin: 0;
            padding: 0;
            list-style: none;
            line-height: 1.5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table tr th {
            padding: 0.75rem;
            text-align: left;
        }

        table tr td {
            padding: 0.75rem;
            text-align: left;
        }

        table th small {
            display: block;
            font-size: 12px;
        }

        .invoice-preview-main {
            max-width: 700px;
            width: 100%;
            margin: 0 auto;
            background: #ffff;
            box-shadow: 0 0 10px #ddd;
        }

        .invoice-logo {
            max-width: 200px;
            width: 100%;
        }

        .invoice-header table td {
            padding: 15px 30px;
        }

        .text-right {
            text-align: right;
        }

        .no-space tr td {
            padding: 0;
        }

        .vertical-align-top td {
            vertical-align: top;
        }

        .view-qrcode {
            max-width: 114px;
            height: 114px;
            margin-left: auto;
            margin-top: 15px;
            background: var(--white);
        }

        .view-qrcode img {
            width: 100%;
            height: 100%;
        }

        .invoice-body {
            padding: 30px 25px 0;
        }

        table.add-border tr {
            border-top: 1px solid var(--theme-color);
        }

        tfoot tr:first-of-type {
            border-bottom: 1px solid var(--theme-color);
        }

        .total-table tr:first-of-type td {
            padding-top: 0;
        }

        .total-table tr:first-of-type {
            border-top: 0;
        }

        .sub-total {
            padding-right: 0;
            padding-left: 0;
        }

        .border-0 {
            border: none !important;
        }

        .invoice-summary td,
        .invoice-summary th {
            font-size: 13px;
            font-weight: 600;
        }

        .total-table td:last-of-type {
            width: 146px;
        }

        .invoice-footer {
            padding: 15px 20px;
        }

        .itm-description td {
            padding-top: 0;
        }

        html[dir="rtl"] table tr td,
        html[dir="rtl"] table tr th {
            text-align: right;
        }

        html[dir="rtl"] .text-right {
            text-align: left;
        }

        html[dir="rtl"] .view-qrcode {
            margin-left: 0;
            margin-right: auto;
        }

        p:not(:last-of-type) {
            margin-bottom: 15px;
        }

        .invoice-summary p {
            margin-bottom: 0;
        }

        table tr td:last-child {
            text-align: right;
        }

        table .total td:nth-child(2) {
            text-align: right;
        }
    </style>
    @if ($SITE_RTL == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}">
    @endif
</head>

<body>

    @if (Auth::check())
        @php
            $usr = Auth::user();
        @endphp
    @else
        @php
            $usr = $users;
        @endphp
    @endif
    @php
        $border_color = $color == '#ffffff' ? 'black' : $color;
    @endphp

    <div class="invoice-preview-main" id="boxes">
        <div class="invoice-header">
            <table class="vertical-align-top">
                <tbody>
                    <tr>
                        <td>
                            <h3
                                style="margin-bottom: 10px; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                {{ __('INVOICE') }}</h3>
                            <p> {!! DNS2D::getBarcodeHTML(
                                route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($invoice->id)),
                                'QRCODE',
                                2,
                                2,
                            ) !!}</p>
                        </td>

                        <td>
                            <img class="invoice-logo" src="{{ $img }}" alt="">

                            <table class="no-space">
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <p>
                                                @if ($settings['company_name'])
                                                    {{ $settings['company_name'] }}
                                                @endif
                                            </p>
                                            <p>
                                                @if ($settings['company_address'])
                                                    {{ $settings['company_address'] }}
                                                @endif
                                                @if ($settings['company_city'])
                                                    <br> {{ $settings['company_city'] }},
                                                    @endif @if ($settings['company_state'])
                                                        {{ $settings['company_state'] }}
                                                        @endif @if ($settings['company_zipcode'])
                                                            - {{ $settings['company_zipcode'] }}
                                                        @endif
                                                        @if ($settings['company_country'])
                                                            <br>{{ $settings['company_country'] }}
                                                        @endif
                                            </p>
                                        </td>
                                    </tr>


                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
        <div class="invoice-body">
            <table>
                <tbody>
                    <tr>
                        <td class="text-left">
                            <strong
                                style="margin-bottom: 10px; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">{{ __('Bill To:') }}</strong>
                            @if (isset($user) && !empty($user))
                                <p>{{ $user->name }}<br>
                                    {{ $user->email }}</p>
                            @else
                                <p>-</p>
                            @endif
                        </td>
                        <td class="text-right">
                            <table class="no-space">
                                <tbody>
                                    <tr>
                                        <td style="margin-bottom: 10px; float:right; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                            {{ __('Number:') }} </td>
                                        <td class="text-right">
                                            {{ \App\Models\Utility::invoiceNumberFormat($invoice->invoice_id) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="margin-bottom: 10px; float:right; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }}">{{ __('Project') }}:</td>
                                        <td class="text-right">{{ $invoice->project ? $invoice->project->name : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="margin-bottom: 10px; float:right; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                            {{ __('Issue Date:') }}</td>
                                        <td class="text-right">
                                            {{ \App\Models\Utility::dateFormat($invoice->issue_date) }}</td>
                                    </tr>
                                    <tr>
                                        <td
                                            style="margin-bottom: 10px; float:right; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                            {{ __('Issue Date:') }}</td>
                                        <td class="text-right">
                                            {{ \App\Models\Utility::dateFormat($invoice->due_date) }}</td>

                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        {{-- <td class="text-right"></td> --}}
                    </tr>
                </tbody>
            </table>
            <table class="invoice-summary" style="margin-top: 30px;">
                <thead>
                    <tr style="border-bottom:2px solid {{ $border_color }}; border-top:2px solid {{ $border_color }}">
                        <th>{{ __('#') }}</th>
                        <th>{{ __('Item') }}</th>
                        <th style="float: right">{{ __('Price') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($invoice->items) && count($invoice->items) > 0)
                        @foreach ($invoice->items as $key => $item)
                            <tr>
                                <td><span>{{ $key + 1 }}</span></td>
                                <td>{{ $item->iteam }}</td>
                                <td style="float:right">{{ $usr->priceFormat($item->price) }}</td>
                            </tr>
                        @endforeach
                    @endif
                    <tr class="total">
                        <td></td>
                        <td>{{ __('Subtotal') }}:</td>
                        <td>{{ $usr->priceFormat($invoice->getSubTotal()) }}</td>
                    </tr>
                    <tr class="total">
                        <td></td>
                        <td>{{ __('Discount') }}:</td>
                        <td>{{ $usr->priceFormat($invoice->discount) }}</td>
                    </tr>
                    @if ($invoice->getTax())
                        <tr class="total">
                            <td></td>
                            <td>{{ $invoice->tax->name }} ({{ $invoice->tax->rate }}%):</td>
                            <td>{{ $usr->priceFormat($invoice->getTax()) }}</td>
                        </tr>
                    @endif
                    <tr class="total">
                        <td></td>
                        <td
                            style="margin-bottom: 10px; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                            <h2>{{ __('Total') }}:</h2>
                        </td>
                        <td style="margin-bottom: 10px; color: {{ $color == '#ffffff' ? 'black' : $color }};">
                            <h2>{{ $usr->priceFormat($invoice->getSubTotal() - $invoice->discount + $invoice->getTax()) }}
                            </h2>
                        </td>
                    </tr>
                    <tr class="total">
                        <td></td>
                        <td>{{ __('Due Amount') }}:</td>
                        <td>{{ $usr->priceFormat($invoice->getDue()) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="invoice-footer">
                <b>{{ $settings['footer_title'] }}</b>
                <p>{{ $settings['footer_note'] }}</p>
            </div>
        </div>
    </div>

    @if (!isset($preview))
        @include('invoices.script');
    @endif
</body>

</html>
