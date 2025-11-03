{{ Form::model($contract, array('route' => array('contracts.copy.store', $contract->id), 'method' => 'POST')) }}
<div>
    <div class="row">
        <div class="col-md-6 form-group">
            {{ Form::label('client_name', __('Client Name'), ['class' => 'form-label']) }}
            {{ Form::select('client_name', $client_name, null, ['class' => 'form-control client_id','id' => 'client_id', 'data-toggle' => 'select', 'required' => 'required']) }}
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('project', __('Project'), ['class' => 'form-label']) }}
            <div class="project-div">
            {{ Form::select('project_id', $project, null, ['class' => 'form-control', 'id' => 'project', 'name' => 'project']) }}
            </div>
        </div>

        <div class="col-md-6 form-group">
            {{ Form::label('subject', __('Subject'),['class'=>'form-label']) }}
            {{ Form::text('subject', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-md-6 form-group">
            {{ Form::label('value', __('Value'),['class'=>'form-label']) }}
            {{ Form::number('value', null, array('class' => 'form-control','required'=>'required','min' => '1')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('start_date', __('Start Date'),['class'=>'form-label']) }}
            {{ Form::date('start_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('end_date', __('End Date'),['class'=>'form-label']) }}
            {{ Form::date('end_date', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-md-12 form-group">
            {{ Form::label('type', __('Type'),['class'=>'form-label']) }}
            {{ Form::select('type', $contractType, null, array('class' => 'form-control','required'=>'required')) }}
        </div>

        <div class="col-md-12 form-group">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}
            {{ Form::textarea('description', null, array('class' => 'form-control')) }}
        </div>
    </div>
    <div class="col-md-12 mb-2">
        <label class="form-label">{{__('Status')}}</label>
        <div class="d-flex radio-check">
            <div class="custom-control custom-radio custom-control-inline m-1" >
                <input  type="radio" id="start" name="status" value="Start" class="form-check-input" {{ ($contract->status == 'Start') ? 'checked' : '' }} />
                <label class="form-check-labe" for="start">{{__('Start')}}</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline m-1">
                <input type="radio" id="close" name="status" value="Close" class="form-check-input" {{ ($contract->status == 'Close') ? 'checked' : '' }} />
                <label class="form-check-labe" for="close">{{__('Close')}}</label>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-secondary" data-bs-dismiss="modal">{{__('Cancel')}}</button>
    <button type="submit" class="btn  btn-primary">{{__('Create')}}</button>
</div>
{{ Form::close() }}
