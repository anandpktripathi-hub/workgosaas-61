{{ Form::model($timeSheet, array('route' => array('task.timesheet.update', $timeSheet->id), 'method' => 'POST','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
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
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('task_id', __('Task'),['class'=>'form-label']) }}<x-required></x-required>
            <select name="task_id" id="task_id" class="form-select" required>
                <option value="">{{__('Select Task')}}</option>
            </select>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('date', __('Task Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('time', __('Task Time'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::time('time', null, array('class' => 'form-control','required'=>'required','min'=>0)) }}
        </div>
    </div>
    <div class="row">
        <div class="form-group  col-md-12">
            {{ Form::label('remark', __('Remark'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('remark', null, ['class'=>'form-control','rows'=>'3','required'=>'required']) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}

<script>
    var task_id = '{{$timeSheet->task_id}}';
    $(document).ready(function () {
        $("#commonModal select[name=project_id]").trigger('change');
    });

    $(document).on("change", "#commonModal select[name=project_id]", function () {
        $.ajax({
            url: '{{route('timesheet.project.task')}}',
            data: {project_id: $(this).val(), _token: $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            success: function (data) {
                $("#task_id").empty();
                $("#task_id").html('<option value="" selected="selected">{{__('Select Task')}}</option>');
                $.each(data, function (key, data) {
                    var select = '';
                    if (key == '{{ $timeSheet->task_id }}') {
                        select = 'selected';
                    }
                    $("#task_id").append('<option value="' + key + '" ' + select + '>' + data + '</option>');
                });


                $("#task_id").val(task_id);
            }
        })
    });
</script>
