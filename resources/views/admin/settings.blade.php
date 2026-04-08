@extends('layouts.master')

@section('content')

<h1 class="page-header">Settings</h1>
	
	 @if(Session::has('success'))
        <div class="alert alert-success">
           <i class="fa fa-check-circle"></i>
            {{ Session::get('success') }}
            <?php Session::forget('success');?>
        </div>
     @endif
	
	@if(Session::has('error'))
        <div class="alert alert-danger">
           <i class="fa fa-check-circle"></i>
            {{ Session::get('error') }}
            <?php Session::forget('error');?>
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
	
	@php	
	//if(Auth::user()->isAuthorized('setting', 'view'))
	//{	
		$disabled = '';
		if(!Auth::user()->isAuthorized('setting', 'edit'))
		{	
			//$disabled = 'disabled="disabled"';
		}
		
	@endphp
	<fieldset class="authFieldset" {{ $disabled }} >

	<form method="post" id="frmUser" action="/settings/update">
        {{ csrf_field() }}
		
			@php
			if( auth()->check())
			{
				$data =  DB::table('settings')
                                ->where('id', 1)
                                ->first();
			}				
			@endphp
			
	<!-- //auth()->user()->name; -->
		
		<!-- 
        <div class="form-group">
            <label for="name">Password Link Expire Days : *</label>			

            <input type="text" class="form-control" id="link_expire" name="link_expire" value="{{ $data->password_link_expire }}" required>
        </div>
		-->
	
        
        <div class="form-group">
            <label for="name">Password Length : *</label>     

            <input type="text" class="form-control" id="password_length" name="password_length" value="{{ $data->password_length }}" required>
        </div>

        <hr>
        <div class="form-group">
              <label for="name">Password Expire Days : *</label>     

              <input type="text" class="form-control" id="password_duration" name="password_duration" value="{{ $data->password_duration }}" required>
        </div>
        
        <div class="form-group" style="display:none;">
              <label for="name">No of Previous Password Allowed : *</label>     

              <input type="text" class="form-control" id="password_count_block" name="password_count_block" value="{{ $data->password_count_block }}" required>
        </div>

        
        <div class="form-group" style="display:none;">
              <label for="name">Use Captcha ? :</label>    
              <select  class="form-control" id="captcha" name="captcha" required="">
                <option value="1" {{ $data->captcha == 1 ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ $data->captcha == 0 ? 'selected' : ''}}>No</option>
              </select> 
        </div>
        <hr>
       
 
        <div class="form-group"> 
													
            <button style="cursor:pointer" type="submit" class="btn btn-primary">Update</button>
        </div>
        {{-- @include('partials.formerrors') --}}
    </form>
	</fieldset>
	
	@php	
	/*	
		if($disabled != '')
		{
			echo '<div class="authErr">You do not have permission to update settings.</div>';
		}	
	}
	else
	{
		echo '<div class="authErr">You do not have permission to access settings.</div>';
	}
	*/
	@endphp
	
	<br><br><br><br>

@stop