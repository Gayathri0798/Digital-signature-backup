@extends('layouts.master')

@section('content')

				
                            <h1 class="page-header">Dashboard</h1>
							
							@if(session()->get('error'))
							<div class="alert alert-danger">
							<i class="fa fa-exclamation-triangle"></i>
							  {{ session()->get('error') }}  
							</div>
							@endif
                             @if(Session::has('success'))
                                <div class="alert alert-success">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    {{ Session::get('success') }}
                                    <?php Session::forget('success');?>
                                </div>
                             @endif
							
							@if(Auth::user()->user_type == "agent")
							  <script>window.location = "/agent";</script>													  
							@endif
							
							@php
							
							$total = 0;
							$wip = 0;
							$approval = 0;
							$closed = 0;
							
							/*
							print_r($tickets);
							echo '<br><br>';
							*/
							
							foreach($tickets as $ticket)
							{
								if($ticket->status == "New" || $ticket->status == "Assigned")
								{
									$total = $total + $ticket->countX;
								}								
								else if($ticket->status == "In Progress" || $ticket->status == "Reopened" || $ticket->status == "Awaiting User Input")
								{
									$total = $total + $ticket->countX;
									$wip = $wip + $ticket->countX;
								}
								else if($ticket->status == "Awaiting Approval")
								{
									$total = $total + $ticket->countX;
									$approval = $approval + $ticket->countX;
								}
								else if($ticket->status == "Resolved" || $ticket->status == "Closed")
								{
									$total = $total + $ticket->countX;
									$closed = $closed + $ticket->countX;
								}
								else
								{
									//echo $ticket->status;
								}
								
								/*
								echo $ticket->status;
								echo ' = ';
								echo $ticket->countX;
								echo '<br><br>';
								*/
							}
							
							@endphp
                        
                        <!-- /.col-lg-12 -->
                   
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-comments fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ $total }} </div>
                                            <div>Total Tickets</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="#">
                                    <div class="panel-footer">
                                        <span class="pull-left"><a href="tickets">View Details</a></span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-tasks fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ $wip }}</div>
                                            <div>In Progress</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="#">
                                    <div class="panel-footer">
                                        <span class="pull-left"><a href="tickets/open">View Details</a></span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-shopping-cart fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ $approval }}</div>
                                            <div>Awaiting Approval</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="#">
                                    <div class="panel-footer">
                                        <span class="pull-left"><a href="tickets/open">View Details</a></span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-xs-3">
                                            <i class="fa fa-support fa-5x"></i>
                                        </div>
                                        <div class="col-xs-9 text-right">
                                            <div class="huge">{{ $closed }}</div>
                                            <div>Closed Tickets</div>
                                        </div>
                                    </div>
                                </div>
                                <a href="#">
                                    <div class="panel-footer">
                                        <span class="pull-left"><a href="tickets/closed">View Details</a></span>
                                        <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>

                                        <div class="clearfix"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <div class="col-lg-8">
						
						
 <div class="panel panel-default">
                                <div class="panel-heading">
                                    Latest Tickets
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>											
                                                <tr>
                                                    <th>#</th>
                                                    <th>Title</th>
                                                    <th>Category</th>
                                                    <th>Status</th>
													<th>Date Added</th>
                                                </tr>
                                            </thead>
                                            <tbody>
											@php
											$count = 0;
											foreach($latestTickets as $ticket)
											{
												$count++;												
												echo '<tr>';
												echo '<td>'.$count.'</td>'; 
												echo '<td>'.$ticket->title.'</td>'; 
												echo '<td>'.$ticket->cat1.'</td>'; 
												echo '<td>'.$ticket->status.'</td>'; 
												echo '<td>'.date_format(date_create($ticket->created_at),"d M Y h:i A").'</td>'; 
												echo '</tr>';
											}
											
											@endphp
											
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- /.table-responsive -->
									<center>
									<a href="tickets" class="btn btn-default btn-block" style="width:370px;" >View All Tickets</a>
									</center>
									
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
							
							
                        </div>
                        <!-- /.col-lg-8 -->
                        <div class="col-lg-4">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <i class="fa fa-bell fa-fw"></i> Notifications Panel
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="list-group">
                                        
                                        <marquee behavior="scroll" direction="up" scrollamount="2" onmouseover="this.stop();" onmouseout="this.start();">
										
										<table border="0" id="tblNews">
										<tr>
										<td width="30" valign="top"><i class="fa fa-bullhorn" aria-hidden="true"></i></td>
										<td>
										Welcome to new Ticketing Tool for SAP Support
										</td>
										</tr>
										<tr>
										<td valign="top"><i class="fa fa-bullhorn" aria-hidden="true"></i></td>
										<td>
										More functionalities will be rolled out soon 
										</td>
										</tr>
										<tr>
										<td valign="top"><i class="fa fa-bullhorn" aria-hidden="true"></i></td>
										<td>
										Watch this space for new updates
										</td>
										</tr>
										<table>
										
										</marquee>
                                        
                                    </div>
                                    <!-- /.list-group -->
                                    
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->

                        </div>
                        <!-- /.col-lg-4 -->
                    </div>
                    <!-- /.row -->
                
			<!-- Morris Charts JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/raphael.min.js"></script>
        <script src="{{ Config::get('custom.site_url') }}/js/morris.min.js"></script>
        <script src="{{ Config::get('custom.site_url') }}/js/morris-data.js"></script>




@stop