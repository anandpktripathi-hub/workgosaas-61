{{ Form::open(array('route' => array('invite',$project_id), 'class'=>'needs-validation','novalidate')) }}
    <div>
        <div class="row">
            <div class="form-group col-md-12">
                {{ Form::label('user', __('User'),['class'=>'form-label']) }}<x-required></x-required>
                {!! Form::select('user[]', $employee, null,array('class' => 'form-select','required'=>'required')) !!}
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Add')}}" class="btn btn-primary ms-2 m-0">
    </div>
{{ Form::close() }}

