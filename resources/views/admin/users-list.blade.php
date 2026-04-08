@extends('layouts.master')
 
@section('content')
 
	<!-- <h1 class="page-header">Users</h1> -->

    <table border="0" width="100%" class="tblTop">
    <tr>
    <td><h1 class="page-header">{{$type}}</h1></td>
    <td width="50" align="right"><a href="#" class="btn btn-primary back" onclick="history.go(-1);">Back</a></td>
    </tr>
    </table>
	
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
  	
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
								   {{$type}} List                                    
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-users">
                                            <thead>
                                                <tr>
                                                    <th width="30">No.</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th width="150">Contact No</th>
                                                     <th width="90"><center>User Type</center></th>
                                                     @if($type != 'Deleted Users')
                                                     <th width="90"><center>Status</center></th>
                                                     @endif
                                                    <th width="150">Created On</th>
                                                    @if($type == 'Deleted Users')
                                                    <th width="150">Deleted On</th>
                                                    @endif
                                                </tr>
                                            </thead>
											<tbody>
											@php $i=0; @endphp
											@foreach($users as $user)
											@php 

                                            @$i++; 
                                            if($user->status == 1){
                                                $status = 'Active';
                                            }
                                            else{
                                                $status = 'Inactive';
                                            }
                                            @endphp			
                                            
                                                <tr class="odd gradeX">
                                                    <td>{{$i }}</td>
                                                    <td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>{{$user->phone}}</td>
                                                    <td>{{$user->user_type}}</td>
                                                    @if($type != 'Deleted Users')
                                                    <td>{{$status}}</td>
                                                    @endif
                                                    <td class="center">{{ date_format(date_create($user->created_at),"d M Y h:i A") }}</td>
                                                     @if($type == 'Deleted Users')
                                                    <td class="center">{{ date_format(date_create($user->deleted_at),"d M Y h:i A") }}</td>
                                                    @endif
                                                  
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
										
		
    
@endsection

@section('scripts')	   
<script>


$( document ).ready(function() {
	
	$('#dataTables-users').DataTable({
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
