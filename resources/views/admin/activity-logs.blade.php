@extends('layouts.master')
 
@section('content')
 
	@php
	
	// Authorization not yet implemented
	
	$authView = 0;
	$authCreate = 0;	
	$authDelete = 0;
	
	if(Auth::user()->isAuthorized('rss', 'view'))
	{
		$authView = 1;		
	}
	if(Auth::user()->isAuthorized('rss', 'create'))
	{
		$authCreate = 1;		
	}
	if(Auth::user()->isAuthorized('rss', 'delete'))
	{
		$authDelete = 1;		
	}

	@endphp

    <table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">Activity Logs</div>
	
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
	
	@php
	if($authView == 0 || $authView == 1) // Authorization not yet implemented
	{
	@endphp
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
								   Activity Logs
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-rss">
                                            <thead>
                                                <tr>                                
                                                    <th width="20">No.</th>
                                                    <th width="110">Module Name</th>
                                                    <th>Activity Description</th> 
													<th width="150">Action By</th>
													<th width="90">IP Address</th>
                                                    <th width="150">Activity Date</th>
	                                            </tr>
                                            </thead>
											<tbody>
											@php 
											$i=0;
											foreach($activities as $activity)
											{
												$i++;
												
											@endphp											
											<tr class="odd gradeX">
                                                <td>{{$i }}</td>
                                                <td>{{$activity->log_name}}</td>
                                                <td>
												@php
												$log_description = $activity->log_description;												
												if(strlen($log_description)>100)
												{
													$log_description = substr($log_description,0,200).'...';
													$log_description = wordwrap($log_description , 50, "<br>", true);													
												}												
												echo $log_description;
												
																								
												try 	
												{
													$data =  unserialize($activity->log_parameters); 
													//print_r($data);
															
												}
												catch (\Exception $e) 
												{	
													$logsArray = array(
																'log_name'        => 'Data Unserialize Exception',
																'log_description' => $e->getMessage().' for id - '.$activity->id,
																'log_type'		  => 'error',
																'action_by'       =>  1,
																'action_on'		  =>  0
															);

													log_activity($logsArray);													
													
												}
												catch(\Error $e) 
												{			
													$logsArray = array(
																'log_name'        => 'Data Unserialize  Error',
																'log_description' => $e->getMessage().' for id - '.$activity->id,
																'log_type'		  => 'error',
																'action_by'       =>  1,
																'action_on'		  =>  0
															);

													log_activity($logsArray);
													
												} 
												catch(\Throwable $e) 
												{			
													$logsArray = array(
																'log_name'        => 'Data Unserialize  Throwable Error',
																'log_description' => $e->getMessage().' for id - '.$activity->id,
																'log_type'		  => 'error',
																'action_by'       =>  1,
																'action_on'		  =>  0
															);

													log_activity($logsArray);													
													
												}

												@endphp
												</td>  
												<td>{{$activity->activity_owner}}</td>
												<td>{{$activity->ip_address}}</td>
                                                <td class="center">{{ date_format(date_create($activity->created_at),"d M Y h:i A") }}</td>												
                                            </tr>											
											@php												
											}
											@endphp                                          
                                             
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
		echo '<div class="authErr">You do not have permission to access RSS Module.</div>';
	}
	@endphp
    
@endsection

@section('scripts')	   
<script>

$( document ).ready(function() {
		
	
	$('#dataTables-rss').DataTable({
			responsive: true,	
			mark: true,
			"oSearch": { "sSearch": searchString },
			"lengthMenu": [[10, 50, -1], [10, 50, "All"]],
			stateSave: false,
			'columnDefs': [ {
						'targets': [1,2], /* column index */
						'orderable': true, /* true or false. Make false to disable sorting */
					 }],
			"dom": '<"pull-left"f><"pull-right"l>tip'			

	});
				
}); 

	
</script>
@endsection
