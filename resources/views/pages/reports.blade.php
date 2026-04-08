@extends('layouts.master')
 
@section('content')
 	
	<table border="0" width="100%" class="tblTop">
	<tr>
	<td><h1 class="page-header2">Reports</h1></td>
	<td width="350" align="right">
	
	</td>
	</tr>
	</table>	
	<br>	
	<form method="POST" action="{{ route('export.report') }}" id="frmReport" enctype="multipart/form-data" >
        {{ csrf_field() }}		
		<table border="0" width="1050" class="content">
		<tr>
		<td>			
		</td>
		<td valign="top">			
		</td>
		</tr>
		<tr>
		<td>			
			<button style="cursor:pointer" type="submit" id="btnSubmit" class="btn btn-primary">Download Data</button>						
		</td>
		</tr>
		</table>		
    </form>
	
	
@endsection