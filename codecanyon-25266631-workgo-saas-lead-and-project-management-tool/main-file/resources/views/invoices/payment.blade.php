{{ Form::model($invoice, array('route' => array('invoices.payments.store', $invoice->id), 'method' => 'POST' , 'files'=> true)) }}
@php
    $chatgpt_setting = Utility::getsettingsById(1);
    $logo = \App\Models\Utility::get_file('productimages/');
@endphp
<div>
    <div class="row mb-2">
        @if (isset($chatgpt_setting['chatgpt_key']))
            <div class="col-md-12">
                <a href="#" class="btn btn-primary btn-sm float-end" data-size="md" data-ajax-popup-over="true" data-url="{{ route('generate',['invoice_payment']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Invoice Data') }}">
                    <i class="fas fa-robot"></i> {{ __('Generate With AI') }}
                </a>
            </div>
        @endif
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('amount', __('Amount'),['class'=>'form-label']) }}
                {{ Form::number('amount', $invoice->getDue(), array('class' => 'form-control','required'=>'required','min'=>'0',"step"=>"0.01")) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('date', __('Payment Date'),['class'=>'form-label']) }}
                {{ Form::date('date', null, array('class' => 'form-control','required'=>'required')) }}
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('payment_id', __('Payment Method'),['class'=>'form-label']) }}
                {{ Form::select('payment_id', $payment_methods,null, array('class' => 'form-select','required'=>'required')) }}
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('receipt', __('Payment Receipt'),['class'=>'form-label']) }}
                <input type="file" class="form-control" name="receipt" id="file" onchange="document.getElementById('imgs').src = window.URL.createObjectURL(this.files[0])">
                <img src="{{ !empty($user->avatar) ? $logo . $user->avatar : $logo . 'avatar.png' }}" id="imgs" class="mt-2 rounded border-2 border border-primary" width="25%"/>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('notes', __('Notes'),['class'=>'form-label']) }}
                {{ Form::textarea('notes', null, array('class' => 'form-control','rows'=>'3', 'placeholder' => __('Enter Notes'))) }}
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn  btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
