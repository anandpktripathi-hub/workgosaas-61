{{ Form::model($estimation, array('route' => array('estimations.update', $estimation->id), 'method' => 'PUT','class'=>'needs-validation','novalidate')) }}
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
            {{ Form::select('client_id', $client,null, array('class' => 'form-select','required'=>'required')) }}
        </div>
        <div class="form-group col-6">
            {{ Form::label('status', __('Status'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {{ Form::select('status', \App\Models\Estimation::$statues,null, array('class' => 'form-select','required'=>'required')) }}
        </div>
        <div class="form-group col-6">
            {{ Form::label('issue_date', __('Issue Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('issue_date',null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-6">
            <label for="discount" class="form-label">{{ __('Discount') }}</label><x-required></x-required>
            <input type="number" name="discount" class="form-control" min="0" placeholder="Enter Discount" @if($estimation->getSubTotal() <= 0) @endif required>
        </div>
        <div class="form-group col-12">
            {{ Form::label('tax_id', __('Tax %'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {!! Form::select('tax_id', $taxes, null,array('class' => 'form-select','required'=>'required')) !!}
        </div>
        <div class="form-group col-12">
            {{ Form::label('terms', __('Terms'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::textarea('terms',null, array('class' => 'form-control', 'required'=>'required', 'rows'=>'3')) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}

