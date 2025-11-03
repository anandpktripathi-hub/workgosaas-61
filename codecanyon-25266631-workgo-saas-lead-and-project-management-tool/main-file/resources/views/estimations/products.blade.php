@if(isset($product))
    {{ Form::model($product, array('route' => array('estimations.products.update', $estimation->id,$product->id), 'method' => 'POST', 'class'=>'needs-validation','novalidate')) }}
@else
    {{ Form::model($estimation, array('route' => array('estimations.products.store', $estimation->id), 'method' => 'POST', 'class'=>'needs-validation','novalidate')) }}
@endif
<div>
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 form-group">
            {{ Form::label('name', __('Name'),['class'=>'col-form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, array('class' => 'form-control','required'=>'required','placeholder'=>__('Enter Your Service or Product Name'))) }}
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 form-group">
            {{ Form::label('price', __('Price'),['class'=>'col-form-label']) }}<x-required></x-required>
            {{ Form::number('price', isset($product)?null:1, array('class' => 'form-control','required'=>'required','min'=>'1')) }}
        </div>
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 form-group">
            {{ Form::label('quantity', __('Quantity'),['class'=>'col-form-label']) }}<x-required></x-required>
            {{ Form::number('quantity', isset($product)?null:1, array('class' => 'form-control','required'=>'required','min'=>'1')) }}
        </div>
        <div class="col-12 form-group">
            {{ Form::label('description', __('Description'),['class'=>'col-form-label']) }}<x-required></x-required>
            {{ Form::textarea('description', null, array('class' => 'form-control','required'=>'required', 'rows'=>'3', 'placeholder'=>__('Enter Your Description'))) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    @if(isset($product))
        <input type="submit" value="{{__('Update')}}" class="btn btn-secondary">
    @else
        <input type="submit" value="{{__('Create')}}" class="btn btn-primary ms-2 m-0">
    @endif
    <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
</div>
{{ Form::close() }}
