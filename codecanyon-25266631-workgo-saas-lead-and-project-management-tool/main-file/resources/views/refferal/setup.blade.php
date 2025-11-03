<div class="col-xl-3">
    <div class="card">
        @if (\Auth::user()->type == 'super admin')
            <div class="list-group list-group-flush" id="useradd-sidenav">
                <a href="#transaction" id="transaction-tab" data-tab="transaction"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('Transaction') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#payout-request" id="payout-request-tab" data-tab="payout-request"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('Payout Request') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#settings" id="settings-tab" data-tab="settings"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('Settings') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
            </div>
        @elseif (\Auth::user()->type == 'company')
            <div class="list-group list-group-flush" id="useradd-sidenav">
                <a href="#guideline" id="guideline-tab" data-tab="guideline"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('GuideLine') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#referal-transaction" id="referal-transaction-tab" data-tab="referal-transaction"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('Referral Transaction') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
                <a href="#payout" id="payout-tab" data-tab="payout"
                    class="list-group-item list-group-item-action border-0 tab-link">{{ __('Payout') }}
                    <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                </a>
            </div>
        @endif
    </div>
</div>
