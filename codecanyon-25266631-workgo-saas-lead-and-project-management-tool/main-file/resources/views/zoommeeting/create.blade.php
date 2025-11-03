{{ Form::open(['route' => 'zoommeeting.store','id'=>'store-user','method'=>'post','class'=>'needs-validation','novalidate']) }}
@php
    $chatgpt_setting = Utility::chatgpt_setting(\Auth::user()->creatorid());
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['enable_chatgpt']) && $chatgpt_setting['enable_chatgpt'] == 'on')
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['zoom_meeting']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Zoom Meeting Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('title', __('Title'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('title', null, array('class' => 'form-control', 'placeholder' => __('Enter Meeting Title'), 'required' => 'required')) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('projects', __('Projects'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('project_id',$project ,null, array('class' => 'form-select project_select project_id','placeholder'=>__('Select Project'), 'required' => 'required')) }}
            <div class="text-xs">
                {{ __('Create project here. ') }}
                <a href="{{ route('projects.index') }}"><b>{{ __('Create Project') }}</b></a>
            </div>
        </div>

        <div class="form-group col-md-6 select2_option">
            {{ Form::label('employee', __('Users'),['class'=>'form-label']) }}<x-required></x-required>
            <div id="members-div">
                {{Form::select('employee[]', [], null, ['class' => 'form-select', 'id' => 'members','placeholder'=>__('Select Project'), 'required' => 'required']) }}
            </div>
            <div class="text-xs">
                {{ __('Create users here. ') }}
                <a href="{{ route('users.index') }}"><b>{{ __('Create User') }}</b></a>
            </div>
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('datetime', __('Start Date / Time'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('start_date',null,array('class' => 'form-control date', 'placeholder' => __('Select Date/Time'), 'required' => 'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('duration', __('Duration'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('duration',null,array('class' => 'form-control', 'placeholder' => __('Enter Duration'), 'required' => 'required')) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('password', __('Password (Optional)'),['class'=>'form-label']) }}
            {{ Form::password('password',array('class' => 'form-control', 'placeholder' => __('Enter Password'))) }}
        </div>
        <div class="form-group col-md-6">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="client_id" checked="" name="client_id">
                <label class="form-check-label" for="client_id">
                    {{__('Invite Client For Zoom Meeting')}}
                </label>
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
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn  btn-primary ms-2 m-0">
</div>

{{ Form::close() }}

<script type="text/javascript">

    $(document).ready(function () {
        $('.date').daterangepicker({
            "singleDatePicker": true,
            "timePicker": true,
            "locale": {
                "format": 'MM/DD/YYYY H:mm'
            },
            "timePicker24Hour": true,
        }, function(start, end, label) {

        });
    });

    $(document).on('change', '.project_select', function () {
        var project_id = $(this).val();
        getparent(project_id);
    });

    function getparent(bid) {
        $("#members-div").html('');
        $('#members-div').append('<select class="form-control" id="members" name="employee[]" multiple></select>');

        $.ajax({
            url: `{{ url('zoom/project/select')}}/${bid}`,
            type: 'GET',
            success: function (data) {
                var list = '';

                $.each(data, function (i, item) {

                    list += '<option value="' + item.id + '">' + item.name + '</option>';
                });


                $('#members').html(list);
                var multipleCancelButton = new Choices(
                    '#members', {
                        removeItemButton: true,

                    }
                );
            }
        });
    }
</script>
