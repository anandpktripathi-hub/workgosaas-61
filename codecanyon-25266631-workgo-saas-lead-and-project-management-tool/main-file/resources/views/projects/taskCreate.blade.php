{{ Form::open(array('route' => array('task.store',$project->id), 'class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['manage_task']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Task Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group  col-md-6">
            {{ Form::label('title', __('Title'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('title', '', array('class' => 'form-control','required'=>'required','placeholder' => __('Enter Task Title'))) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('priority', __('Priority'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('priority', $priority, null,array('class' => 'form-select','required'=>'required')) !!}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('start_date', __('Start Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('start_date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('due_date', __('Due Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('due_date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('hours', __('Estimation Hours'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('hours', null, array('class' => 'form-control','required'=>'required','placeholder' => __('Enter Estimation Hours'))) }}
        </div>
        <div class="form-group  col-md-6">
            {{ Form::label('milestone_id', __('Milestone'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('milestone_id', $milestones, null,array('class' => 'form-select', 'required'=>'required')) !!}
        </div>
        @if(\Auth::user()->type == 'company')
            <div class="form-group  col-md-12">
                {{ Form::label('assign_to', __('Assign To'),['class'=>'form-label']) }}<x-required></x-required>
                {!! Form::select('assign_to', $users, null,array('class' => 'form-select','required'=>'required')) !!}
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group  col-md-12">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}
            {!! Form::textarea('description', null, ['class'=>'form-control ','rows'=>'3','placeholder' => __('Enter Task Description')]) !!}
        </div>
    </div>
    @if(isset($setting['google_calendar_enable']) && $setting['google_calendar_enable']== 'on')
        <div class="form-group col-md-6">
            <label>{{__('Synchroniz in Google Calendar')}}</label>
            <div class="form-check form-switch pt-2">
              <input id="switch-shadow" class="form-check-input" value="1" name="is_check" type="checkbox">
              <label class="form-check-label" for="switch-shadow"></label>
            </div>
        </div>
    @endif
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
