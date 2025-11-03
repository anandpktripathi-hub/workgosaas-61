{{ Form::open(['url' => 'clients', 'method' => 'post','class'=>'needs-validation','novalidate']) }}
<div>
    <div class="row">
        <div class="col-md-12 form-group">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter Client Name'), 'required' => 'required']) }}
        </div>
        <div class="col-md-12 form-group">
            {{ Form::label('email', __('Email'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter Client Email'), 'required' => 'required']) }}
        </div>
        <div class="col-auto form-group">
            {{ Form::label('Login Enable', __('Login Enabled'), ['class' => 'form-label']) }}
        </div>
        <div class="col-md-6 form-group">
            <div class="form-check form-switch pt-2">
                <input type="hidden" name="is_login_enabled" value="off">
                <input id="password_switch" class="form-check-input" name="is_login_enabled" type="checkbox">
                <label class="form-check-label" for="switch-shadow"></label>
            </div>
        </div>
        <div class="col-md-12 form-group ps_div d-none">
            {{ Form::label('password', __('Password'), ['class' => 'form-label']) }}
            {{ Form::password('password', ['class' => 'form-control', 'placeholder' => __('Enter Client Password'), 'minlength' => '6']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
