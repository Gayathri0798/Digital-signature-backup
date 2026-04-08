@extends('layouts.master')
 
@section('content')

@php
    $authView = 0;
    $authCreate = 0;    
    $authActivate = 0;
    $authDelete = 0;
    
    if(Auth::user()->isAuthorized('user', 'view'))
    {
        $authView = 1;      
    }
    if(Auth::user()->isAuthorized('user', 'create'))
    {
        $authCreate = 1;        
    }    
    if(Auth::user()->isAuthorized('user', 'activate'))
    {
        $authActivate = 1;        
    }    
    if(Auth::user()->isAuthorized('user', 'delete'))
    {
        $authDelete = 1;        
    }
	
	// Test
	
	$authView = 1;
    $authCreate = 1;    
    $authActivate = 1; // Due to No SMTP 
    $authDelete = 1;
    

    @endphp
 	
	<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">{{ ucfirst(Request::segment(2)) }} Users</div>
    @if($authCreate == 1)
	<a href="/users/{{ Request::segment(2) }}/create" class="btn btn-primary btnAddNew">Add New</a>
    @endif
	</td>
    </tr>
    </table>
	<div class="div-hr"><div>	
	
	@if(session()->get('success'))
    <div class="alert alert-success">
	<i class="fa fa-check"></i></button>
      {{ session()->get('success') }}  
    </div>
	@endif

	@if(session()->get('error'))
    <div class="alert alert-danger">
	<i class="fa fa-exclamation-triangle"></i></button>
      {{ session()->get('error') }}  
    </div>
	@endif

	<center>
	 <div class="modal fade" id="pleaseWaitDialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" style="width: 10%">
                    
                    <div class="modal-body" >
                         <div class="spinner-border text-primary" role="status"></div>&nbsp;<span>Loading...</span>
                    </div> 
                </div>
            </div>
        </div>
    </center>
	
  	@php
    if($authView == 1)
    {
    @endphp
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
				   User List                                    
				</div>
				<!-- /.panel-heading -->
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-striped table-bordered table-hover" id="dataTables-users">
							<thead>
								<tr>
									<th width="35">No.</th>
									<th>Name</th>
									<!-- <th>Company</th> -->
									<th>Email</th>
									<th width="155" >Mobile Number</th>
									<th width="150">Created On</th>
									<th width="50"><center>Edit</center></th>
									<th width="50"  class="tdDelete"><center>Delete</center></th>
									<th width="50" class="tdActivate"><center>Status</center></th>
									</tr>
							</thead>
							<tbody>
							@php $i=0; @endphp
							@foreach($users as $user)
							@php @$i++; @endphp			
							
								<tr class="odd gradeX">
									<td>{{$i }}</td>
									<td>{{$user->name}}</td>
									<!-- <td>{{$user->company_name}}</td> -->
									<td>{{$user->email}}</td>
									<td>{{$user->phone}}</td>
									<td class="center">{{ date_format(date_create($user->created_at),"d M Y h:i A") }}</td>
									<td class="center">
									<center>
									<a href="/users/{{ Request::segment(2) }}/edit/{{ $user->id}}" ><i class="fa fa-pencil fa-fw"></i></a>
									</center>
									</td>

									<td  class="center tdDelete">
									<center>
									
									<a href="/users/{{ Request::segment(2) }}/delete/{{ $user->id}}" onclick="return confirm('Are you sure! you want to delete this record?'); "><i class="fa fa-trash-o fa-fw"></i></a>
									
									</center>		
									</td>

									<td class="center tdActivate">
									<center>
									<form action="#" method="" id="">
									<input type="hidden" value="/users/user-status" id="url_value_status">
									<input type="hidden" name="token" id="token" value="{{ csrf_token() }}"/>

									@if($user->status == 1)
										<a href=""  class="status-button" data-id="{{$user->id}}" data-role="Deactivate" title="Click to Deactivate" >
										Active</a>
									@else
										<a href=""  class="status-button" data-id="{{$user->id}}" data-role="Activate" title="Click to Activate" >
										Inactive</i></a>
									@endif
									
									</form>
									</center>
									
									</td>
								</tr>
							 @endforeach
							 
							</tbody>
						</table>
					</div>
					<!-- /.table-responsive -->
					
				</div>
				<!-- /.panel-body -->
			</div>
			<!-- /.panel -->
		</div>
		<!-- /.col-lg-12 -->
	</div>
	<!-- /.row -->  
	@php   
    }
    else
    {
        echo '<div class="authErr">You do not have permission to access Users Module.</div>';
    }
    @endphp									
		
    
@endsection

@section('scripts')	   
<script>


$( document ).ready(function() {
	var authDelete = {{ $authDelete }};
    if(authDelete == 0)
    {       
        $('.tdDelete').hide(); 
        
    }
    else
    {
        $('.tdDelete').show(); 
        
    }   

    var authActivate = {{ $authActivate }};
    if(authActivate == 0)
    {       
        $('.tdActivate').hide(); 
        
    }
    else
    {
        $('.tdActivate').show(); 
        
    } 
	
	$('#dataTables-users').DataTable({
			responsive: true,	
			mark: true,			
			"lengthMenu": [[10, 50, -1], [10, 50, "All"]],
			stateSave: false,
			'columnDefs': [ {
						'targets': [5,6,7], /* column index */
						'orderable': false, /* true or false */
					 }],
			"dom": '<"pull-left"f><"pull-right"l>tip'			

	});
		
}); 

	
</script>
@endsection
