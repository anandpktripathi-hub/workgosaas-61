@php
    $settings_data = \App\Models\Utility::settings($estimation->id);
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
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
    <title>New York - invoice</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">


    <style type="text/css">
        :root {
            --theme-color: #be0028;
            --white: #ffffff;
            --black: #000000;
        }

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
            border-top: 1px solid {{ $color == '#ffffff' ? 'black' : $color }};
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
    <div class="invoice-preview-main">
        <div class="invoice-header">
            <table class="vertical-align-top">
                <tbody>
                    <tr>
                        <td>
                            <h3
                                style=" display: inline-block; text-transform: uppercase; font-size: 40px; font-weight: bold; border-top: 5px solid {{ $color == '#ffffff' ? 'black' : $color }}; color: {{ $color == '#ffffff' ? 'black' : $color }}; padding-top: 10px;">
                                {{ __('estimation') }}</h3>
                            <div class="view-qrcode" style="margin-top: 5px; margin-left: 0; margin-right: 0;">
                                @if($settings['is_qr_estimation_enabled'] == 'on')
                                    <p> {!! DNS2D::getBarcodeHTML(
                                        route('pay.invoice', \Illuminate\Support\Facades\Crypt::encrypt($estimation->id)),
                                        'QRCODE',
                                        2,
                                        2,
                                    ) !!}</p>
                                @else
                                @endif
                            </div>
                        </td>
                        <td class="text-right">
                            <img class="invoice-logo" src="{{ $img }}" alt="">
                        </td>

                    </tr>
                </tbody>
            </table>
            <table class="vertical-align-top">
                <tbody>
                    <tr>
                        <td>
                            <p>
                                <b style="color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                    {{ __('FROM:') }}</b><br>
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
                            </p>
                        </td>
                        <td>
                            <table class="no-space">
                                <tbody>
                                    <tr>
                                        <td style="color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                            <b>{{ __('Number:') }}</b>
                                        </td>
                                        <td class="text-right">
                                            {{ \App\Models\Utility::estimateNumberFormat($estimation->estimation_id) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: {{ $color == '#ffffff' ? 'black' : $color }};">
                                            <b>{{ __('Issue Date:') }}</b>
                                        </td>
                                        <td class="text-right">
                                            {{ \App\Models\Utility::dateFormat($estimation->issue_date) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">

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
                        <td>
                            <strong
                                style="margin-bottom: 10px; color: {{ $color == '#ffffff' ? 'black' : $color }}; display:block;">{{ __('Bill To:') }}</strong>
                            <p>
                                {{ $client->name }}<br>
                                {{ $client->email }}
                            </p>
                        </td>
                        <td class="text-right">
                            <strong
                                style="margin-bottom: 10px; display:block; color: {{ $color == '#ffffff' ? 'black' : $color }}">{{ __('Ship To:') }}</strong>
                            <p>
                                {{ $client->name }}<br>
                                {{ $client->email }}
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="add-border invoice-summary" style="margin-top: 30px;">
                <thead style="color: {{ $color == '#ffffff' ? 'black' : $color }};">
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('Item') }}</th>
                        <th>{{ __('Quantity') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th style="float: right">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @if (isset($estimation->getProducts) && count($estimation->getProducts) > 0)
                            @foreach ($estimation->getProducts as $key => $item)
                    <tr>
                        <td><span>{{ $key + 1 }}</span></td>
                        <td></td>
                        <td>{{ $item->quantity }}</td>
                        <td style="border-right: 1px soli">{{ $usr->priceFormat($item->price) }}</td>
                        <td style="float:right">{{ $usr->priceFormat($item->price * $item->quantity) }}</td>
                    </tr>
                    @endforeach
                    @endif
                    </tr>
                    <tr class="total">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>{{ __('Subtotal') }}:</td>
                        <td>{{ $usr->priceFormat($estimation->getSubTotal()) }}</td>
                    </tr>
                    <tr class="total" style="border-top: 0px">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>{{ __('Discount') }}:</td>
                        <td>{{ $usr->priceFormat($estimation->discount) }}</td>
                    </tr>
                    @if ($estimation->getTax())
                        <tr class="total" style="border-top: 0px">
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{ $estimation->tax->name }} ({{ $estimation->tax->rate }}%):</td>
                            <td>{{ $usr->priceFormat($estimation->getTax()) }}</td>
                        </tr>
                    @endif
                    <tr class="total"
                        style="border-top: 0px solid {{ $border_color }}; border-bottom: 0px solid {{ $border_color }}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="background: {{ $color == '#ffffff' ? 'black' : $color }}; color: #ffffff">
                            <h2>{{ __('Total') }}:</h2>
                        </td>
                        <td style="background: {{ $color == '#ffffff' ? 'black' : $color }}; color: #ffffff;">
                            <h2>{{ $usr->priceFormat($estimation->getSubTotal() - $estimation->discount + $estimation->getTax()) }}
                            </h2>
                        </td>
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
        @include('estimations.script');
    @endif
</body>

</html>
