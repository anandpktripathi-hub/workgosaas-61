@php
    $unseenCounter = App\Models\ChMessage::where('to_id', Auth::user()->id)
        ->where('seen', 0)
        ->count();
    $unseen_count = DB::select('SELECT from_id, COUNT(*) AS totalmasseges FROM ch_messages WHERE seen = 0 GROUP BY from_id');

    $logo = \App\Models\Utility::get_file('productimages/');
    $SITE_RTL = App\Models\Utility::getValByName('SITE_RTL');
    $layout_setting = \App\Models\Utility::settings();
    $setting = Utility::settings();

    $SITE_RTL = 'off';
    if (!empty($layout_setting['SITE_RTL'])) {
        $SITE_RTL = $layout_setting['SITE_RTL'];
    }
@endphp
<!-- [ Header ] start -->
<header
    class="dash-header light-sidebar {{ $layout_setting['is_sidebar_transperent'] == 'off' && $layout_setting['SITE_RTL'] != 'on' ? '' : 'transprent-bg' }} ">
    <div class="header-wrapper">
        <div class="me-auto dash-mob-drp">
            <ul class="list-unstyled">
                <li class="dash-h-item mob-hamburger">
                    <a href="#!" class="dash-head-link" id="mobile-collapse">
                        <div class="hamburger hamburger--arrowturn">
                            <div class="hamburger-box">
                                <div class="hamburger-inner"></div>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="dropdown dash-h-item drp-company">
                    <a class="dash-head-link dropdown-toggle arrow-none me-sm-0 me-1" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <span class="theme-avtar">
                            <img src="{{ !empty(\Auth::user()->avatar) ? $logo . \Auth::user()->avatar : $logo . 'avatar.png' }}"
                                class="header-avtar rounded border-2 border border-primary" style="width:35px; height:35px;">
                        </span>
                        <span class="hide-mob ms-2">{{ __('Hi,') }} {{ Auth::user()->name }}!
                        </span>
                        <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown">
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="ti ti-user"></i>
                            <span>{{ __('My Profile') }}</span>
                        </a>
                        <a href="{{ route('logout') }}" class="dropdown-item"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="ti ti-power"></i>
                            <span>{{ __('Logout') }}</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf</form>
                    </div>
                </li>
            </ul>
        </div>

        <div class="ms-auto">
            <ul class="list-unstyled">
                @impersonating($guard = null)
                    <li class="dropdown dash-h-item drop-company">
                        <a class="btn btn-danger btn-sm me-sm-2 me-1 exit-btn" href="{{ route('exit.admin') }}">
                            <i class="ti ti-ban"></i>
                           <span> {{ __('Exit Company Login') }} </span>
                        </a>
                    </li>
                @endImpersonating
                @php
                    $unseenCounter = App\Models\ChMessage::where('to_id', Auth::user()->id)
                        ->where('seen', 0)
                        ->count();
                @endphp
                @if (\Auth::user()->type != 'super admin' && \Auth::user()->type != 'client')
                    <li class="dash-h-item">
                        <a class="dash-head-link m-0" href="{{ url('/chats') }}">
                            <i class="ti ti-message-circle"></i>
                            <span
                                class="bg-danger dash-h-badge message-counter custom_messanger_counter">{{ $unseenCounter }}<span
                                    class="sr-only"></span>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->type != 'super admin' && Auth::user()->type != 'client')
                    <li class="dropdown dash-h-item drp-notification">
                        <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button"aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-message-2"></i>
                            <span
                                class="bg-danger dash-h-badge message-counter custom_messanger_counter">{{ $unseenCounter }}<span
                                    class="sr-only"></span>
                        </a>
                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                            <div class="noti-header">
                                <h5 class="m-0">{{ __('Messages') }}</h5>
                                <a href="#"
                                    class="dash-head-link mark_all_as_read_message">{{ __('Clear All') }}</a>
                            </div>
                            <div class="noti-body  dropdown-list-message-msg ">
                                <table class="count-listOfContacts">

                                    @foreach (array_reverse($unseen_count) as $key)
                                        @php
                                            $last = App\Models\User::find($key->from_id);
                                            $unseen = App\Models\ChMessage::where('to_id', Auth::user()->id)
                                                ->where('from_id', $key->from_id)
                                                ->where('seen', 0)
                                                ->count();
                                        @endphp
                                        @if ($unseen > 0)
                                            <a class="row py-2" id="msg-btn" href={{ url('/chats', $last->id) }}>

                                                <div class="col-5"> {{ $last->name }} </div>
                                                <div class="col-6 d-flex justify-content-end">{{ $unseen }}</div>
                                            </a>
                                        @endif
                                    @endforeach
                                </table>
                            </div>
                            <div class="noti-footer">
                                <div class="d-grid">
                                    <a href="{{ route('chats') }}"
                                        class="btn dash-head-link justify-content-center text-primary mx-0">View all</a>
                                </div>
                            </div>
                        </div>
                    </li>
                @endif

                @if (\Auth::user()->type != 'super admin')
                    <li class="dropdown dash-h-item drp-notification">
                        <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button"aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-bell"></i>
                            <span class="bg-danger dash-h-badge notification-toggle"><span
                                    class="sr-only"></span></span>
                        </a>
                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end notification-dropdown"
                            style="overflow-y: auto;">
                            <div class="noti-header">
                                <h5 class="m-0">{{ __('Notifications') }}</h5>
                                <a href="#" class="dash-head-link mark_all_as_read">{{ __('Clear All') }}</a>
                            </div>
                            <div class="noti-body" id="notification-list">
                                @php
                                    $notifications = \Auth::user()->notifications();
                                @endphp
                                @foreach ($notifications as $notification)
                                    {!! $notification->toHtml() !!}
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endif

                @php($currantLang = basename(App::getLocale()))

                <li class="dropdown dash-h-item drp-language">
                    <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button"aria-haspopup="false" aria-expanded="false" id="dropdownLanguage">
                        <i class="ti ti-world nocolor"></i>
                        @foreach (\App\Models\Utility::languages() as $code => $lang)
                            <span class="drp-text hide-mob"
                                style="margin-left: 2px;">{{ $currantLang == $code ? Str::ucfirst($lang) : '' }}</span>
                        @endforeach
                        <i class="ti ti-chevron-down drp-arrow nocolor"></i>
                    </a>
                    <div class="dropdown-menu dash-h-dropdown dropdown-menu-end" aria-labelledby="dropdownLanguage">
                        {{-- @foreach (App\Models\Utility::languages() as $lang)
                            <a href="{{route('change.language',$lang)}}" class="dropdown-item {{(basename(App::getLocale()) == $lang) ? 'text-danger' : '' }}">{{Str::upper($lang)}}</a>
                        @endforeach --}}
                        @foreach (App\Models\Utility::languages() as $code => $lang)
                            <a href="{{ route('change.language', $code) }}"
                                class="dropdown-item {{ $currantLang == $code ? 'text-primary' : '' }}">
                                <span>{{ Str::ucFirst($lang) }}</span>
                            </a>
                        @endforeach
                        @can('create language')
                            <div class="dropdown-divider m-0"></div>
                            <a href="{{ route('manage.language', [basename(App::getLocale())]) }}"
                                class="dropdown-item text-primary">{{ __('Manage Language') }}</a>
                            <a href="#" class="dropdown-item text-primary" data-ajax-popup="true"
                                data-title="{{ __('Create Language') }}" data-url="{{ route('create.language') }}"
                                data-bs-placement="top">{{ __('Create Language') }}</a>
                        @endcan
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
