<!DOCTYPE html>
<html>
<head>
    <title>{{ Config::get('custom.site_name') }}</title>
</head>

<body>

<table class="table table-hover table-border">
<tr>
<td style="background-color:#000000;">
<div class="row">
                    <div class="col-md-2 col-xs-12">
                            <img src="">
                    </div>
                    
                </div>
</td>
</tr>
	<tr>
	<td>
	<p>Dear {{ $name }},</p>
	<p>Your {{ Config::get('custom.site_name') }} portal account has been created.<br/><br/>
		Your Username is <b>: {{ $email }} </b><br/><br/>
		Please click on the link below to set your password to enable login.<br/><br/>
	<a href="{{ $link }}" target="_blank" >{{ $link }}</a><br/><br/>
	 The above link expires after {{ $password_link_expire }} days of receipt of notification.<br/> 
</p>
<p style="color:#000;"><br/>Best Regards,<br/>{{ Config::get('custom.site_name') }} Portal Admin</p>
	</td>
	</tr>
</table>
</body>

</html>