<div class="card-body">
    <div class="table-responsive">
        {{ Form::open(['route' => ['project.copy.setting.create', $projectId], 'method' => 'POST']) }}
        <table class="table mb-0">
            <thead class="thead-light">
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th class="text-right"> {{ __('On/Off') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ __('Basic details') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="basic_details" class="form-check-input"
                                @if (isset($result->basic_details) && $result->basic_details == 'on') checked="checked" @endif id="copy_link_1"
                                value="on">
                            <label class="custom-control-label" for="copy_link_1"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Members') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="member" class="form-check-input"
                                @if (isset($result->member) && $result->member == 'on') checked="checked" @endif id="copy_link_2"
                                value="on">
                            <label class="custom-control-label" for="copy_link_2"></label>
                        </div>
                    </td>
                </tr>
                {{-- <tr>
                    <td>{{ __('Client') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="client" class="form-check-input"
                                @if (isset($result->client) && $result->client == 'on') checked="checked" @endif id="copy_link_21"
                                value="on">
                            <label class="custom-control-label" for="copy_link_21"></label>
                        </div>
                    </td>
                </tr> --}}
                <tr>
                    <td>{{ __('Milestone') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="milestone" class="form-check-input"
                                @if (isset($result->milestone) && $result->milestone == 'on') checked="checked" @endif id="copy_link_3"
                                value="on">
                            <label class="custom-control-label" for="copy_link_3"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Activity') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="activity" class="form-check-input"
                                @if (isset($result->activity) && $result->activity == 'on') checked="checked" @endif id="copy_link_4"
                                value="on">
                            <label class="custom-control-label" for="copy_link_4"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Attachment') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="attachment" class="form-check-input"
                                @if(isset($result->attachment) && $result->attachment == 'on') checked="checked" @endif id="copy_link_5"
                                value="on">
                            <label for="copy_link_5" class="custom-control-label"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Bug Report') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="bug_report" class="form-check-input"
                                @if (isset($result->bug_report) && $result->bug_report == 'on') checked="checked" @endif id="copy_link_7"
                                value="on">
                            <label class="custom-control-label" for="copy_link_7"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Task') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="task" class="form-check-input" id="copy_link_8"
                                @if (isset($result->task) && $result->task == 'on') checked="checked" @endif value="on">
                            <label class="custom-control-label" for="copy_link_8"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Tracker details') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="tracker_details" class="form-check-input"
                                @if (isset($result->tracker_details) && $result->tracker_details == 'on') checked="checked" @endif id="copy_link_9"
                                value="on">
                            <label class="custom-control-label" for="copy_link_9"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Timesheet') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="timesheet" class="form-check-input"
                                @if (isset($result->timesheet) && $result->timesheet == 'on') checked="checked" @endif id="copy_link_10"
                                value="on">
                            <label class="custom-control-label" for="copy_link_10"></label>
                        </div>
                    </td>
                </tr>
                @php
                 $password = base64_decode($project->password);
                @endphp
                <tr>
                    <td>{{ __('Password Protected') }}</td>
                    <td class="action text-right">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="password_protected" class="form-check-input password_protect"
                                id="password_protected" @if (isset($result->password_protected) && $result->password_protected == 'on') checked="checked" @endif
                                value="on">
                            <label class="custom-control-label" for="password_protected"></label>
                        </div>
                    </td>
                <tr class="passwords">
                    <td>
                        {{-- <div class="action text-left">
                            <input type="password" value="{{ $password }}" class=" form-control @error('password') is-invalid @enderror"
                                name="password"  autocomplete="new-password" id="password"
                                placeholder="{{ __('Enter Your Password') }}">
                        </div> --}}
                        <div class="form-group mb-2">
                            <label class="form-control-label">{{ __('Password') }}</label>
                            <div class="input-group input-group-merge">

                                <input type="password" id="passInput" value="{{ $password }}" placeholder="Enter Your Password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                     autocomplete="new-password">
                                <div class="input-group-append" id="showPass">
                                    <span class="input-group-text pass">
                                        <a href="#" data-toggle="password-text" data-target="#password">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </span>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </td>
                </tr>
                </tr>
            </tbody>
        </table>
        <div class="text-rtl-start pt-3">
            <div class="px-3">
                <a href="#" class="btn btn-sm btn-primary btn-icon cp_link" id="cp_link" data-link="{{route('copy.project',\Illuminate\Support\Facades\Crypt::encrypt($project->id))}}" data-toggle="tooltip" data-original-title="{{__('Click To Copy Projects link')}}" data-bs-toggle="tooltip" title="{{__('Shared Project Link')}}" data-bs-placement="top">
                    <i class="ti ti-copy"></i>
                </a>
                {{ Form::button(__('Save'), ['type' => 'submit', 'class' => 'btn btn-primary float-end']) }}
            </div>
        </div>
    {{ Form::close() }}
    </div>
</div>

<script>
    $(document).ready(function() {
        if ($('.password_protect').is(':checked')) {
            $('.passwords').show();
        } else {
            $('.passwords').hide();
        }
        $('#password_protected').on('change', function() {
            if ($('.password_protect').is(':checked')) {
                $('.passwords').show();
            } else {
                $('.passwords').hide();
            }
        });

        $('.cp_link').on('click', function () {
                var value = $(this).attr('data-link');
                var $temp = $("<input>");
                $("#cp_link").append($temp);
                $temp.val(value).select();
                document.execCommand("copy");
                $temp.remove();
                show_toastr('Success', '{{__('Project Link Copy on Clipboard')}}', 'success')
            });
    // });


    // $(document).ready(function(){

  $('#showPass').on('click', function(){
     var passInput=$("#passInput");
     if(passInput.attr('type')==='password')
       {
         passInput.attr('type','text');
     }else{
        passInput.attr('type','password');
     }
 });
});

    $(document).on('change', '#password_protected', function() {
        if ($(this).is(':checked')) {
            $('#passInput').removeClass('password_protect');
            $('#passInput').attr("required", true);
        } else {
            $('#passInput').addClass('password_protect');
            $('#passInput').val(null);
            $('#passInput').removeAttr("required", false);
        }
    });
</script>
