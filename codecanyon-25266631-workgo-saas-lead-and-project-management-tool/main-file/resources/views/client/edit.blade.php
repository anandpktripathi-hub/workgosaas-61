{{Form::model($client,array('route' => array('clients.update', $client->id), 'method' => 'PUT','class'=>'needs-validation','novalidate')) }}
    <div>
        <div class="row">
            <div class="col-md-12 form-group">
                {{Form::label('name',__('Name'),['class'=>'form-label']) }}<x-required></x-required>
                {{Form::text('name',null,array('class'=>'form-control ','placeholder'=>__('Enter Client Name'), 'required' => 'required' ))}}
            </div>
            <div class="col-md-12 form-group">
                {{Form::label('email',__('Email'),['class'=>'form-label']) }}<x-required></x-required>
                {{Form::text('email',null,array('class'=>'form-control','placeholder'=>__('Enter Client Email'), 'required' => 'required' ))}}
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{__('Cancel')}}" class="btn btn-secondary" data-bs-dismiss="modal">
        <input type="submit" value="{{__('Update')}}" class="btn btn-primary ms-2 m-0">
    </div>
{{Form::close()}}
