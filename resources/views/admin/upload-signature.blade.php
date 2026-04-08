@extends('layouts.master')

@section('content')

<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">Upload Digital Signature File</div>	
	
	</td>
    </tr>
    </table>
	
	@if(session()->get('success'))
    <div class="alert alert-success">
	<i class="fa fa-check"></i></button>
      {{ session()->get('success') }}  
    </div>
	@endif
	
	<!-- URL Redirect Error Message -->	
	@if(session()->get('error'))
    <div class="alert alert-danger">
	<i class="fa fa-exclamation-triangle"></i>
      {{ session()->get('error') }}  
    </div>
	@endif	
		
	<!-- Server Side Form Validation Error Message -->	
	@if ($errors->any())
      <div class="alert alert-danger">		
        <ul>
		Please correct below errors : 
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div>
    @endif
	
	
	<form method="POST" action="{{ route('upload.signature') }}" id="frmDigiSign" autocomplete="off" enctype="multipart/form-data" >
	{{ csrf_field() }}
	
	<br>
	<div class="row">
	<div class="col-sm-3">
	<div class="form-group">
         <label for=""><b>Signature File : #</b> </label>
		  &nbsp;&nbsp;&nbsp;&nbsp;
		  <input class="file file-upload" name='file' type='file' accept=".pfx, .PFX" required />
		  
	</div>
		
	</div>
	<div class="col-sm-3">
	<div class="form-group">
         <label for=""><b>Signature Password : </b> </label>
		  &nbsp;&nbsp;&nbsp;&nbsp;
		  <input type="password" class="form-control" id="signature_password" name="signature_password" maxlength="50" value="{{ old('signature_password') }}" style="width:200px;" required >
	</div>

	</div>
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
	<input type="submit" name="btnSubmit" class="btn btn-success btn-block" value="Submit" id="btnSubmit" style="width:100px;">
	</form>
	</div>
	</div>	
	</div>	
	
	<div id="loader" style=" display:none;margin-bottom:20px;">
	<img src="/images/loader.gif" style="height:45px; width:auto;margin-bottom:10px;" >
	<br>
	<small>Please wait .... </small>
	</div>			
	
	
	<div style="margin-bottom:30px;font-size:12px;">
	<b># </b>Keep some suitable name for your digital signature file, as the same will be displayed in user interface. 
	<br>&nbsp;&nbsp;&nbsp;e.g. Firstname-Lastname.pfx
	</div>


	</form>
	
	</div>
	
	<div class="row">
		<div class="col-lg-6"> 
		<div class="panel panel-default">
            <div class="panel-heading">
				Uploaded Certificates
				</div>
				<!-- /.panel-heading -->
				<div class="panel-body">
				
				@php
				if (!$signatures->isEmpty())
				{
				@endphp
				<div class="table-responsive">
				<table class="table table-striped table-bordered table-hover" >
					<thead>
						<tr>
							<th width="45">#</th>
							<th>Signature File </th>
							<th width="100"><center>Delete</center></th>
						</tr>
					</thead>
					<tbody>
					@php
					$count = 0;
					
					//$signature_folder = config("custom.folderCert");
					//foreach(glob($signature_folder.'/*.pfx') as $file)  // Scan folder for files if DB is not involved
										
					foreach($signatures as $key => $signature)
					{
						//$signature_file = str_replace($signature_folder."/","",$file);
						$count++;																
						echo '<tr>';
						echo '<td>'.$count.'</td>'; 
						echo '<td>'.$signature->signature_file_name.'</td>'; 
						echo '<td>';
						@endphp
						<center>									
						<a href="/admin/delete-signature/{{ $signature->id}}" onclick="return confirm('Are you sure you want to delete this file?'); "><i class="fa fa-trash-o fa-fw"></i></a>						
						</center>						
						@php
						echo '</td>';
						echo '</tr>';						
					}	
					echo '</tbody></table>';
							
					echo '</div>';
					echo '<!-- /.table-responsive -->';
					
					echo 'Note : Use above Signature File name in SAP parameters table';
					
					}
					else
					{
						echo 'No signatures uploaded yet!';
					}
					
					@endphp					
				</div>
				<!-- /.panel-body -->
			</div>
			<!-- /.panel -->
		</div>
   </div>
	
	
@stop
@section('scripts')	   
<script>
$( document ).ready(function() {	
	   
	$(document).on('change', '.file-upload', function () {
	
	var fileExtension = this.files[0].name.replace(/^.*\./, '');
	if(fileExtension.toLowerCase() != "pfx")
	{
		alert("Only PFX based (.pfx) signature file is allowed to upload");
		$(this).val(null);
		return false;
	}
	
	var fsize = this.files[0].size;
	var maxSize = {{ config('custom.file_max_size') }};
	fsize = fsize/1000000;
	
	if(fsize >  maxSize)
	{
		alert("Signature File is too big. Please upload a file smaller than " + maxSize + " MB");
		$(this).val(null);
		return false;
	}
	
	$('#signature_password').focus();	
	
	});
	
		
	$( "#frmDigiSign" ).submit(function( event ) {
	  $('#btnSubmit').css('display', 'none');
	  $('#loader').css('display', 'block');
		
	});
	
			
   	 	
});
	
</script>
@endsection