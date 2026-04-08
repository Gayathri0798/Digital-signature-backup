
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" style="background-color:#4F2366;" role="navigation" >
                <div class="navbar-header">
                    <a href="{{ Config::get('custom.site_url') }}"><img src="{{ Config::get('custom.site_url') }}/images/logo.png" border="0" style="height:48px;width:auto;padding:2px;"></a>
                </div>
				
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <ul class="nav navbar-nav navbar-left navbar-top-links">
                    <li><a href="{{ Config::get('custom.site_url') }}" style="font-size:23px;">{{ Config::get('custom.site_name') }} <sup>{{ Config::get('custom.environment') != 'production' ? 'QA Instance': '' }}</sup></a></li>
                </ul>

                <ul class="nav navbar-right navbar-top-links">
                    
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user fa-fw"></i>
                            @if( auth()->check() )
                            {{ auth()->user()->name }} 
                            @endif                      
                            <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <!-- <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a></li> -->
                            <li><a href="/profile"><i class="fa fa-user fa-fw"></i> Profile</a></li>                             
                            <li class="divider"></li>
                            <li><a href="/logout"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <!-- /.navbar-top-links -->

                <div class="navbar-default sidebar" role="navigation">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav" id="side-menu">
                            <li class="sidebar-search" style="display:none;" >
                                <div class="input-group custom-search-form">
                                    <input type="text" class="form-control" placeholder="Search ">
                                    <span class="input-group-btn">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                            </li>
                            <li><a href="/"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a></li>
                            <li><a href="/users/front"><i class="fa fa-user fa-fw"></i> Users</a></li>
							<li><a href="/users/admin"><i class="fa fa-user-secret fa-fw"></i> Admin</a></li>
							@php
							if(auth()->check())
							{
								if(auth()->user()->id == 123456 )
								{								
									@endphp																									
									<li><a href="/settings"><i class="fa fa-cogs fa-fw"></i> Settings</a></li>
									
									@php
								}								
							}
							@endphp
							
							<li><a href="/admin/activity-logs"><i class="fa fa-address-card-o"></i> &nbsp; Activity Logs</a></li>
							<li><a href="/admin/error-logs"><i class="fa fa-address-card-o"></i> &nbsp; Error Logs</a></li>									
							<li>
                                <a href="/admin/upload-signature"><i class="fa fa-upload fa-fw"></i> Upload Signature</a>
                            </li>
							
                            
                        </ul>
                    </div>
                    <!-- /.sidebar-collapse -->
                </div>
                <!-- /.navbar-static-side -->
            </nav>