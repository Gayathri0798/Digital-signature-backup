<!DOCTYPE html>
<html>
<head>
    <title>{{ Config::get('custom.site_name') }} Portal Password has been Reset</title>
</head>

<body>

<table class="table table-hover table-border">
<tr>
<td style="background-color:#000000;">
<div class="row">
                    <div class="col-md-2 col-xs-12">
                            <img src="" alt="logo">
                    </div>
                    
                </div>
</td>
</tr>
	
	<tr>
	<td>
	<p>Dear {{ $name }},</p>
	<p>You are receiving this email because your {{ Config::get('custom.site_name') }} Portal account password has been reset.<br/><br/>
	
	If you have not performed this activity, please contact portal Admin.


</p>
<p style="color:#000;"><br/>Best Regards,<br/>{{ Config::get('custom.site_name') }} Portal Admin</p>
	</td>
	</tr>
</table>
</body>

</html>