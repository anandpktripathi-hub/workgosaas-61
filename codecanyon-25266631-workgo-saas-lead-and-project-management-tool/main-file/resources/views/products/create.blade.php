{{ Form::open(array('url' => 'products', 'class'=>'needs-validation','novalidate')) }}
<div class="row">
    <div class="form-group col-md-12">
        {{ Form::label('name', __('Product Name')) }}<x-required></x-required>
        {{ Form::text('name', '', array('class' => 'form-control','required'=>'required','placeholder'=>'Enter Product Name')) }}
        @error('name')
        <span class="invalid-name" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('price', __('Product Price')) }}<x-required></x-required>
        {{ Form::text('price', '', array('class' => 'form-control','required'=>'required','placeholder'=>'Enter Product Price')) }}
        @error('price')
        <span class="invalid-price" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
    <div class="form-group col-md-6">
        {{ Form::label('unit', __('Product Unit')) }}<x-required></x-required>
        {!! Form::select('unit', $productunits, null,array('class' => 'form-control ','required'=>'required','placeholder'=>'Enter Product Unit')) !!}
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
        {!! Form::textarea('description', null, ['class'=>'form-control','rows'=>'3','placeholder'=>'Enter Product Description']) !!}
        @error('description')
        <span class="invalid-description" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </span>
        @enderror
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{__('Cancel')}}</button>
    {{Form::submit(__('Create'),array('class'=>'btn btn-primary ms-2 m-0'))}}
</div>

{{ Form::close() }}
