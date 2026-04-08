@extends('layouts.master')

@section('content')

<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">Help</div>	
	
	</td>
    </tr>
    </table>
	
	<p style="color:#0095CB;font-weight:bold;margin-top:20px;margin-bottom:20px;">
	Below is short description of various fields to be filled while creating digitally signed pdf
	</p>	
	
	<div class="help">
	<ol>
	  <li>Title for Reference</li>
	  <p>
	  Put any suitable title for reference of the transaction.
	  </p>
	  
	  <li>Signature Page</li>
	  <p>
	  Select page of the pdf document where digital signature is to be displayed.
	  </p>
	  
	  <li>Custom Page Number</li>
	  <p>
	  Enter page number if digital signature is to be displayed on specific page.
	  </p>
	  
	  <li>X-coordinate</li>
	  <p>
	  Enter position of signature in pdf document from the left side of the document.
	  </p>
	  
	  <li>Y-coordinate</li>
	  <p>
	  Enter position of signature in pdf document from the top side of the document.
	  </p>
	  
	  <li>Signature Visibility</li>
	  <p>
	  Select whether digital signature is to be displayed in pdf document or it is to be kept hidden.
	  </p>
	  
	  <li>Reason </li>
	  <p>
	  Enter reason to be displayed on digital signature.
	  </p>
	  
	  <li>Location</li>
	  <p>
	  Enter location to be displayed on digital signature.
	  </p>
	  
	  <li>Background Logo</li>
	  <p>
	  Select whether company logo is to be displayed in the background of digital signature.
	  </p>
	  <li>Signature </li>
	  <p>
	  Select digial signature which you want to apply on pdf file.
	  </p>
	  
	  <li>Document Title</li>
	  <p>
	  Enter title to be displayed in property section of pdf document.
	  </p>
	  
	  <li>Document Subject</li>
	  <p>
	  Enter subject to be displayed in property section of pdf document.
	  </p>
	  
	  
	  <li>Document Author</li>
	  <p>
	  Enter author name to be displayed in property section of pdf document.
	  </p>
	  
	  <li>Document Producer</li>
	  <p>
	  Enter producer name to be displayed in property section of pdf document.
	  </p>
	  
	  <li>Document Creator</li>
	  <p>
	  Enter creator name to be displayed in property section of pdf document.
	  </p>
	  
	  <li>Document Keywords :</li>
	  <p>
	  Enter keywords to be displayed in property section of pdf document.
	  </p>
	    
	 </ol>
	</div>
		
	<div class="totop"><i class="fa fa-arrow-up fa-fw"></i> Back to Top</div>
		
	
@stop

@section('scripts')	   
<script>
$( document ).ready(function() {	
	   
	$('.totop').tottTop({
			scrollTop: 300, // The height of the document which will show a button
			duration: 500, // scroll animation duration
			scrtollTopBtnDuration: 500 // button show animation duration
		});			
   	 	
});
	
</script>
@endsection
