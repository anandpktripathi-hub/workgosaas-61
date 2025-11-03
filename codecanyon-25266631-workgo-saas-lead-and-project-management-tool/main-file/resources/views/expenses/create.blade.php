{{ Form::open(array('url' => 'expenses','enctype' => "multipart/form-data",'class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
    $logo = \App\Models\Utility::get_file('productimages/');
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['expense']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Expense Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('category_id', __('Category'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('category_id', $category,null, array('class' => 'form-select','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('amount', __('Amount'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::number('amount', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('date', __('Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('project_id', __('Project'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('project_id', $projects,null, array('class' => 'form-select','required'=>'required')) }}
            <div class="text-xs">
                {{ __('Create project here.') }}
                <a href="{{ route('projects.index') }}"><b>{{ __('Create project') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('user_id', __('User'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('user_id', $users,null, array('class' => 'form-select','required'=>'required')) }}
            <div class="text-xs">
                {{ __('Create users here.') }}
                <a href="{{ route('users.index') }}"><b>{{ __('Create User') }}</b></a>
            </div>
        </div>
        <div class="col-md-12">
            {{ Form::label('attachment', __('Attachment'),['class'=>'form-label']) }}
            <div class="choose-file">
                <label for="attachment" class="form-label">
                <div class="mb-1">{{__('Choose file here')}}</div>
                <input type="file" class="form-control" name="attachment" id="attachment" accept=".jpeg,.jpg,.png,.doc,.pdf"
                    onchange="document.getElementById('files').src = window.URL.createObjectURL(this.files[0])">
                <img src="{{ !empty($user->avatar) ? $logo . $user->avatar : $logo . 'avatar.png' }}" id="files" class="mt-2 rounded border-2 border border-primary" width="25%" style="width:120px; height:120px;"/>
                </label>
                <p class="attachment_update"></p>
            </div>
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('description', null, ['class'=>'form-control','rows'=>'3','required'=>'required', 'placeholder' => __('Enter Description')]) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
