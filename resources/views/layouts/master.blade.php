<!DOCTYPE html>
<html lang="en">

<head>
   @include('includes.head')   
</head>
<body>

	 <div id="{{ Config::get('custom.site_version') }}"></div>
	 <div id="wrapper">
	  
	 @php
	 
	 $activity_owner = auth()->user();
			
	 if($activity_owner->user_type == "front")
	 {
		 @endphp
			@include('includes.navbar')
		 @php		 
	 }	
	 else if($activity_owner->user_type == "admin")
	 {
		 @endphp
			@include('includes.admin-navbar')
		@php
	 }
	 else if($activity_owner->user_type == "superuser")
	 {
		 @endphp
			@include('includes.superuser-navbar')
		@php
	 }
	 		
	 @endphp
	  
	 
	 <!-- Navigation -->
	 
	 
			<!-- Page Content -->
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            						
							@yield('content')
														
                        </div>							
                        <!-- /.col-lg-12 -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- /#page-wrapper -->
			
	 	 
	 </div>
	 <!-- /#wrapper -->

		 <!-- javascript libraries -->
	    <script src="{{ asset('js/bsMultiSelect/jquery-3.3.1.slim.min.js') }}"></script>
	    <script src="{{ asset('js/bsMultiSelect/popper.min.js') }}"></script>
	    <script src="{{ asset('js/bsMultiSelect/BsMultiSelect.js') }}"></script>
	    <script>$("select#category").bsMultiSelect();</script>
	    <script>$("select#role").bsMultiSelect();</script>
	 
		<!-- jQuery -->
        <script src="{{ Config::get('custom.site_url') }}/js/jquery.min.js"></script>
		<script src="{{ Config::get('custom.site_url') }}/js/jquery-ui.js"></script>
		<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


        <!-- Bootstrap Core JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/metisMenu.min.js"></script>

         <!-- DELETE popup Sweet alert --> 
  		  <script src="{{ Config::get('custom.site_url') }}/js/sweetalert.min.js"></script>
          
        <!-- Custom Theme JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/template.js"></script>
		
		<!-- Back To Top JavaScript -->
		<script src="{{ Config::get('custom.site_url') }}/js/totop.js"></script>

		
		<!-- DataTables JavaScript -->
        <script src="{{ Config::get('custom.site_url') }}/js/dataTables/jquery.dataTables.min.js"></script>
        <script src="{{ Config::get('custom.site_url') }}/js/dataTables/dataTables.bootstrap.min.js"></script>
		
		
		
		<script src="https://cdn.jsdelivr.net/g/mark.js(jquery.mark.min.js"></script>
		<script src="https://cdn.datatables.net/plug-ins/1.10.13/features/mark.js/datatables.mark.js"></script>
		
		  <!-- to Change Status popup -->
   		 <script type="text/javascript" src="{{ Config::get('custom.site_url') }}/js/custom/status.js"></script>
				
		<!-- Page-Level Demo Scripts - Tables - Use for reference -->
        <script>
		
		
            $(document).ready(function() {
				
				$('.searchBtn').click(function(){
				var searchText = $('.searchText').val();
				
				//alert(searchText);
				
				if(searchText == "")
				{
					alert("Please enter search text");
				    return false;
				}
				else
				{					
					window.open("/invoices/all#search="+searchText); 
					//window.location.href = "/invoices/all#search="+searchText;
					//location.reload();
					//$(location).attr("/invoices/all#search="+searchText)
				}
				});
								
				var searchHash = location.hash.substr(1);
				//alert(searchHash);
				searchString = "";
				if(searchHash != "")
				{
					searchString = searchHash.substr(searchHash.indexOf('search='))
		                  .split('&')[0]
		                  .split('=')[1];
					searchString = searchString.replace(/%20/g, " ");
				}				
				
                $('#dataTables-example').DataTable({
                        responsive: true,	
						mark: true,
						"oSearch": { "sSearch": searchString },
						stateSave: false,
						'columnDefs': [ {
									'targets': [5,6], /* column index */
									'orderable': false, /* true or false */
								 }],
						"dom": '<"pull-left"f><"pull-right"l>tip'
						

                });
				
				$.extend(true, $.fn.dataTable.defaults, {
					mark: true
				});
				
				$(".table_link").on("click", function(){
				  
				});
				
				$('#dataTables-example').DataTable().state.clear();


            });
        </script>
		
		
		
		@yield('scripts')
	
		<style>
		.dataTables_info
		{
			width:300px;
			float:left!important;
		}
		#dataTables-example_paginate
		{
			width:600px;
			float:right!important;			
		}
		
		.pull-left{}
		.pull-right{margin-bottom:10px;}
		
		mark{background:#00ffff;color:black;}
		
		</style>
		
  
</body>

</html>