{{ Form::open(['url' => 'plans', 'enctype' => 'multipart/form-data', 'class'=>'needs-validation','novalidate']) }}
@php
    $chatgpt_key = Utility::settings();
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_key['chatgpt_key']) && !empty($chatgpt_key['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true"
                    data-url="{{ route('generate', ['plans']) }}" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="{{ __('Generate') }}" data-title="{{ __('Generate Plan Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, ['class' => 'form-control ', 'placeholder' => __('Enter Plan Name'), 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('price', __('Price'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::number('price', null, ['class' => 'form-control', 'placeholder' => __('Enter Plan Price'), 'required' => 'required'  ]) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('duration', __('Duration'), ['class' => 'form-label']) }}<x-required></x-required>
            {!! Form::select('duration', $arrDuration, null, ['class' => 'form-select', 'required' => 'required','placeholder' => __('Enter Plan Duration')]) !!}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('max_users', __('Maximum Users'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::number('max_users', null, ['class' => 'form-control', 'required' => 'required','placeholder' => __('Enter Plan Maximum Users')]) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('max_clients', __('Manimum Clients'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::number('max_clients', null, ['class' => 'form-control', 'required' => 'required','placeholder' => __('Enter Plan Manimum Clients')]) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('max_projects', __('Maximum Projects'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::number('max_projects', null, ['class' => 'form-control', 'required' => 'required','placeholder' => __('Enter Plan Maximum Projects')]) }}
            <span class="small">{{ __('Note: "-1" for Unlimited') }}</span>
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('Storage Limit', __('Storage Limit'), ['class' => 'form-label']) }}<x-required></x-required>
            <div class="input-group">
                <input type="text" class="form-control" name="storage_limit" placeholder="Enter Plan Storage Limit" required>
                <div class="input-group-append">
                    <span class="input-group-text">{{ __('MB') }}</span>
                </div>
            </div>
            <span class="small">{{ __('Note: upload size (In MB)') }}</span>
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('Enable ChatGPT', __('Enable ChatGPT'), ['class' => 'form-label']) }}
            <div class="form-check form-switch pt-2">
                <input type="hidden" name="enable_chatgpt" value="off">
                <input id="switch-shadow" class="form-check-input" name="enable_chatgpt" type="checkbox">
                <label class="form-check-label" for="switch-shadow"></label>
            </div>
        </div>

        <div class="col-md-6 form-group">
            {{ Form::label('trail', __('Trial is enable (on \ off)'), ['class' => 'form-label']) }}
            <div class="form-check form-switch pt-2">
                <input type="hidden" name="plan_trial_enable" value="off">
                <input type="checkbox" name="plan_trial_enable" id="plan_trial_switch" class="form-check-input">
            </div>
        </div>

        <div class="col-md-6 form-group trial d-none">
            {{ Form::label('Trial Days', __('Trial Days'), ['class' => 'form-label']) }}
            {{ Form::number('trial_days', null, ['class' => 'form-control', 'id' => 'trial_days','placeholder' => __('Enter Plan Trial Days')]) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '3','placeholder' => __('Enter Plan Description')]) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
