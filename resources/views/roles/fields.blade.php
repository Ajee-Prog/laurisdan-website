<!-- Modal -->
<div class="modal fade left" id="role-add-modal" role="dialog"   tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-notify modal-ms modal-right modal-success" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel"> <i class="fa fa-registered" aria-hidden="true"></i> Roles</h1>
        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
        <span aria-hidden="true">&times;</span>
      </div>
      <div class="modal-body">
        
      




<!-- Name Field -->
<div class="form-group ">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control','maxlength' => 255,'maxlength' => 255]) !!}
</div>



</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
        <!-- <button type="button" class="btn btn-primary">Understood</button> -->

        {!! form::submit('Create Role', ['class'=>'btn btn-success']) !!}
      </div>
    </div>
  </div>
</div>