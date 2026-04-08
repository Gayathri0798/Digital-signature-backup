@extends('layouts.master')
 
@section('content')	
<link href="{{ Config::get('custom.site_url') }}/js/dropzone/dropzone.css" rel="stylesheet">

<style>
.dz-max-files-reached { pointer-events: none; cursor: default; }	
.dz-remove { pointer-events: all; cursor: default; } 
.errorMaxFiles {display:none; color:red;}
.swal-wide{
    width:50px !important;
}
</style>
	
<table border="0" width="100%" class="tblTop">
<tr>
<td>
<div class="page-title">e-Sign PDF with Digital Signature</div>		
</td>
<td>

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
		<input type="text" class="form-control" id="title" name="title" maxlength="100" value="{{ old('title', 'Test') }}" required>
    </div>	
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Signature Page * :</label>
	<select name="signature_page_option" id="signature_page_option" class="form-select" required>
		<option value="">Select Page Option</option>
		<option value="F" {{ (old('signature_page_option') == "F" ? "selected":"") }} selected >First Page</option>
		<option value="L" {{ (old('signature_page_option') == "L" ? "selected":"") }}>Last Page</option>
		<option value="ALL" {{ (old('signature_page_option') == "ALL" ? "selected":"") }}>All Pages</option>
		<option value="CUSTOM" {{ (old('signature_page_option') == "CUSTOM" ? "selected":"") }}>Custom Page Number</option>
	</select>
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Custom Page Number <span id="custom_page_no_mandate">:</span></label> 
	<input type="number" class="form-control"  name="custom_page_no" id="custom_page_no" min="1" maxlength="10" value="{{ old('custom_page_no') }}" >
	</div>
	</div>		
	</div>

	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">X-coordinate * :</label>
	<input type="number" name="x_coordinate" id="x_coordinate" class="form-control" maxlength="10" value="{{ old('x_coordinate',300) }}" required>
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
	<label for="">Y-coordinate * :</label> 
	<input type="number" name="y_coordinate" id="y_coordinate" class="form-control" maxlength="10" value="{{ old('y_coordinate',300) }}" required>
	</div>
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
	
	<label for="visibility">Signature Visibility * :</label>
        <div class="row">
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="signature_visibility" value="1" @if(old('signature_visibility') == "1") checked @endif @if(old('signature_visibility') == "") checked @endif>Visible</label>
		</div></div>
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="signature_visibility" value="0" @if(old('signature_visibility') == "0" ) checked @endif>Hidden</label>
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
         <input type="text" name="signature_reason" id="signature_reason" class="form-control"  maxlength="200" value="{{ old('signature_reason') }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Location :</label> 
		<input type="text" name="signature_location" id="signature_location"  class="form-control"  maxlength="100" value="{{ old('signature_location') }}" >
	</div>
	</div>
	
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Background Logo * :</label>
         <div class="row">
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="background_logo" value="1" @if(old('background_logo') == "1") checked @endif @if(old('background_logo') == "") checked @endif >Yes</label>
		</div>
		</div>
		<div class="col-sm-3">
		<div class="radio">
		  <label><input type="radio" name="background_logo" value="0" @if(old('background_logo') == "0") checked @endif >No</label>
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
	<select name="signature_name" id="signature_name" class="form-select" required>
	<option value="">Select Signature</option>
	@php
	
	foreach($signatures as $key => $signature)
	{
		$signature_file = $signature->signature_file_name;
		$selected = '';
		if(old("signature_name") == $signature_file)
		{
			$selected = 'selected="selected"';
		}		
		echo '<option value="'.$signature_file.'" '.$selected.'>'.$signature_file.'</option>';
	}
	@endphp
		
	</select>
	</div>
	</div>
	
	<div class="col-sm-4" style="display:none;">
	<div class="form-group">
	<label for="">Signature Password* :</label>
	<input type="text" class="form-control" id="signature_password" name="signature_password" maxlength="50" value="{{ old('signature_password') }}" >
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
		<input type="text" class="form-control" name="document_title" id="document_title" maxlength="100" value="{{ old('document_title') }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Subject :</label> 
		<input type="text" class="form-control" id="document_subject" name="document_subject" maxlength="100" value="{{ old('document_subject') }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Author :</label> 
		<input type="text" class="form-control" id="document_author" name="document_author" maxlength="100" value="{{ old('document_author') }}" >
	</div>
	</div>
	</div>
	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Producer :</label> 
		<input type="text" class="form-control" id="document_producer" name="document_producer" maxlength="100" value="{{ old('document_producer') }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Creator :</label> 
		<input type="text" class="form-control" id="document_creator" name="document_creator" maxlength="100" value="{{ old('document_creator') }}" >
	</div>
	</div>
	<div class="col-sm-4">
	<div class="form-group">
		<label for="">Document Keywords :</label> 
		<input type="text" class="form-control" id="document_keywords" name="document_keywords" maxlength="100" value="{{ old('document_keywords') }}" >
	</div>
	</div>
	</div>
	
	</fieldset>
		
	<div class="row">		
		<div class="col-sm-3">
		<label for=""><b>Upload PDF </b>* :</label><br>
		<div class="radio">
		  <label><input type="radio" name="pdf_count" value="1" @if(old('pdf_count') == "1") checked @endif @if(old('pdf_count') == "") checked @endif>Single PDF</label> &nbsp;&nbsp;&nbsp;
		  <label><input type="radio" name="pdf_count" value="0" @if(old('pdf_count') == "0" ) checked @endif>Multiple PDFs</label>
		</div>
		</div>		
	</div>
	
	<div class="row" id="pdf_single">
	<div class="col-sm-4">
	<div class="form-group">         
		  <label for="file_size" style="color:red">Maximum upload file size : {{ config('custom.file_max_size') }} MB</label>
		  <input class="file file-upload" name='file' type='file' id="file" accept=".pdf, .PDF" required />
	</div>
	</div>	
	</div>
	
	<div class="row" id="pdf_multiple">
	<div class="col-sm-12">
	<div class="form-group">         
	<label for="file_size" style="color:red">Maximum upload file size : {{ config('custom.file_max_size') }} MB. Maximum file count : 20</label>
	<div id="dZUpload" class="dropzone">
      
	  <div class="dz-default dz-message">
            <h3 class="sbold">Drop files here to upload</h3>
            <span>You can also click to open file browser</span>
        </div>


	</div>
	<span class="errorMaxFiles" ><b>Maximum limit of 10 files has reached</b></span>
	</div>
	</div>
	</div>

	
	<div class="row">
	<div class="col-sm-4">
	<div class="form-group">
	<input type="hidden" name="file_list" id="file_list" value="">	
	<input type="hidden" name="file_prefix" id="file_prefix" value="@php echo time(); @endphp">	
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

<br><br><br><br><br><br><br><br><br>
</div>


	
@endsection

@section('scripts')	

<script src="{{ Config::get('custom.site_url') }}/js/dropzone/dropzone.js"></script>
   
<script>
$( document ).ready(function() {	
	   
	$(document).on('change', '.file-upload', function () {
	
	var fileExtension = this.files[0].name.replace(/^.*\./, '');
	if(fileExtension.toLowerCase() != "pdf")
	{
		alert("Only pdf files are allowed to upload");
		$(this).val(null);
		return false;
	}
	
	var fsize = this.files[0].size;
	var maxSize = {{ config('custom.file_max_size') }};
	fsize = fsize/1000000;
	
	if(fsize >  maxSize)
	{
		alert("Your invoice file is too big. Please upload a file smaller than " + maxSize + " MB");
		$(this).val(null);
		return false;
	}
	
	
	});
	
	// Custom Page Number
	
	$("#custom_page_no").prop('required',false);
	$("#custom_page_no").prop('disabled',true);	
	$("#custom_page_no_mandate").html(" : ");
	$("#custom_page_no").val('');
	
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
	  
	  var pdf_count =  $('input[name="pdf_count"]:checked').val();
	  
	  if(pdf_count == 0)
	  {
		var file_list = $.trim($("#file_list").val());
		if(file_list == '' ||  file_list == "|")
		{			
			swal("Error", "Please select PDF file", "error");			
			return false;
		}		
	  }
	  
	  $('#btnSubmit').css('display', 'none');
	  $('#loader').css('display', 'block');
	  
	});
		
	showMultiplePdf();
	$("[name=pdf_count]").click(function(){            
            showMultiplePdf();
    });
		
   	 	
});

function showMultiplePdf()
{
	var pdf_option = $('input[name="pdf_count"]:checked').val();

	if(pdf_option == 1)
	{
		$('#pdf_single').show();
		$('#pdf_multiple').hide();
		$("#file").prop('required',true);	
	}
	else
	{
		$('#pdf_single').hide();
		$('#pdf_multiple').show();
		$("#file").prop('required',false);	
	}
	
	$('form input[name=pdf_count]').blur();
			
}


/* Multiple file upload start */

Dropzone.prototype.isFileExist = function(file) {
      var i;
      if(this.files.length > 0) {
        for(i = 0; i < this.files.length; i++) {
          if(this.files[i].name === file.name 
            && this.files[i].size === file.size 
            && this.files[i].lastModifiedDate.toString() === file.lastModifiedDate.toString())
           {
               return true;
           }
        }
      }
      return false;
    };

Dropzone.prototype.addFile = function(file) {
      file.upload = {
        progress: 0,
        total: file.size,
        bytesSent: 0
      };
      if (this.options.preventDuplicates && this.isFileExist(file)) {
        alert(this.options.dictDuplicateFile);
        return;
      }
      this.files.push(file);
      file.status = Dropzone.ADDED;
      this.emit("addedfile", file);
      this._enqueueThumbnail(file);
      return this.accept(file, (function(_this) {
        return function(error) {
          if (error) {
            file.accepted = false;
            _this._errorProcessing([file], error);
          } else {
            file.accepted = true;
            if (_this.options.autoQueue) {
              _this.enqueueFile(file);
            }
          }
          return _this._updateMaxFilesReachedClass();
        };
      })(this));
    };
	
Dropzone.options.dZUpload = {
  url: "{{ Config::get('custom.site_url') }}/upload.php",
  //autoProcessQueue:false,  
  paramName: "file2", // The name that will be used to transfer the file
  maxFilesize: 2, // MB
  maxFiles:10,
  acceptedFiles:'.pdf,.PDF',
  addRemoveLinks:true,  
  dictDefaultMessage: 'Click within this box to select files OR drag & drop files',
  
  dictDuplicateFile: "Duplicate Files Cannot Be Uploaded",

	preventDuplicates: true,

  accept: function(file, done) {
    if (file.name == "JB.pdf") 
	{
      done("Naha, you don't.");// file will not get uploaded. Will be shown in preview
    }
    else 
	{
	  done(); 
	}
  },
  init: function() {
    this.on("maxfilesexceeded", function(file){        
		this.removeFile(file);
		document.getElementsByClassName("errorMaxFiles")[0].style.display = "block";
    });
	
	this.on("removedfile", function(file){
        if(this.files.length < this.options.maxFiles) 
		{
            document.getElementsByClassName("errorMaxFiles")[0].style.display = "none";
        }
    });
		
	this.on("addedfile", function(file){
    	if(this.files.length >= this.options.maxFiles) 
		{
            document.getElementsByClassName("errorMaxFiles")[0].style.display = "block";
        }		
    });
	
	this.on("success", function(file) {
		  //alert(file.name);
		  $("#file_list").val($("#file_list").val()+file.name+'|');
		  
	});
	
	this.on('sending', function(file, xhr, formData){
		var file_prefix = $('#file_prefix').val();
		formData.append('file_prefix', file_prefix);
		});

	this.on("removedfile", function(file) {
		  //alert(file.name);
		  $("#file_list").val($("#file_list").val().replace(file.name+'|',''));
			
		  $.ajax({
           type: 'POST',
           url: '{{ Config::get('custom.site_url') }}/upload.php',
           data: {name: file.name,request: 'delete',file_prefix: $('#file_prefix').val() },
           sucess: function(data){
              //console.log('success: ' + data);
           }
         });
		 
	});
		
	
  }
};

/* Multiple file upload end */

	
</script>
@endsection