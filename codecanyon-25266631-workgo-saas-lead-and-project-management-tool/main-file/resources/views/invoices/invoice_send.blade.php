{{ Form::open(array('route' => array('invoice.custom.mail',$invoice_id))) }}
    <div>
        <div class="row">
            <div class="form-group col-md-12">
                {{ Form::label('email', __('Email'),['class'=>'form-label']) }}
                {{ Form::text('email', '', array('class' => 'form-control','required'=>'required')) }}
                @error('email')
                <span class="invalid-email" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn  btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Send')}}" class="btn  btn-primary ms-2 m-0">
    </div>
{{ Form::close() }}
