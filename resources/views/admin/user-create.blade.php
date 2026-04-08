
@extends('layouts.master')

@section('content')

   @php
    $authView = 0;
    $authCreate = 0;
 
    if(Auth::user()->isAuthorized('user', 'view'))
    {
        $authView = 1;      
    }
    if(Auth::user()->isAuthorized('user', 'create'))
    {
        $authCreate = 1;        
    }
	
	// Roles module not added
	$authView = 1;
    $authCreate = 1; 
 
    @endphp
 	
	<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">Create New {{ ucfirst(Request::segment(2)) }} User</div>
	<a href="#" class="btn btn-primary btnBack" onclick="history.go(-1);" >Back</a>
	</td>
    </tr>
    </table>
	<div class="div-hr"><div>
	
	@if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div>
    @endif
		
	@php   
    if($authView == 1 && $authCreate == 1)
    {
    @endphp
    <form method="POST" action="/user/store" id="frmUser" autocomplete="off" >
        {{ csrf_field() }}

        <p style="color:red;font-size: 12px">* denotes mandatory fields</p>

        <div class="form-group">
            <label for="name">Name : *</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            <div id="nameList"></div>
        </div>
 
        <div class="form-group">
            <label for="email">Email : *</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group" style="display:none;">
            <label for="company">Select Company *</label>
             <select name="company" id="company" class="form-select" required >
                
                @foreach($company_list as $company)
                <option value="{{ $company->id }}">{{ $company->company_name }}</option>        
                @endforeach 
            </select>
        </div>

		<div class="form-group">
			<label for="mobile_number">Mobile Number : </label>
			<input type="text" class="form-control" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" pattern="[7-9]{1}[0-9]{9}"  maxlength="10" title="Mobile number should be 10 digits, starting with 7,8 or 9" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" >	
		</div>
		
		<div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
 
        <div class="form-group">
            <label for="password_confirmation">Password Confirmation:</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>
 

        <div class="form-group" style="display: none;" >
            <label for="role">Select Role *</label>
             <select name="role[]" id="role" class="form-select" multiple="multiple" style="display: none;">
                @foreach($role_list as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>        
                @endforeach                 
            </select>
            <!-- <input type="hidden" name="category_search" id="category_search"  value="" data-validation="required"/> -->
        </div>
		
        <div class="form-group"> 
		<input type="hidden" name="user_type" id="user_type"  value="{{ Request::segment(2) }}" />
		
					
            <button style="cursor:pointer" type="submit" class="btn btn-primary">Submit</button>
        </div>
        {{-- @include('partials.formerrors') --}}
    </form>
	
	<div style="margin-top:30px; margin-bottom:20px;display:none;">
	Note : After creating a new user, you need to activate record. Once activated, 
	an email will be sent to user with link to set first time password.
	</div>
	
    @php    
    }
    else
    {
        echo '<div class="authErr">You do not have permission to create user.</div>';
    }
    @endphp
	
	
@endsection

@section('scripts')	   
<script>
$( document ).ready(function() {
	
	
}); 
	
</script>
@endsection
