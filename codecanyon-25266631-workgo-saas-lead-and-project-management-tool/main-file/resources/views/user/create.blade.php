{{ Form::open(['url' => 'users', 'method' => 'post', 'class'=>'needs-validation','novalidate']) }}
<div>
    <div class="row">
        <div class="col-md-12 form-group">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Enter User Name'), 'required' => 'required']) }}
        </div>
        <div class="col-md-12 form-group">
            {{ Form::label('email', __('Email'), ['class' => 'form-label']) }}<x-required></x-required>
            {{ Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Enter User Email'), 'required' => 'required']) }}
        </div>

        @if (\Auth::user()->type != 'super admin')
            <div class="form-group col-md-12">
                {{ Form::label('role', __('User Role'), ['class' => 'form-label form-label']) }}<x-required></x-required>
                {!! Form::select('role', $roles, null, ['class' => 'form-select', 'required' => 'required']) !!}
                <div class="text-xs mb-1">
                    <span class="text-danger text-xs">{{ __('Unable to modify this user`s role. Please ensure that the correct role has been assigned to this user.') }}</span><br>
                    {{ __('Create role here. ') }}
                    <a href="{{ route('roles.index') }}"><b>{{ __('Create role') }}</b></a>
                </div>
            </div>
        @endif

        <div class="col-auto form-group mt-2">
            {{ Form::label('Login Enable', __('Login Enabled'), ['class' => 'form-label']) }}
        </div>
        <div class="col-md-6 form-group">
            <div class="form-check form-switch pt-2">
                <input type="hidden" name="login_enabled" value="off">
                <input id="password_switch" class="form-check-input" name="login_enabled" type="checkbox">
                <label class="form-check-label" for="switch-shadow"></label>
            </div>
        </div>

        <div class="col-md-12 form-group ps_div d-none">
            {{ Form::label('password', __('Password'), ['class' => 'form-label']) }}
            {{ Form::password('password', ['class' => 'form-control', 'placeholder' => __('Enter User Password'), 'minlength' => '6']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-secondary" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn btn-primary ms-2 m-0">
</div>
{{ Form::close() }}
