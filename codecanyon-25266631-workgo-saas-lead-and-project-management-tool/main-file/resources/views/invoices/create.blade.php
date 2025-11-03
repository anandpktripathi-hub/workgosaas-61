{{ Form::open(array('url' => 'invoices','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['invoice']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Invoice Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('project_id', __('Project'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('project_id', $projects,null, array('class' => 'form-select','required'=>'required')) }}
            <div class="text-xs">
                {{ __('Create project here.') }}
                <a href="{{ route('projects.index') }}"><b>{{ __('Create Project') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('issue_date', __('Issue Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('issue_date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('due_date', __('Due Date'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::date('due_date', '', array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('tax_id', __('Tax %'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::select('tax_id', $taxes,null, array('class' => 'form-select','required'=>'required') ) }}
            <div class="text-xs">
                {{ __('Create tax here. ') }}
                <a href="{{ route('taxes.index') }}"><b>{{ __('Create Tax') }}</b></a>
            </div>
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('terms', __('Terms'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('terms', null, ['class'=>'form-control','rows'=>'3','required'=>'required','placeholder'=>'Enter your Terms']) !!}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
