{{ Form::model($productunits, array('route' => array('productunits.update', $productunits->id), 'method' => 'PUT', 'class'=>'needs-validation','novalidate')) }}
<div>
    <div class="row">
        <div class="form-group col-12">
            {{ Form::label('name', __('Product Unit Name'),['class'=>'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, array('class' => 'form-control ','required'=>'required')) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
