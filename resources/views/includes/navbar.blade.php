
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" style="background-color:#4F2366;" role="navigation" >
                <div class="navbar-header">
                    <a href="{{ Config::get('custom.site_url') }}"><img src="/images/logo.png" border="0" style="height:48px;width:auto;padding:2px;"></a>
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
                    <li class="dropdown navbar-inverse" style="display:none;" >
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-bell fa-fw"></i> <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-alerts">
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-comment fa-fw"></i> New Comment
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                        <span class="pull-right text-muted small">12 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-envelope fa-fw"></i> Message Sent
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-tasks fa-fw"></i> New Task
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <div>
                                        <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                        <span class="pull-right text-muted small">4 minutes ago</span>
                                    </div>
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a class="text-center" href="#">
                                    <strong>See All Alerts</strong>
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="fa fa-user fa-fw"></i> 
							@if( auth()->check() )
							{{ auth()->user()->name }} 
							@endif
							<b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user" >
                            <li style="display:none;"><a href="#" ><i class="fa fa-gear fa-fw"></i> Settings</a></li>
							<li><a href="/profile" ><i class="fa fa-user fa-fw"></i> Profile</a></li>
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
                            <li class="sidebar-search" style="display:none;">
                                <div class="input-group custom-search-form" >
                                    <input type="text" class="form-control searchText" placeholder="Search">
                                    <span class="input-group-btn">
                                        <button class="btn btn-primary searchBtn" type="button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                            </li>
                            <li>
                                <a href="{{ Config::get('custom.site_url') }}"><i class="fa fa-dashboard fa-fw"></i> Home</a>
                            </li>
							
							<li>
                                <a href="/my-documents"><i class="fa fa-file-text fa-fw"></i> My e-Documents</a>
                            </li>
							<li>
                                <a href="/create"><i class="fa fa-pencil fa-fw"></i> Create e-Document</a>
                            </li>						
                            
                            <li>
                                <a href="/reports"><i class="fa fa-clone"></i> Reports</a>
                            </li>							
							
							<li>
                                <a href="/help"><i class="fa fa-info-circle fa-fw"></i> Help</a>
                            </li>
							<li>
                                <a href="/contact"><i class="fa fa-envelope-o fa-fw"></i> Contact</a>
                            </li>
                           
                        </ul>
                    </div>
                    <!-- /.sidebar-collapse -->
                </div>
                <!-- /.navbar-static-side -->
            </nav>
			