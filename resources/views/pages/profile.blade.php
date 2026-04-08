@extends('layouts.master')

@section('content')

<table border="0" width="100%" class="tblTop">
    <tr>
    <td>
	<div class="page-title">Update Profile</div>
	<a href="#" class="btn btn-primary btnBack" onclick="history.go(-1);" >Back</a>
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

   @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div>
    @endif
	
	<form method="post" id="frmUser" action="/profile/update">
        {{ csrf_field() }}
        <div class="form-group">
		
			@php
			if( auth()->check() )
			{
				$userName = auth()->user()->name;
				$userEmail = auth()->user()->email;
				$userPhone = auth()->user()->phone;
			}				
			@endphp
			
	
            <label for="name">Name : *</label>
			

            <input type="text" class="form-control" id="name" name="name" value="{{ $userName }}" required>
        </div>
 
        <div class="form-group">
            <label for="email">Email : </label>
            <input type="email" class="form-control" id="email" name="email" readonly value="{{ $userEmail }}" >
        </div>

        <div class="form-group">
            <label for="mobile_number">Mobile Number : *</label>
            <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="{{ $userPhone }}" pattern="[7-9]{1}[0-9]{9}"  maxlength="10" title="Mobile number should be 10 digits, starting with 7,8 or 9" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required> 
        </div>

         <div class="form-group">
            <label for="current_password">Current Password : *</label>
            <input type="password" class="form-control" id="current_password" name="current_password" required>
        </div>
				
        <div class="form-group">
            <label for="password">New Password : </label>
            <input type="password" class="form-control" id="password" name="password" >
        </div>
 
        <div class="form-group">
            <label for="confirm_password">Password Confirmation : </label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" S>
        </div>

 <div style="width:500px;margin-bottom:20px;"> 
        <small style="font-size:11px;color:red;">Your password must be minimum 
        {{ $num }} characters long. Should contain at least one lowercase letter, <br>one uppercase letter, one numeric digit, and one special character.</small>
    </div>
 
        <div class="form-group"> 
													
            <button style="cursor:pointer" type="submit" class="btn btn-primary">Submit</button>
        </div>
        {{-- @include('partials.formerrors') --}}
    </form>
	

@stop