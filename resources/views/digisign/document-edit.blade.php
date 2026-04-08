@extends('layouts.master')
 
@section('content')	

<table border="0" width="100%" class="tblTop">
<tr>
<td>
<div class="page-title">
Edit e-Document
</div>
<a href="#" class="btn btn-primary btnBack" onclick="history.go(-1);" >Back</a>
</td>
</tr>
</table>
	
<div class="mandate">
	* denotes manadatory field
</div>

<div class="col-sm-12">
@if(session()->get('success'))
    <div class="alert alert-success">
    <i class="fa fa-check"></i>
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

	<form method="POST" action="{{ route('store.document') }}" id="frmDigiSign" autocomplete="off" enctype="multipart/form-data" >
	{{ csrf_field() }}
		
	<fieldset>
        <legend>Digital Signature Details</legend>
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
		<label for="name">Title for Reference * :</label>
		<input type="text" class="form-control" id="title" name="title" maxlength="100" value="{{old('title', $document->title)}}" required>
    </div>	
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Signature Page * :</label>
	<select name="signature_page_option" id="signature_page_option" class="form-select" required>
		<option value="">Select Page Option</option>
		<option value="F" {{ old('signature_page_option', $document->signature_page_option) == 'F' ? 'selected' : '' }}  >First Page</option>
		<option value="L" {{ old('signature_page_option', $document->signature_page_option) == 'L' ? 'selected' : '' }} >Last Page</option>
		<option value="ALL" {{ old('signature_page_option', $document->signature_page_option) == 'ALL' ? 'selected' : '' }} >All Pages</option>
		<option value="CUSTOM" {{ old('signature_page_option', $document->signature_page_option) == 'CUSTOM' ? 'selected' : '' }} >Custom Page Number</option>
	</select>
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Custom Page Number <span id="custom_page_no_mandate">:</span></label> 
	<input type="number" class="form-control"  name="custom_page_no" id="custom_page_no" min="1" maxlength="10" value="{{old('custom_page_no', $document->custom_page_no)}}" >
	</div>
	</div>		
	</div>

	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">X-coordinate * :</label>
	<input type="number" name="x_coordinate" id="x_coordinate" class="form-control" maxlength="10" value="{{old('x_coordinate', $document->x_coordinate)}}" required>
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Y-coordinate * :</label> 
	<input type="number" name="y_coordinate" id="y_coordinate" class="form-control" maxlength="10" value="{{old('y_coordinate', $document->y_coordinate)}}" required>
	</div>
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
	
	<label for="visibility">Signature Visibility * :</label>
        <div class="row">
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="signature_visibility" value="1" {{ old('signature_visibility', $document->signature_visibility) == "1" ? 'checked' : '' }} >Visible</label>
		</div></div>
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="signature_visibility" value="0" {{ old('signature_visibility', $document->signature_visibility) == "0" ? 'checked' : '' }} >Hidden</label>
		</div></div>
		</div>	
	</div>	
	</div>
	
	</div>
		
	<div class="row" style="display:none;">
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Signature Type :</label>
	<select name="status" id="signature_type" class="form-select">
		<option value="">Select Signature Type</option>
		<option value="">CRT/Key</option>
		<option value="">PEM/Key</option>
		<option value="">PFX/Password</option>		
	</select>
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Password :</label> 
	
	</div>
	</div>
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
         <label for="">Reason :</label>
         <input type="text" name="signature_reason" id="signature_reason" class="form-control"  maxlength="200" value="{{old('signature_reason', $document->signature_reason)}}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Location :</label> 
		<input type="text" name="signature_location" id="signature_location"  class="form-control"  maxlength="100" value="{{ old('signature_location', $document->signature_location) }}" >
	</div>
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Background Logo * :</label>
         <div class="row">
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="background_logo" value="1" {{ old('background_logo', $document->background_logo) == "1" ? 'checked' : '' }} >Yes</label>
		</div>
		</div>
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="background_logo" value="0" {{ old('background_logo', $document->background_logo) == "0" ? 'checked' : '' }} >No</label>
		</div>
		</div>
		</div>
	</div>
	</div>
	
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Signature * :</label>
	{{ old("signature_name") }}
	<select name="signature_name" id="signature_name" class="form-select" required>
		<option value="">Select Signature</option>
		@php
		foreach($signatures as $key => $signature)
		{
			$signature_file = $signature->signature_file_name;
			$selected = '';
			if(old("signature_name"))
			{
				if(old("signature_name") == $signature_file)
				{
					$selected = 'selected="selected"';
				}				
			}
			else
			{
				if($document->signature_name == $signature_file && $selected == '')
				{
					$selected = 'selected="selected"';
				}
			}
			
			echo '<option value="'.$signature_file.'" '.$selected.' >'.$signature_file.'</option>';
		
		
		}
		@endphp		
	</select>
	</div>
	</div>
	
	<div class="col-sm-4" style="display:none;">
	<div class="form-group">
	<label for="">Signature Password* :</label>
	<input type="text" class="form-control" id="signature_password" name="signature_password" maxlength="50" value="{{ old('signature_password') }}">
	</div>
	</div>
	
	</div>
	@php
	if(Config::get('custom.environment') != "production")
	{
		//echo '<sub><b>For testing purpose you can select signature emudra.pfx & use password - emudhra</b></sub>';		
	}	
	@endphp	
	
	</fieldset>
	
	<fieldset>
        <legend>Document Meta Data</legend>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Title :</label> 
		<input type="text" class="form-control" name="document_title" id="document_title" maxlength="100" value="{{ old('document_title', $document->document_title) }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Subject :</label> 
		<input type="text" class="form-control" id="document_subject" name="document_subject" maxlength="100" value="{{ old('document_subject', $document->document_subject) }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Author :</label> 
		<input type="text" class="form-control" id="document_author" name="document_author" maxlength="100" value="{{ old('document_author', $document->document_author) }}" >
	</div>
	</div>
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Producer :</label> 
		<input type="text" class="form-control" id="document_producer" name="document_producer" maxlength="100" value="{{ old('document_producer', $document->document_producer) }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Creator :</label> 
		<input type="text" class="form-control" id="document_creator" name="document_creator" maxlength="100" value="{{ old('document_creator', $document->document_creator) }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Keywords :</label> 
		<input type="text" class="form-control" id="document_keywords" name="document_keywords" maxlength="100" value="{{ old('document_keywords', $document->document_keywords) }}" >
	</div>
	</div>
	</div>
	
	</fieldset>

	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
          
		  <div style="display:none;">
		  <label for=""><b>Upload PDF </b> :</label><br>
		  <div class="radio">
		  <label><input type="radio" name="pdf_count" value="1" {{ old('pdf_count', $document->pdf_count) == "1" ? 'checked' : '' }} >Single PDF</label> &nbsp;&nbsp;&nbsp;
		  <label><input type="radio" name="pdf_count" value="0" {{ old('pdf_count', $document->pdf_count) == "0" ? 'checked' : '' }} >Multiple PDFs</label>
		  </div>
		  <label for="file_size" style="color:red">Maximum upload file size : {{ config('custom.file_max_size') }} MB</label>
		  <input class="file file-upload" name='file' type='file' accept=".pdf, .PDF" />
		  <br>
		  </div>
		  <input type="hidden" name="pdf_signed" value="{{ $document->pdf_signed }}">	
		  <input type="hidden" name="pdf_original" value="{{ $document->pdf_original }}">
		  <input type="hidden" name="pdf_count" value="1">	
		  @php
		  if($document->pdf_count == 1)
		  {
			echo '<b>Uploaded Document : </b><a href="/download/original/'.$document->id_code.'" target="_blank">'.$document->pdf_original.'</a>';  
		  }
		  else
		  {
			  echo '<b>Uploaded Documents : </b><a href="/download/original/'.$document->id_code.'" target="_blank">Download</a>';  
		  }		  
		  @endphp		  
	</div>
	</div>	
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">	
	<input type="hidden" name="id" value="{{ $document->id_code }}">	
	<input type="hidden" name="file_list" id="file_list" value="{{ $document->pdf_original }}">	
	<input type="submit" name="btnSubmit" class="btn btn-success btn-block" value="Submit" id="btnSubmit" style="width:300px;margin-top:20px;">
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">

	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">

	</div>
	</div>
	</div>

<div class="form-group">
<div id="loader" style=" display:none;margin-top:2px;">
<img src="/images/loader.gif" style="height:45px; width:auto; margin-bottom:5px;" >
<br>
<small>Please wait .... </small>
</div>			
</div>
</form>
<br><br><br><br><br><br>
</div>


	
@endsection

@section('scripts')	
   
<script>
$( document ).ready(function() {	
	   
	// $(document).on('change', '.file-upload', function () {
	
	// var fileExtension = this.files[0].name.replace(/^.*\./, '');
	// if(fileExtension.toLowerCase() != "pdf")
	// {
	// 	alert("Only pdf files are allowed to upload");
	// 	$(this).val(null);
	// 	return false;
	// }
	
	// var fsize = this.files[0].size;
	// var maxSize = {{ config('custom.file_max_size') }};
	// fsize = fsize/1000000;
	
	// if(fsize >  maxSize)
	// {
	// 	alert("Your invoice file is too big. Please upload a file smaller than " + maxSize + " MB");
	// 	$(this).val(null);
	// 	return false;
	// }
	
	
	//});
	
	// Custom Page Number
	
	if($('#signature_page_option').val() != "CUSTOM")
	{
		$("#custom_page_no").prop('required',false);
		$("#custom_page_no").prop('disabled',true);	
		$("#custom_page_no_mandate").html(" : ");
		$("#custom_page_no").val('');
	}
	
	$('#signature_page_option').on('change', function() {
						
		if(this.value == "CUSTOM")
		{			
			//alert("Invoice status must be Downloaded in order to process it further.");
			$("#custom_page_no").prop('required',true);	
			$("#custom_page_no").prop('disabled',false);	
			$("#custom_page_no_mandate").html("* : ");	
				
		}
		else
		{
			$("#custom_page_no").prop('required',false);
			$("#custom_page_no").prop('disabled',true);	
			$("#custom_page_no_mandate").html(" : ");
			$("#custom_page_no").val('');
		}	

	});

		
	$( "#frmDigiSign" ).submit(function( event ) {
	  $('#btnSubmit').css('display', 'none');
	  $('#loader').css('display', 'block');	  
		
	});
	
});

</script>
@endsection