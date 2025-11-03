{{ Form::open(['route' => ['request.amount.store', $id], 'method' => 'post','class'=>'needs-validation','novalidate']) }}
<div class="card-body">
    <div class="row">
        <div class="col-md-12 form-group">
            {{ Form::label('request_amount', __('Request Amount'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::number('request_amount', $netAmount, ['class' => 'form-control', 'placeholder' => __('Enter Request Amount'), 'required' => 'required']) }}
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" class="btn btn-light" value="{{ __('Cancel') }}" data-bs-dismiss="modal">
    <input type="submit" class="btn btn-primary ms-2" value="{{ __('Send') }}">
</div>
{{ Form::close() }}
