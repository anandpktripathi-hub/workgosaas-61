@php
    $project_id= Request::segment(2);
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
{{ Form::open(array('route' => array('task.timesheet.store',$project_id), 'class'=>'needs-validation','novalidate')) }}
<div>
    <div class="row mb-2">
        @if(isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['timesheet']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Timesheet Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('project_id', __('Project'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::select('project_id', $projects, null,array('class' => 'form-select','required'=>'required')) !!}
            @if(\Auth::user()->type == "company")
                @if(count($projects) < 2)
                    <small>{{__('Create projects here.')}} <a href="{{ route('projects.index') }}"><b>{{ __('Create Project') }}</b></a></small>
                @endif
            @endif
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('task_id', __('Task'),['class'=>'form-label']) }}<x-required></x-required>
            <select name="task_id" id="task_id" class="form-select" required>
                <option value="">{{__('Select Task')}}</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('date', __('Task Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('time', __('Task Time'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::time('time', '', array('class' => 'form-control','required'=>'required','min'=>0)) }}
        </div>
        <div class="form-group  col-md-12">
            {{ Form::label('remark', __('Remark'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('remark', null, ['class'=>'form-control','rows'=>'3','required'=>'required','placeholder'=>'Enter Time Sheet Remark']) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}

<script>
    $(document).on("change", "#commonModal select[name=project_id]", function () {
        $.ajax({
            url: '{{route('timesheet.project.task')}}',
            data: {project_id: $(this).val(), _token: $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            success: function (data) {
                $('#task_id').empty();
                $("#task_id").html('<option value="" selected="selected">{{__('Select Task')}}</option>');
                $.each(data, function (key, data) {
                    $("#task_id").append('<option value="' + key + '">' + data + '</option>');
                });
            }
        });
    });
</script>
