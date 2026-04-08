<!DOCTYPE html>
<html>
<head>
    <title>{{ Config::get('custom.site_name') }} Portal User Deactivation</title>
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
	<p>Your {{ Config::get('custom.site_name') }} Portal account has been Deactivated.<br/><br/>
</p>
<p style="color:#000;"><br/> Best Regards,<br/>{{ Config::get('custom.site_name') }} Portal Admin</p>
	</td>
	</tr>
</table>
</body>

</html>