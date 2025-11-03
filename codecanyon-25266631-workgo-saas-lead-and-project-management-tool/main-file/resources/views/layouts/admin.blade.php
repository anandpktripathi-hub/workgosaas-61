@php
    $logo = asset(Storage::url('logo/'));
    $favicon = App\Models\Utility::getValByName('company_favicon');
    // $color = App\Models\Utility::getValByName('theme_color');
    $SITE_RTL = App\Models\Utility::getValByName('SITE_RTL');
    // $layout_setting = App\Models\Utility::getLayoutsSetting();
    // $settings = App\Models\Utility::getsettingsById(\Auth::user()->id);
    $settings = App\Models\Utility::settings();
    $pusher_setting = App\Models\Utility::getsettingsById(1);
    //for get meta tag data
    // $meta = DB::table('settings')->where('created_by', '=', \Auth::user()->id)->get();
    // foreach ($meta as $row) {
    //         $settings[$row->name] = $row->value;
    // }
    $color = !empty($settings['color']) ? $settings['color'] : 'theme-3';

    $dark_mode = 'off';
    if (!empty($settings['dark_mode'])) {
        $dark_mode = $settings['dark_mode'];
    }

    // $color = 'theme-3';
    // if (!empty($settings['theme_color'])) {
    //     $color = $settings['theme_color'];
    // }

    $SITE_RTL = 'off';
    if (!empty($settings['SITE_RTL'])) {
        $SITE_RTL = $settings['SITE_RTL'];
    }
    $data_table_lang = app()->getLocale();
    $app_url = env('APP_URL');
    $is_sidebar_transperent = 'off';
    if (!empty($settings['is_sidebar_transperent'])) {
        $is_sidebar_transperent = $settings['is_sidebar_transperent'];
    }
@endphp

<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $SITE_RTL == 'on' ? 'rtl' : '' }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Module --}}
    <meta name="keyword" content="{{ !empty($settings['meta_keyword']) ? $settings['meta_keyword'] : '' }}">
    <meta name="description" content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : '' }}">
    {{-- (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png') --}}
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ env('APP_URL') }}">
    <meta property="og:title" content="{{ !empty($settings['meta_keyword']) ? $settings['meta_keyword'] : '' }}">
    <meta property="og:description"
        content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : '' }}">
    <meta property="og:image"
        content="{{ asset('storage/meta/' . (isset($settings['meta_image']) && !empty($settings['meta_image']) ? $settings['meta_image'] : '')) }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ env('APP_URL') }}">
    <meta property="twitter:title" content="{{ !empty($settings['meta_keyword']) ? $settings['meta_keyword'] : '' }}">
    <meta property="twitter:description"
        content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'meta_image.png' }}">
    <meta property="twitter:image"
        content="{{ isset($settings['meta_image']) && !empty($settings['meta_image']) ? $settings['meta_image'] : '' }}">

    <title>
        {{ App\Models\Utility::getValByName('header_text') ? App\Models\Utility::getValByName('header_text') : config('app.name', 'WorkGo SaaS') }}
        &dash; @yield('page-title')</title>
    <link rel="icon" href="{{ $logo . '/' . (isset($favicon) && !empty($favicon) ? $favicon : 'favicon.png') }}"
        type="image/x-icon">
    @stack('css-page')

    <!-- font css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('public/custom/libs/@fortawesome/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/bootstrap-switch-button.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/custom/libs/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('public/custom/libs/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/custom/libs/summernote/summernote-bs4.css') }}">
    <!-- vendor css -->

    {{-- theme customizer style --}}
    <style>
        :root {
            --color-customColor: <?=$color ?>;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/custom-color.css') }}">

    @if ($SITE_RTL == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}">
    @endif
    @if ($dark_mode == 'on')
        <link rel="stylesheet" href="{{ asset('assets/css/style-dark.css') }}" id="main-style-link">
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
    @endif

    <style>
        [dir="rtl"] .dash-sidebar {
            left: auto !important;
        }

        [dir="rtl"] .dash-header {
            left: 0;
            right: 280px;
        }

        [dir="rtl"] .dash-header:not(.transprent-bg) .header-wrapper {
            padding: 0 0 0 30px;
        }

        [dir="rtl"] .dash-header:not(.transprent-bg):not(.dash-mob-header)~.dash-container {
            margin-left: 0px !important;
        }

        [dir="rtl"] .me-auto.dash-mob-drp {
            margin-right: 10px !important;
        }

        [dir="rtl"] .me-auto {
            margin-left: 10px !important;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('assets/css/customizer.css') }}">
    <!-- custom css -->
    <link rel="stylesheet" href="{{ asset('public/custom/css/custom.css') }}">
    <meta name="url" content="{{ url('') . '/' . config('chatify.routes.prefix') }}"
        data-user="{{ Auth::user()->id }}">
    <script src='https://unpkg.com/nprogress@0.2.0/nprogress.js'></script>
</head>
@php
    if (isset($settings['color_flag']) && $settings['color_flag'] == 'true') {
        $color = 'custom-color';
    }
@endphp

<body class="{{ !empty($color) ? $color : 'theme-3' }}">
    <input type="hidden" id="path_admin" value="{{ url('/') }}">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ navigation menu ] start -->
    @include('partials.admin.menu')
    <!-- [ Header ] start -->
    @include('partials.admin.header')
    <!-- [ Main Content ] start -->
    <div class="dash-container">
        <div class="dash-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12 col-12">
                            <div class="row gap-sm-0 gap-3 align-items-center">
                                <div class="col-sm-6 col-12">
                                    <div class="page-header-title">
                                        <h4 class="m-b-10">@yield('page-title')</h4>
                                    </div>
                                    @if (Request::route()->getName() != 'dashboard')
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a
                                                    href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
                                            @yield('breadcrumb')
                                        </ul>
                                    @endif
                                </div>
                                <div class="col-sm-6 col-12 d-flex justify-content-end">
                                    @yield('action-button')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <!-- [ Main Content ] start -->
            @yield('content')
        </div>
        <footer class="dash-footer">
            <div class="footer-wrapper">
                <div class="py-1">
                    <p class="mb-0"> &copy; {{ date('Y') }}
                        {{ Utility::getValByName('') ? Utility::getValByName('footer_text') : config('app.name', 'WorkGo') }}
                    </p>
                </div>
            </div>
        </footer>
    </div>
    <!-- [ Main Content ] end -->


    <!-- Modal -->

    <div class="modal fade" id="commonModal" tabindex="-1" role="dialog" aria-labelledby="commonModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commonModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-inner-data modal-body">

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="commonModalOver" tabindex="-1" role="dialog" aria-labelledby="commonModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commonModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>

    <input type="checkbox" class="d-none" id="cust-theme-bg"
        {{ Utility::getValByName('is_sidebar_transperent') == 'on' ? 'checked' : '' }} />
    <input type="checkbox" class="d-none" id="cust-darklayout"
        {{ Utility::getValByName('dark_mode') == 'on' ? 'checked' : '' }} />

    <!-- General JS Scripts -->

    <script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
    <script src="{{ asset('public/custom/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/dash.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/main.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap-switch-button.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/progressbar.js/dist/progressbar.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/chart/Chart.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/chart/Chart.extension.js') }}"></script>
    <script src="{{ asset('public/custom/libs/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('public/custom/libs/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ url('public/custom/js/jquery.form.js') }}"></script>
    <script src="{{ asset('public/custom/libs/summernote/summernote-bs4.js') }}"></script>
    <script>
        var toster_pos = "{{ $SITE_RTL == 'on' ? 'left' : 'right' }}";

        $(document).ready(function() {
            $('.summernote').summernote({
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough']],
                    ['list', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'unlink']],
                ],
                height: 250,
            });
        });
    </script>
    <script src="{{ asset('public/custom/js/custom.js') }}"></script>
    {{--
@if (App\Models\Utility::getValByName('gdpr_cookie') == 'on')
<script type="text/javascript">

    var defaults = {
    'messageLocales': {
        /*'en': 'We use cookies to make sure you can have the best experience on our website. If you continue to use this site we assume that you will be happy with it.'*/
        'en': "{{App\Models\Utility::getValByName('cookie_text')}}"
    },
    'buttonLocales': {
        'en': 'Ok'
    },
    'cookieNoticePosition': 'bottom',
    'learnMoreLinkEnabled': false,
    'learnMoreLinkHref': '/cookie-banner-information.html',
    'learnMoreLinkText': {
      'it': 'Saperne di più',
      'en': 'Learn more',
      'de': 'Mehr erfahren',
      'fr': 'En savoir plus'
    },
    'buttonLocales': {
      'en': 'Ok'
    },
    'expiresIn': 30,
    'buttonBgColor': '#d35400',
    'buttonTextColor': '#fff',
    'noticeBgColor': '#000',
    'noticeTextColor': '#fff',
    'linkColor': '#009fdd'
};
</script> --}}
    {{-- <script src="{{ asset('custom/js/cookie.notice.js')}}"></script> --}}
    {{-- @endif --}}


    {{-- Pusher JS --}}
    @if (\Auth::user()->type != 'super admin')
        <script src="https://js.pusher.com/5.0/pusher.min.js"></script>
        <script>
            $(document).ready(function() {
                pushNotification('{{ Auth::id() }}');
            });

            function pushNotification(id) {

                // ajax setup form csrf token
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // Enable pusher logging - don't include this in production
                Pusher.logToConsole = false;

                var pusher = new Pusher('{{ $pusher_setting['pusher_app_key'] }}', {
                    cluster: '{{ $pusher_setting['pusher_app_cluster'] }}',
                    forceTLS: true
                });

                var channel = pusher.subscribe('send_notification');
                channel.bind('notification', function(data) {
                    if (id == data.user_id) {
                        $(".notification-toggle").addClass('dots');
                        $(".notification-dropdown #notification-list").prepend(data.html);
                    }
                });

                // Pusher Message
                var msgChannel = pusher.subscribe('my-channel');
                msgChannel.bind('my-chat', function(data) {
                    console.log(data);
                    if (id == data.to) {
                        getChat();
                    }
                });
            }

            // Mark As Read Notification
            $(document).on("click", ".mark_all_as_read", function() {
                $.ajax({
                    url: '{{ route('notification.seen', \Auth::user()->id) }}',
                    type: "get",
                    cache: false,
                    success: function(data) {
                        $('.notification-dropdown #notification-list').html('');
                        $(".notification-toggle").removeClass('dots');
                    }
                })
            });

            // Get chat for top ox

            function getChat() {
                $.ajax({
                    url: '{{ route('message.data') }}',
                    type: "get",
                    cache: false,
                    success: function(data) {
                        if (data.length != 0) {
                            $(".message-toggle-msg").addClass('dots');
                            $(".dropdown-list-message-msg").html(data);
                        }
                    }
                })
            }

            getChat();

            $(document).on("click", ".mark_all_as_read_message", function() {
                $.ajax({
                    url: '{{ route('message.seen') }}',
                    type: "get",
                    cache: false,
                    success: function(data) {
                        $('.dropdown-list-message-msg').html('');
                        $(".message-toggle-msg").removeClass('dots');
                    }
                })
            });

            $(document).on("click", ".mark_all_as_read", function() {
                $.ajax({
                    url: '{{ route('notification.seen', \Auth::user()->id) }}',
                    type: "get",
                    cache: false,
                    success: function(data) {
                        $('.notification-dropdown .dropdown-list-icons').html('');
                        $(".notification-toggle").removeClass('dots');
                    }
                })
            });
        </script>
    @endif

    <script>
        var date_picker_locale = {
            format: 'YYYY-MM-DD',
            daysOfWeek: [
                "{{ __('Sun') }}",
                "{{ __('Mon') }}",
                "{{ __('Tue') }}",
                "{{ __('Wed') }}",
                "{{ __('Thu') }}",
                "{{ __('Fri') }}",
                "{{ __('Sat') }}"
            ],
            monthNames: [
                "{{ __('January') }}",
                "{{ __('February') }}",
                "{{ __('March') }}",
                "{{ __('April') }}",
                "{{ __('May') }}",
                "{{ __('June') }}",
                "{{ __('July') }}",
                "{{ __('August') }}",
                "{{ __('September') }}",
                "{{ __('October') }}",
                "{{ __('November') }}",
                "{{ __('December') }}"
            ],
        };

        $(document).ready(function() {
            if ($('.dataTable').length > 0) {

                const dataTable = new simpleDatatables.DataTable(".dataTable");

                /*
                            $(".dataTable").dataTable({
                                language: {
                                    "lengthMenu": "{{ __('Display') }} _MENU_ {{ __('records per page') }}",
                                    "zeroRecords": "{{ __('No data available in table') }}",
                                    "info": "{{ __('Showing page') }} _PAGE_ {{ __('of') }} _PAGES_",
                                    "infoEmpty": "{{ __('No page available') }}",
                                    "infoFiltered": "({{ __('filtered from') }} _MAX_ {{ __('total records') }})",
                                    "paginate": {
                                        "previous": "{{ __('Previous') }}",
                                        "next": "{{ __('Next') }}",
                                        "last": "{{ __('Last') }}"
                                    }
                                },
                            })*/
            }

            @if (Auth::user()->type != 'super admin')
                $(document).on('keyup', '.search_keyword', function() {
                    search_data($(this).val());
                });
            @endif
        })

        @if (Auth::user()->type != 'super admin')
            // Common main search
            var currentRequest = null;

            function search_data(keyword = '') {
                currentRequest = $.ajax({
                    url: '{{ route('search.json') }}',
                    data: {
                        keyword: keyword
                    },
                    beforeSend: function() {
                        if (currentRequest != null) {
                            currentRequest.abort();
                        }
                    },
                    success: function(data) {
                        $('.search-output').html(data);
                    }
                });
            }
        @endif
    </script>
    <script>
        $(document).ready(function() {
            cust_theme_bg();
            $('#dark_mode').trigger('dark_mode');
        });

        var themescolors = document.querySelectorAll(".themes-color > a");
        for (var h = 0; h < themescolors.length; h++) {
            var c = themescolors[h];
            c.addEventListener("click", function(event) {
                var targetElement = event.target;
                if (targetElement.tagName == "SPAN") {
                    targetElement = targetElement.parentNode;
                }
                var temp = targetElement.getAttribute("data-value");
                removeClassByPrefix(document.querySelector("body"), "theme-");
                document.querySelector("body").classList.add(temp);
            });
        }

        var custthemebg = document.querySelector("#is_sidebar_transperent");
        custthemebg.addEventListener("click", function() {
            if (custthemebg.checked) {
                document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.add("transprent-bg");
            } else {
                document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.remove("transprent-bg");
            }
        });

        function cust_theme_bg() {
            var custthemebg = document.querySelector("#is_sidebar_transperent");
            // custthemebg.addEventListener("click", function() {
            if (custthemebg.checked) {
                document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.add("transprent-bg");
            } else {
                document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.remove("transprent-bg");
            }
            // });
        }

        var custdarklayout = document.querySelector("#dark_mode");
        custdarklayout.addEventListener("click", function() {
            if (custdarklayout.checked) {
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style-dark.css') }}");
            } else {
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style.css') }}");
            }
        });

        function cust_darklayout() {
            var custdarklayout = document.querySelector("#dark_mode");
            // custdarklayout.addEventListener("click", function() {
            if (custdarklayout.checked) {
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style-dark.css') }}");
            } else {
                document
                    .querySelector("#main-style-link")
                    .setAttribute("href", "{{ asset('assets/css/style.css') }}");
            }
            // });
        }

        function removeClassByPrefix(node, prefix) {
            for (let i = 0; i < node.classList.length; i++) {
                let value = node.classList[i];
                if (value.startsWith(prefix)) {
                    node.classList.remove(value);
                }
            }
        }
    </script>
    @stack('script-page')

    @if ($message = Session::get('success'))
        <script>
            show_toastr('{{ __('Success') }}', '{!! $message !!}', 'success')
        </script>
    @endif

    @if ($message = Session::get('error'))
        <script>
            show_toastr('{{ __('Error') }}', '{!! $message !!}', 'error')
        </script>
    @endif

    @if ($message = Session::get('info'))
        <script>
            show_toastr('{{ __('Info') }}', '{!! $message !!}', 'info')
        </script>
    @endif
    @include('Chatify::layouts.footerLinks')
</body>
@if ($settings['cookie_consent'] == 'on')
    @include('layouts.cookie_consent')
@endif

</html>
