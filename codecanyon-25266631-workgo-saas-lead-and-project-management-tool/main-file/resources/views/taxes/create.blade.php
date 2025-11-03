{{ Form::open(array('url' => 'taxes','class'=>'needs-validation','novalidate')) }}
    <div>
        <div class="row">
            <div class="form-group col-md-6">
                {{ Form::label('name', __('Tax Rate Name'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::text('name', '', array('class' => 'form-control','required'=>'required','placeholder'=>'Enter Tax Rate Name')) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('rate', __('Tax Rate %'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::number('rate', '', array('class' => 'form-control','required'=>'required','step'=>'0.01','placeholder'=>'Enter Tax Rate')) }}
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
    </div>
{{ Form::close() }}

