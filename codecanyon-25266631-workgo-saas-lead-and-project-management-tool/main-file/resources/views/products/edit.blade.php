{{ Form::model($product, array('route' => array('products.update', $product->id), 'method' => 'PUT', 'class'=>'needs-validation','novalidate')) }}
<div class="row">
    <div class="form-group col-md-12">
        {{ Form::label('name', __('Product Name')) }}<x-required></x-required>
        {{ Form::text('name', null, array('class' => 'form-control ','required'=>'required')) }}
        @error('name')
        <span class="invalid-name" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('price', __('Product Price')) }}<x-required></x-required>
        {{ Form::text('price', null, array('class' => 'form-control','required'=>'required')) }}
        @error('price')
        <span class="invalid-price" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('unit', __('Product Unit')) }}<x-required></x-required>
        {!! Form::select('unit', $productunits, null,array('class' => 'form-control ','required'=>'required')) !!}
        @error('unit')
        <span class="invalid-unit" role="alert">
            <strong class="text-danger">{{ $message }}</strong>
        </span>
        @enderror
    </div>
</div>
<div class="row">
    <div class="form-group col-md-12">
        {{ Form::label('description', __('Description')) }}
        {!! Form::textarea('description', null, ['class'=>'form-control ','rows'=>'3']) !!}
        @error('description')
        <span class="invalid-description" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{__('Cancel')}}</button>
    {{Form::submit(__('Update'),array('class'=>'btn btn-primary ms-2 m-0'))}}
</div>
{{ Form::close() }}

