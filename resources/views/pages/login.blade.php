<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>Login - {{ Config::get('custom.site_name') }}</title>

        <!-- Bootstrap Core CSS -->
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="{{ asset('css/metisMenu.min.css') }}" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="{{ asset('css/template.css') }}" rel="stylesheet">
        <link href="{{ asset('css/home.css') }}" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body class="bgLogin">

        <div class="container" >
		
		<div id="containerLogo">  
		  <div id="infoi">
			
		  </div>
		</div>
			<center>
			
			<h2 >{{ Config::get('custom.site_name') }}</h2>
		
			@if(session()->get('error'))
			<div class="alert alert-danger" style="width:600px;">
			<i class="fa fa-exclamation-triangle"></i>
			  {{ session()->get('error') }}  
			</div>
			@endif

			@if(Session::has('password-success'))
				<div class="alert alert-success">
				   <i class="fa fa-check-circle"></i>
					{{ Session::get('password-success') }}
					<?php Session::forget('password-success');?>
				</div>
			@endif
			@if (session('status'))
			<div class="alert alert-success">
			{{ session('status') }}
			</div>
			@endif
			</center>
			
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading" style="background-color:#87694F;color:#DDD3C7;">
                            <h3 class="panel-title"><b>Please Sign In </b></h3>
                        </div>
                        <div class="panel-body">
						
						<center>
						
						<b>{{ Config::get('custom.environment') != 'production' ? 'QA Instance': '' }}</b>

						<div class="loginError">
						@php
						if($errors->any())
						{
							echo "<i class='fa fa-exclamation-triangle fa-fw'></i>";
							echo $errors->first();
						}
						else
						{
							if(Request::segment(2) == "error")
							{
								if(Request::segment(3) == "inactive")
								{
									echo "<i class='fa fa-exclamation-triangle fa-fw'></i>";
									echo "Your account is inactive.<br>Please contact Portal Admin to activate your account.";
								}
								else if(Request::segment(3) == "password")
								{
									echo "<i class='fa fa-exclamation-triangle fa-fw'></i>";
									echo 'Your Password is expired. <a href="/passwordExpiration" style="color:blue;">Change your password.</a>';
								}
								else if(Request::segment(3) == "locked")
								{
									echo "<i class='fa fa-exclamation-triangle fa-fw'></i>";
									echo 'Your account has been locked because you entered wrong credentials more than '.$setting->password_count_block.' times. Please contact Portal Admin to unlock.';
								}
							}						
						}	
						
						@endphp
						
						</div>					
						
						</center>						

                            <form method="POST" action="/login">
							{{ csrf_field() }}
                                <fieldset>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Email or Username" name="email" type="text" 
                                       value="<?php if (Cookie::get('email') !== null){
                                       echo 	Cookie::get('email'); 
										} ?>"
                                        autofocus required>
                                    </div>	
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Password" name="password" type="password" value="" required>
                                    </div>
									
									@php
									$captcha = 0;
									if($setting->captcha)
									{
										$captcha = 1;
									@endphp
									<p><img src="/captcha.php" width="130" height="38" border="1" alt="CAPTCHA"></p>
									<p><input type="text" style="width:90px;"  maxlength="5" name="captcha" required value="">
									<small>Enter the digits from the image into this box</small></p>								
									@php
									}
									@endphp
									<input name="isCaptcha" type="hidden" value="{{ $captcha }}">
									
									<table width="99%">
									<tr>
									<td>
									<button type="submit" class="btn btn-primary"  >Login</button>
									</td>
									<td align="right">
									
                                            <div class="checkbox">
                                        <label>
                                            <input name="remember" type="checkbox" value="on">Remember Me
                                        </label>
                                    </div>
                                    
									</td>
									</tr>
									</table>
                                    <div class="checkbox" >
                                        
                                    </div>
									
                                    <!-- Change this to a button or input when using this as a form -->
									
                                    
									
									<a href="/forgot-password" class="panel-link"  >Forgot Password?</a>
									
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
		
		
		<!-- Login 2 -->
		
		<!-- End Login 2 -->
		
		
		

        <!-- jQuery -->
        <script src="{{ asset('js/jquery.min.js') }}"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="{{ asset('js/metisMenu.min.js') }}"></script>

        <!-- Custom Theme JavaScript -->
        <script src="{{ asset('js/template.js') }}"></script>

    </body>
</html>
