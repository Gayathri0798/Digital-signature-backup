@extends('layouts.master')
 
@section('content')
 
	<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">e-Sign PDF with Digital Signature</div>	
	
	</td>
    </tr>
    </table>
			
	<div class="alert alert-success">
    <i class="fa fa-check"></i></button>       
	 	   Signature Merge Completed	   
    </div>
	<p>
	<a style="color:blue;font-weight:bold;" href="/download/signed/{{ request()->id }}" target="_blank" >Click Here to Download signed PDF </a> 
	</p>
	
	@php
	
	$i=0;
	   if($merge_result)
	   {
		   
	@endphp
	
	<div class="panel panel-default" style="width:900px;margin-top:20px;">
		<div class="panel-heading">
			File wise Signature Merge result
		</div>
		<!-- /.panel-heading -->
		<div class="panel-body">
			<div class="table-responsive">
				<table class="table myTable" >
					<thead>
						<tr>                                                    
							<th width="32"></th>
							<th>File Name</th>
							<th width="120">Status</th>
							<th>Message</th>							
						</tr>
					</thead>
					<tbody>
					@php
	   		   
		   foreach ($merge_result as $successMessageArr) 
		   {			   
			   $style = 's';
			   if($successMessageArr['status'] == 'Error')
			   {
					$style = "style='color:#FF0000'";   
			   }			   
			   @endphp		   
			   <tr @php echo $style @endphp >                                                    
					<td>{{ $i+1 }}. </td>
					<td>{{ $successMessageArr['file_name'] }}</td>
					<td>{{ $successMessageArr['status'] }}</td>
					<td>{{ $successMessageArr['description'] }}</td>				
				</tr>
			   @php			   
				$i++;
		   }
		   
		   @endphp
		   </tbody>
					</table>
				</div>
				<!-- /.table-responsive -->
			</div>
			<!-- /.panel-body -->
		</div>
							
		
		   @php
	   }
	   
	   @endphp
						
	<br><br>
@endsection

@section('scripts')	   
<script>
$( document ).ready(function() {	
				
   	 	
});
	
</script>
@endsection