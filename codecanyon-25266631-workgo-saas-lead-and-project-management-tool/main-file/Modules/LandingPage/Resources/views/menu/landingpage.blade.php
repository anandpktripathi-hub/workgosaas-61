<li class="dash-item dash-hasmenu {{ (Request::segment(1) == 'landingpage' || Request::segment(1) == 'custom_page' || Request::segment(1) == 'homesection' || Request::segment(1) == 'features' || Request::segment(1) == 'discover' || Request::segment(1) == 'screenshots' || Request::segment(1) == 'pricing_plan' || Request::segment(1) == 'faq' || Request::segment(1) == 'testimonials' || Request::segment(1) == 'join_us') ? ' active' : '' }}">
    <a href="{{ route('landingpage.index') }}" class="dash-link">
        <span class="dash-micon"><i class="ti ti-license"></i></span><span class="dash-mtext">{{__('Landing Page')}}</span>
    </a>
</li>
