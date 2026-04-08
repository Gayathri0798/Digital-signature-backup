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
        <link href="{{ Config::get('custom.site_url') }}/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="{{ Config::get('custom.site_url') }}/css/metisMenu.min.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="{{ Config::get('custom.site_url') }}/css/template.css" rel="stylesheet">
	    <link href="{{ Config::get('custom.site_url') }}/css/home.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="{{ Config::get('custom.site_url') }}/css/font-awesome.min.css" rel="stylesheet" type="text/css">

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
                            
                            <h2>{{ Config::get('custom.site_name') }}</h2>
                        
                            @if(session()->get('error'))
                            <div class="alert alert-danger" style="width:600px;">
                            <i class="fa fa-exclamation-triangle"></i>
                              {{ session()->get('error') }}  
                            </div>
                            @endif
                             @if(Session::has('password-success'))
                                <div class="alert alert-success">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    {{ Session::get('password-success') }}
                                    <?php Session::forget('password-success'); ?>
                                </div>
                             @endif
                            </center>
                            
   
            
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading" style="background-color:#87694F;color:#DDD3C7;">
                            <h3 class="panel-title"><b>Password Expired </b></h3>
                        </div>
                        <div class="panel-body">
                        
                        <center>
                        @if($errors->any())
                        <div class="loginError">
                        <i class='fa fa-exclamation-triangle fa-fw'></i>
                        {{$errors->first()}}
                        </div>
                        @endif
                        
                        </center>
                         <form class="" method="POST" action="{{ route('passwordExpiration') }}">
                            {{ csrf_field() }}
                            <fieldset>

                            <div class="form-group {{ $errors->has('current-password') ? ' has-error' : '' }}">
                               <!--  <label for="new-password" class=" control-label">Current Password</label> -->

                                    <input id="current-password" type="password" class="form-control" name="current-password" placeholder="Current Password" required>

                                 <!--    @if ($errors->has('current-password'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('current-password') }}</strong>
                                    </span>
                                    @endif -->
                            </div>

                            <div class="form-group{{ $errors->has('new-password') ? ' has-error' : '' }}">

                                    <input id="new-password" type="password" class="form-control" name="new-password" placeholder="New Password" required>

                                   <!--  @if ($errors->has('new-password'))
                                        <span class="help-block">
                                        <strong>{{ $errors->first('new-password') }}</strong>
                                    </span>
                                    @endif -->
                            </div>

                            <div class="form-group">
                                
                                    <input id="new-password-confirm" type="password" class="form-control" name="new-password_confirmation" placeholder="Confirm New Password" required>
                            </div>

                            <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        Change Password
                                    </button>
                            </div>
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
        <script src="{{ Config::get('custom.site_url') }}/js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/startmin.js"></script>

    </body>
</html>
