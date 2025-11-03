{{ Form::model($label, array('route' => array('labels.update', $label->id), 'method' => 'PUT','class'=>'needs-validation','novalidate')) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['label']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Label Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="form-group col-12">
            {{ Form::label('name', __('Label Name'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-12">
            <div class="row align-items-center">
                {{ Form::label('name', __('Color'),['class'=>'col-auto form-label']) }}
                <div class="col-auto">

                    @foreach($colors as $k=>$color)
                    <div class="form-check custom-radio-inline radio-border">
                        <input class="form-check-input input-{{$color}}" type="radio" name="color" id="customCheck_{{$k}}" value="{{$color}}"  @if($label->color == $color) checked @endif>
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
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
