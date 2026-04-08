@extends('layouts.master')
 
@section('content')

@php
    $authView = 0;    
    $authEdit = 0;
    
    if(Auth::user()->isAuthorized('user', 'view'))
    {
        $authView = 1;      
    }
    if(Auth::user()->isAuthorized('user', 'edit'))
    {
        $authEdit = 1;      
    }
	
	// Testing
	$authView = 1;    
    $authEdit = 1;    
	
    @endphp
 
	<table border="0" width="100%" class="tblTop">
	<tr>
	<td><h1 class="page-header2">Edit User Details</h1></td>
	<td width="50" align="right"><a href="#" class="btn btn-primary back" onclick="history.go(-1);">Back</a></td>
	</tr>
	</table>
	
	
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
    if($authView == 1)
    {
        $disabled = '';
        if($authEdit == 0)
        {   
            $disabled = 'disabled="disabled"';
        }

    @endphp
    
    <fieldset class="authFieldset" {{ $disabled }} >		
        <form method="post" id="frmUser" action="/user/update">
            {{ csrf_field() }}
            <br>
            <p style="color:red;font-size: 12px">* denotes mandatory fields</p>
            <div class="form-group">	
    	        <label for="name">Name : *</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $User->name }}" required>            
                <div id="nameList"></div>
            </div>
     
            <div class="form-group">
                <label for="email">Email : *</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $User->email }}" required>
            </div>

            <div class="form-group" style="display: none;" >
                <label for="company">Select Company *</label>
                 <select name="company" id="company" class="form-select" required >
                    <option value="">Select Company</option>
                    @foreach($company_list as $company)
                    <option value="{{ $company->id }}" @php if($User->company){if($company->id == $User->company) echo 'selected="selected"';} @endphp>{{ $company->company_name }}</option>        
                    @endforeach 
                    </select>
                </div>

            <div class="form-group">
                <label for="mobile_number">Mobile Number : </label>
                <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="{{ $User->phone }}" pattern="[7-9]{1}[0-9]{9}"  maxlength="10" title="Mobile number should be 10 digits, starting with 7,8 or 9" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" >
            </div>

             <div class="form-group" style="display: none;" >
                <label for="role">Select Role *</label>
                 <select name="role[]" id="role" class="form-select" multiple="multiple" style="display: none;">
                    @foreach($role_list as $role)
                     <?php 
                         $role_user = DB::table('role_user')
                                                ->select('*')
                                                ->where('role_id', '=', $role->id)
                                                ->where('user_id', '=', $User->id)
                                                ->get(); 
                                           // dd($buyer_user);die;
                        ?>
                        @if(count($role_user)>0)
                        <option value="{{ $role->id }}" selected="selected"> {{ $role->name }} </option>
                        @else
                        <option value="{{ $role->id }}"> {{ $role->name }} </option>
                        @endif      
                    @endforeach 
                    
                </select>
                <!-- <input type="hidden" name="category_search" id="category_search"  value="" data-validation="required"/> -->
            </div>
			
			<div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password">
			</div>
 
			<div class="form-group">
				<label for="password_confirmation">Password Confirmation:</label>
				<input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
			</div>
	 
            <div class="form-group">
                <label for="bandwidth">Is Locked: </label>
                <select class="form-control" name="is_locked">
                  <option value=""> Select Type </option>
                  <option value="1" <?php  if($User->is_locked == 1){ echo 'selected';} ?>> Yes </option>
                  <option value="0" <?php  if($User->is_locked == 0){ echo 'selected';} ?>> No</option>
                </select>
            </div>
     
            <div class="form-group"> 
    			
    			<input type="hidden" id="id" name="id" value="{{ $User->id }}" >
    			<input type="hidden" id="user_type" name="user_type" value="{{ $User->user_type }}" >
    					
                <button style="cursor:pointer" type="submit" class="btn btn-primary">Submit</button>
            </div>
            {{-- @include('partials.formerrors') --}}
        </form>
    </fieldset>
	
    @php    
    
        if($disabled != '')
        {
            echo '<div class="authErr">You do not have permission to update RSS link details.</div>';
        }
        
    }
    else
    {
        echo '<div class="authErr">You do not have permission to view RSS Link.</div>';
    }
    @endphp
	
@endsection

@section('scripts')	   
<script>
$( document ).ready(function() {
   

}); 
</script>
@endsection
