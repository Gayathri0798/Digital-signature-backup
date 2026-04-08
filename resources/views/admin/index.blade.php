@extends('layouts.master')

@section('content')

                            <h1 class="page-header">Admin Dashboard</h1>
							@if(session()->get('error'))
							<div class="alert alert-danger">
							<i class="fa fa-exclamation-triangle"></i>
							  {{ session()->get('error') }}  
							</div>
							@endif
                        <h4></h4>
                        <!-- /.col-lg-12 -->
                   
                  <!-- /. row1 -->
                    <div class="row">

                        <!-- Supplier Start -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-users fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::where('id', '<>' ,1)->whereNull('deleted_at')->count() }}</div>
                                            <div>Total Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- Supplier End -->

                       <!-- Start Active Users -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user-plus fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::where('status', 1)->where('id', '<>' ,1)->whereNull('deleted_at')->count() }}</div>
                                            <div>Active Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/active-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- End Active Users -->                        
						
                        <!-- Start Deactive Users -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user-times fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::where('status', 0)->whereNull('deleted_at')->count() }}</div>
                                            <div>Inactive Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/inactive-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div> 
                        <!-- End Deactive Users -->
						
						<!-- Start Deleted Users -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-times fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::onlyTrashed()->count() }}</div>
                                            <div>Deleted Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/deleted-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                         <!-- End Deleted Users -->
						 
						

                    </div>
                    <!-- /.row -->

                    <!-- .row  Start -->
                    <div class="row" style="display:none;">
                            <!-- Start Online USers -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-wifi fa-5x"></i>
											
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::whereNull('deleted_at')->where('is_logged_in', 1)->where('id', '<>', 1)->count() }}</div>
                                            <div>Online Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/online-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>                      
                        <!-- End Online Users -->

                        
                       <!-- Start Total Offline Users -->
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-wifi fa-5x" style="opacity:0.5;"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::whereNull('deleted_at')->where('status', 1)->where('is_logged_in', 0)->where('id', '<>', 1)->count() }}</div>
                                            <div>Offline Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/offline-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>     
                       <!-- End Total Offline Users -->    

                        <!-- Start Admin -->
                      <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user-secret fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::where('user_type', 'admin')->where('id', '<>' ,1)->whereNull('deleted_at')->count() }}</div>
                                            <div> Admin Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/admin-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>  
                         <!-- End Admin --> 
						 
						 <!-- Start Locked Users -->   
						<div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-user-circle-o fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ App\User::whereNull('deleted_at')->where('status', 1)->where('id', '<>', 1)->where('is_locked', 1)->count() }}</div>
                                            <div>Locked Users</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="/admin/locked-users">
                                    <div class="panel-footer">
                                        <span class="pull-left">View Details</span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div> 
                        <!-- End Locked Users --> 


                        
                    </div>
                    <!-- /.row -->
                
                
			<!-- Morris Charts JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/raphael.min.js"></script>
        <script src="{{ Config::get('custom.site_url') }}/js/morris.min.js"></script>
        <script src="{{ Config::get('custom.site_url') }}/js/morris-data.js"></script>




@stop