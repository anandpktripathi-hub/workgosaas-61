{{ Form::open(array('url' => 'projects','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['project']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Project Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('name', __('Project Name'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('name', '', array('class' => 'form-control','required'=>'required','placeholder' => __('Enter Project Name'))) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('price', __('Project Price'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('price', '', array('class' => 'form-control','required'=>'required','placeholder' => __('Enter Project Price'))) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('date', __('Start Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('start_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('due_date', __('Due Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('due_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('client', __('Client'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('client', $clients, null,array('class' => 'form-select','required'=>'required')) !!}
            <div class="text-xs">
                {{ __('Create client here. ') }}
                <a href="{{ route('clients.index') }}"><b>{{ __('Create Client') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('user', __('User'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('user[]', $users, null,array('class' => 'form-select','required'=>'required')) !!}
            <div class="text-xs">
                {{ __('Create users here.') }}
                <a href="{{ route('users.index') }}"><b>{{ __('Create User') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('lead', __('Lead'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('lead', $leads, null,array('class' => 'form-select','required'=>'required')) !!}
            <div class="text-xs">
                {{ __('Create lead here. ') }}
                <a href="{{ route('leads.index') }}"><b>{{ __('Create Lead') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('label', __('Label'),['class'=>'form-label me-2']) }}

            @foreach($labels as $k => $label)
                <div class="form-check custom-radio-inline radio-border">
                    <input class="form-check-input input-{{$label->color}}" type="radio" name="label" id="customCheck_{{$k}}" value="{{$label->id}}">
                    <label class="form-check-label" for="customCheck_{{$k}}">{{$label->name}}</label>
                </div>
            @endforeach

        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('description', null, ['class'=>'form-control','rows'=>'3','required'=>'required','placeholder' => __('Enter Project Description')]) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}

