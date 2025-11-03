<div class="col-md-4">
    <div class="form-group">
        {{Form::label($name,$label,['class'=>'form-label'])}}<x-required></x-required>
        {{Form::text($name,$value,array('class'=>$class,'placeholder'=>$placeholder,'pattern' => '^\+\d{1,3}\d{9,13}$','id'=>$id,'required'=>$required))}}
        <div class=" text-xs text-danger">
            {{ __('Please use with country code. (ex. +91)') }}
        </div>
    </div>
</div>
