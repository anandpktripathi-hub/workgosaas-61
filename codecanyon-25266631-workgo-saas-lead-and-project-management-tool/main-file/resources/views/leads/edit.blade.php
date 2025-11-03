{{ Form::model($lead, array('route' => array('leads.update', $lead->id), 'method' => 'PUT','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['lead']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Lead Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>

    <div class="row">
        <div class="form-group col-md-6 ">
            {{ Form::label('name', __('Name'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, array('class' => 'form-control','required'=>'required')) }}
        </div>

        <div class="form-group  col-md-6">
            {{ Form::label('price', __('Price'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('price', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('stage', __('Stage'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {{ Form::select('stage', $stages,null, array('class' => 'form-select','required'=>'required')) }}
        </div>
        @if(\Auth::user()->type=='company')
            <div class="form-group  col-md-6">
                {{ Form::label('owner', __('Lead User'),['class'=>'form-label form-label']) }}<x-required></x-required>
                {!! Form::select('owner', $owners, null,array('class' => 'form-select','required'=>'required')) !!}
            </div>
        @endif
        <div class="form-group  col-md-6">
            {{ Form::label('client', __('Client'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {!! Form::select('client', $clients, null,array('class' => 'form-select','required'=>'required')) !!}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('source', __('Source'),['class'=>'form-label form-label']) }}<x-required></x-required>
            {!! Form::select('source', $sources, null,array('class' => 'form-select','required'=>'required')) !!}
        </div>
        <div class="form-group  col-md-12">
            {{ Form::label('notes', __('Notes'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('notes', null ,array('class' => 'form-control', 'required'=>'required', 'rows'=>'3')) !!}
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
