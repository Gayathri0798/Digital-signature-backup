@extends('layouts.master')
 
@section('content')
 		
	<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">My e-Documents</div>	
	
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
	                <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
								<span class="heading">
								Digitally Signed Documents
                                </span>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-myDocuments">
                                            <thead>
                                                <tr>
                                                    <th width="30">No.</th>
                                                    <th>Title</th>                                                    
                                                    <th width="150">Signed Document</th>
													<th width="150">Original Document</th>  
													<th>Reason</th>
													<th width="170">Created on</th>                                                    
													<th width="70"><center>Edit</center></th>
                                                </tr>
                                            </thead>
											<tbody>
											@php $i=0; @endphp
											@foreach($MyDigitalDocuments as $document)
											@php @$i++; @endphp		
                                           
                                                <tr class="odd gradeX">
                                                    <td>{{$i }}</td>
                                                    <td><a href="/document/edit/{{ $document->id_code}}">{{$document->title}}</a></td>
                                                    
                                                    <td><a href="/download/signed/{{ $document->id_code}}">Download</a></td>
													<td><a href="/download/original/{{ $document->id_code}}">Download</a></td>
													<td>{{$document->signature_reason}}</td>
													<td class="center">{{ date_format(date_create($document->created_at),"d M Y h:i A") }}</td>													
                                                    <td class="center">
                                                    <center>
                                                    <a href="/document/edit/{{ $document->id_code}}"><i class="fa fa-pencil fa-fw"></i></a>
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
		
    
@endsection

@section('scripts')	   

<script>

$( document ).ready(function() {
			
	$('#dataTables-myDocuments').DataTable({
			responsive: true,	
			mark: true,
			"oSearch": { "sSearch": searchString },
			"lengthMenu": [[10, 50, -1], [10, 50, "All"]],
			stateSave: false,
			'columnDefs': [ {
						'targets': [2,3,6], /* column index */
						'orderable': false, /* true or false */
					 }],
			"dom": '<"pull-left"f><"pull-right"l>tip'			

	});
				
}); 

	
</script>

@endsection
