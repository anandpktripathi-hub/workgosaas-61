{{ Form::open(array('url' => 'contracts','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['contract']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Contract Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="col-md-6 form-group">
            {{ Form::label('client_name', __('Client Name'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::select('client_name', $client_name, null, ['class' => 'form-control client_id','id' => 'client_id', 'data-toggle' => 'select', 'required' => 'required']) }}
            <div class="text-xs">
                {{ __('Create client here. ') }}
                <a href="{{ route('clients.index') }}"><b>{{ __('Create Client') }}</b></a>
            </div>
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('project', __('Project'), ['class' => 'form-label']) }}<x-required></x-required>
            <div class="project-div">
                {{ Form::select('project_id', $project, null, ['class' => 'form-control', 'id' => 'project', 'name' => 'project','required' => 'required']) }}
            </div>
            <div class="text-xs">
                {{ __('Create project here. ') }}
                <a href="{{ route('projects.index') }}"><b>{{ __('Create Project') }}</b></a>
            </div>
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('subject', __('Subject'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('subject', '', array('class' => 'form-control','required'=>'required','placeholder'=>'Enter Subject')) }}
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('value', __('Value'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('value', '', array('class' => 'form-control','required'=>'required','min' => '1','placeholder'=>'Enter Value')) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('start_date', __('Start Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('start_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('end_date', __('Due Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('end_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('type', __('Type'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('type', $contractType, null,array('class' => 'form-select','required'=>'required')) !!}
            @if(count($contractType) <= 0)
                <div class="text-xs">
                    {{__('Create contract here.')}}<a href="{{route('contract_type.index')}}"><b>{{ __('Create Contract') }}</b></a>.
                </div>
            @endif
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('description', __('Description'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::textarea('description', '', array('class' => 'form-control','required'=>'required','rows'=>'3','placeholder'=>'Enter Description')) }}
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
