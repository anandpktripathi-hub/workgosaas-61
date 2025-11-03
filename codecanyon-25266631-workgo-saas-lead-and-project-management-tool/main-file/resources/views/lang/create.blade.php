{{ Form::open(array('route' => array('store.language'))) }}
<div>
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('code', __('Language Code'),['class'=>'form-label']) }}
            {{ Form::text('code', '', array('class' => 'form-control','required'=>'required','placeholder'=>'Enter Language Code')) }}
            @error('code')
            <span class="invalid-code" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </span>
            @enderror
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('Fullname', __('Language Fullname'), ['class'=>'form-label']) }}
            {{ Form::text('fullname', '', array('class' => 'form-control', 'required' => 'required','placeholder'=>'Enter Language Fullname')) }}
            @error('fullname')
                <span class="invalid-code" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
