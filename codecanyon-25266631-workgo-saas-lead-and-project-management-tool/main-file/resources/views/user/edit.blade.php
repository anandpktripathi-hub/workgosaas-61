{{Form::model($user,array('route' => array('users.update', $user->id), 'method' => 'PUT', 'class'=>'needs-validation','novalidate')) }}
    <div>
        <div class="row">
            <div class="col-md-12 form-group">
                {{Form::label('name',__('Name'),['class'=>'form-label']) }}<x-required></x-required>
                {{Form::text('name',$user->name, array('class'=>'form-control ', 'placeholder'=>__('Enter User Name') ,'required'=>'required' ))}}
            </div>
            <div class="col-md-12 form-group">
                {{Form::label('email',__('Email'),['class'=>'form-label'])}}<x-required></x-required>
                {{Form::text('email',$user->email,array('class'=>'form-control','placeholder'=>__('Enter User Email'),'required'=>'required'   ))}}
            </div>
            @if(\Auth::user()->type != 'super admin')
                <div class="form-group col-md-12">
                    {{ Form::label('role', __('User Role'),['class'=>'form-label form-label']) }}<x-required></x-required>
                    {!! Form::select('role', $roles, $user->roles,array('class' => 'form-select','required'=>'required')) !!}
                </div>
            @endif
        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
    </div>
{{Form::close()}}
