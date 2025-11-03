{{ Form::open(array('url' => 'notes','method'=>'post','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['notes']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Notes Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
            <div class="form-group col-md-12">
            {{Form::label('title',__('Title'),['class'=>'form-label'])}}<x-required></x-required>
            {{Form::text('title',null,array('class'=>'form-control ','required'=>'required','placeholder'=>'Enter Note Title'))}}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('text', __('Description'),['class'=>'form-label']) }}<x-required></x-required>
            {!! Form::textarea('text', null, ['class'=>'form-control','rows'=>'3','required'=>'required','placeholder'=>'Enter Note Description']) !!}
        </div>
        <div class="form-group col-md-12">
            <div class="row align-items-center">
                {{ Form::label('name', __('Color'),['class'=>'col-auto form-label']) }}
                <div class="col-auto">
                    @foreach($colors as $k=>$color)
                        <div class="form-check custom-radio-inline radio-border">
                            <input class="form-check-input input-{{$color}}" type="radio" name="color" id="customCheck_{{$k}}" value="{{$color}}">
                            <label class="form-check-label" for="customCheck_{{$k}}"></label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
