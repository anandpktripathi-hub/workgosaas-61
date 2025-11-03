{{ Form::model($milestone, array('route' => array('project.milestone.update', $milestone->id), 'method' => 'POST', 'class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['milestone']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Milestone Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('title', __('Title'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('title', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('status', __('Status'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('status', $status, null,array('class' => 'form-select','required'=>'required')) !!}
        </div>
        <div class="form-group  col-md-12">
            {{ Form::label('cost', __('Cost'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('cost', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="task-summary" class="form-label">{{ __('Progress')}}</label>
                <input type="range" class="slider w-100 mb-0 " name="progress" id="myRange" value="{{($milestone->progress)?$milestone->progress:'0'}}" min="0" max="100" oninput="ageOutputId.value = myRange.value">
                <output name="ageOutputName" id="ageOutputId">{{($milestone->progress)?$milestone->progress:"0"}}</output>
                %
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('start_date', __('Start Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('start_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('due_date', __('End Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('due_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>

    </div>
    <div class="row">
        <div class="form-group  col-md-12">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}
            {!! Form::textarea('description', null, ['class'=>'form-control','rows'=>'3']) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
