{{ Form::open(array('url' => 'estimations','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['estimation']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Estimation Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-6">
            {{ Form::label('client_id', __('Client'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {!! Form::select('client_id', $client, null,array('class' => 'form-select','required'=>'required')) !!}
            <div class="text-xs">
                {{ __('Create client here. ') }}
                <a href="{{ route('clients.index') }}"><b>{{ __('Create Client') }}</b></a>
            </div>
        </div>
        <div class="form-group col-6">
            {{ Form::label('issue_date', __('Issue Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('issue_date',null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-12">
            {{ Form::label('tax_id', __('Tax %'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {!! Form::select('tax_id', $taxes, null,array('class' => 'form-select','required'=>'required')) !!}

            <div class="text-xs">
                {{ __('Create taxes here. ') }}
                <a href="{{ route('taxes.index') }}"><b>{{ __('Create Tax') }}</b></a>
            </div>

            @if(count($taxes) <= 0)
                <small>
                    {{__('Please create new Tax')}} <a href="{{route('taxes.index')}}">{{__('here')}}</a>.
                </small>
            @endif
        </div>
        <div class="form-group col-12">
            {{ Form::label('terms', __('Terms'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::textarea('terms',null, array('class' => 'form-control', 'required'=>'required', 'rows'=>'3', 'placeholder' => __('Enter Estimation Terms'))) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
