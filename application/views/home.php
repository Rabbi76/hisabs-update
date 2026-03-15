<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<base href="<?php echo base_url();?>" />
	<title>hisabs | make Business Easier</title>
	<link rel="shortcut icon" type="image/x-icon" href="images/4.jpg">
	<link rel="stylesheet" type="text/css" href="<?php echo 'dist/bootswatch/' . (empty($this->config->item('theme')) ? 'flatly' : $this->config->item('theme')) . '/bootstrap.min.css' ?>"/>

	<?php if ($this->input->cookie('debug') == "true" || $this->input->get("debug") == "true") : ?>


		<!-- bower:css -->
		<link rel="stylesheet" href="bower_components/jquery-ui/themes/base/jquery-ui.css" />
		<link rel="stylesheet" href="bower_components/bootstrap3-dialog/dist/css/bootstrap-dialog.min.css" />
		<link rel="stylesheet" href="bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.css" />
		<link rel="stylesheet" href="bower_components/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-select/dist/css/bootstrap-select.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-table/src/bootstrap-table.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css" />
		<link rel="stylesheet" href="bower_components/chartist/dist/chartist.min.css" />
		<link rel="stylesheet" href="bower_components/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.css" />
		<!-- endbower -->
		<!-- start css template tags -->
		<link rel="stylesheet" type="text/css" href="css/bootstrap.autocomplete.css"/>
		<link rel="stylesheet" type="text/css" href="css/invoice.css"/>
		<link rel="stylesheet" type="text/css" href="css/ospos.css"/>
		<link rel="stylesheet" type="text/css" href="css/ospos_print.css"/>
		<link rel="stylesheet" type="text/css" href="css/popupbox.css"/>
		<link rel="stylesheet" type="text/css" href="css/receipt.css"/>
		<link rel="stylesheet" type="text/css" href="css/register.css"/>
		<link rel="stylesheet" type="text/css" href="css/reports.css"/>
		<link rel="stylesheet" type="text/css" href="css/style.css"/>
		<!-- end css template tags -->
		<!-- bower:js -->
		<script src="bower_components/jquery/dist/jquery.js"></script>
		<script src="bower_components/jquery-form/jquery.form.js"></script>
		<script src="bower_components/jquery-validate/dist/jquery.validate.js"></script>
		<script src="bower_components/jquery-ui/jquery-ui.js"></script>
		<script src="bower_components/bootstrap/dist/js/bootstrap.js"></script>
		<script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
		<script src="bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.js"></script>
		<script src="bower_components/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
		<script src="bower_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
		<script src="bower_components/bootstrap-table/src/bootstrap-table.js"></script>
		<script src="bower_components/bootstrap-table/dist/extensions/export/bootstrap-table-export.js"></script>
		<script src="bower_components/bootstrap-table/dist/extensions/mobile/bootstrap-table-mobile.js"></script>
		<script src="bower_components/moment/moment.js"></script>
		<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
		<script src="bower_components/file-saver.js/FileSaver.js"></script>
		<script src="bower_components/html2canvas/build/html2canvas.js"></script>
		<script src="bower_components/jspdf/dist/jspdf.min.js"></script>
		<script src="bower_components/jspdf-autotable/dist/jspdf.plugin.autotable.js"></script>
		<script src="bower_components/tableExport.jquery.plugin/tableExport.min.js"></script>
		<script src="bower_components/chartist/dist/chartist.min.js"></script>
		<script src="bower_components/chartist-plugin-axistitle/dist/chartist-plugin-axistitle.min.js"></script>
		<script src="bower_components/chartist-plugin-pointlabels/dist/chartist-plugin-pointlabels.min.js"></script>
		<script src="bower_components/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.min.js"></script>
		<script src="bower_components/chartist-plugin-barlabels/dist/chartist-plugin-barlabels.min.js"></script>
		<script src="bower_components/remarkable-bootstrap-notify/bootstrap-notify.js"></script>
		<script src="bower_components/js-cookie/src/js.cookie.js"></script>
		<script src="bower_components/blockUI/jquery.blockUI.js"></script>
		<!-- endbower -->
		<!-- start js template tags -->
		<script type="text/javascript" src="js/imgpreview.full.jquery.js"></script>
		<script type="text/javascript" src="js/manage_tables.js"></script>
		<script type="text/javascript" src="js/nominatim.autocomplete.js"></script>
		<!-- end js template tags -->
	<?php else : ?>
		<!--[if lte IE 8]>
		<link rel="stylesheet" media="print" href="dist/print.css" type="text/css" />
		<![endif]-->
		<!-- start mincss template tags -->
		<link rel="stylesheet" type="text/css" href="dist/jquery-ui.css"/>
		<link rel="stylesheet" type="text/css" href="dist/opensourcepos.min.css?rel=d5b9522f2f"/>
		<link rel="stylesheet" type="text/css" href="dist/style.css"/>


		<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<!-- end mincss template tags -->
		<!-- start minjs template tags -->
		<script type="text/javascript" src="dist/opensourcepos.min.js?rel=bc5842b19a"></script>


        <script type="text/javascript">
        $(document).ready(function() {
        $('.blockUI').remove();
        });
         </script>
		<!-- end minjs template tags -->
	<?php endif; ?>

	<?php $this->load->view('partial/header_js'); ?>
	<?php $this->load->view('partial/lang_lines'); ?>

	<style type="text/css">
		html {
			overflow: auto;
		}

	</style>
</head>

<body class="main-bg">            

	    <div class="wrapper"  >
		<div class="container-fluid" style=" padding: 0px; margin: 0px; width: 100%;" >
		<div class="row" style=" padding: 0px; margin: 0px; width: 100%;" >

			<style type="text/css">
               		@media only screen 
										  and (min-device-width: 360px) 
										  and (max-device-width: 700px) 
										  and (-webkit-min-device-pixel-ratio: 3) 
										   and (orientation: portrait)
						 { 						 						
           
                           [class*="col-"]

                            {
							    width: 100%;
							}
						  
						    #main-navbar {
						        display: block;
						        text-align: left;						        						        
						    }

						    .toggle-menu{

						    	font-size: 15px;
						    	padding: 0px;
						    	height: 300px;
						    }
						    #main-navbar {
						    	position: relative;
						    	z-index: 100;
						    	padding: 15px;
						    }
						    #menu-list{
						    	display: none;
						    	font-size: 40px;
						    	background-color: #f5f5f5;						    	
						    }
						    #menu-list >li {
						    	display: inline;
						    	font-size: 10px;
						    }
						    #main-header{
						    	display: block;
						    }
						    #hide{
						    	display: none;
						    }

						    .list-item{
						    	padding: 15px;
						    	display: inline;
						    	font-size: 20px;
						    }
						 	}
						@media only screen 
  and (min-device-width: 375px) 
  and (max-device-width: 667px) 
  and (-webkit-min-device-pixel-ratio: 2) 
  { 
  	[class*="col-"]
                            {
							    width: 100%;
							}
						  
						    #main-navbar {
						        display: block;
						        text-align: left;

						      						        
						    }

						    .toggle-menu{

						    	font-size: 15px;
						    	padding: 0px;
						    	height: 300px;


						    }

						    #main-navbar {

						    	

						    	position: relative;
						    	z-index: 100;
						    	padding: 15px;
						    }


						    #menu-list{

						    	display: none;

						    	font-size: 40px;

						    	background-color: #f5f5f5;
						    	
						    }

						    #menu-list >li {

						    	display: inline;
						    	font-size: 10px;
						    }

						    #main-header{

						    	display: block;


						    }

						    #hide{

						    	display: none;
						    }

						    .list-item{

						    	padding: 15px;
						    	display: inline;
						    	font-size: 20px;
						    }





}


                    @media only screen 
  and (min-device-width: 320px) 
  and (max-device-width: 568px)
  and (-webkit-min-device-pixel-ratio: 2) {

  	[class*="col-"]

                            {
							    width: 100%;
							}
						  
						    #main-navbar {
						        display: block;
						        text-align: left;

						        
						        
						    }

						    .toggle-menu{

						    	font-size: 15px;
						    	padding: 0px;
						    	height: 300px;


						    }

						    #main-navbar {

						    	

						    	position: relative;
						    	z-index: 100;
						    	padding: 15px;
						    }


						    #menu-list{

						    	display: none;

						    	font-size: 40px;

						    	background-color: #f5f5f5;
						    	
						    }

						    #menu-list >li {

						    	display: inline;
						    	font-size: 10px;
						    }

						    #main-header{

						    	display: block;


						    }

						    #hide{

						    	display: none;
						    }

						    .list-item{

						    	padding: 15px;
						    	display: inline;
						    	font-size: 20px;
						    }


}


						@media (min-width: 768px) {

							#menu-btn{

						    	display: inline;
						    	font-size: 2px;
						    }

							  .navbar-nav {
							    width: 100%;
							    text-align: center;
							  }
							  .navbar-nav > li {
							    float: none;
							    display: inline-block;
							  }
							  .navbar-nav > li.navbar-right {
							    float: right !important;
							  }
							}
							.dropbtn {
							    background-color: #0dba66;
							    color: white;
							    padding: 16px;
							    font-size: 16px;
							    border: none;
							    cursor: pointer;
							}

							.dropdown {
							    position: relative;
							    display: inline-block;
							}

							.dropdown-content {
							    display: none;
							    position: absolute;
							    right: 0;
							    background-color: #f9f9f9;
							    min-width: 160px;
							    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
							    z-index: 1;
							}

							.dropdown-content a {
							    color: black;
							    padding: 12px 16px;
							    text-decoration: none;
							    display: block;
							}

							.dropdown-content a:hover {background-color: #f1f1f1}

							.dropdown:hover .dropdown-content {
							    display: block;
							}

							.dropdown:hover .dropbtn {
							    background-color: #3e8e41;
							}
							.nohover li:hover {
								background-color: transparent;
								
							}



                </style>
               

                <script>
                	$(document).ready(function(){

                		$( "#menu-btn" ).click(function() {

							
						  $( "#menu-list" ).toggle("slow");
						 });

                  });
				
				</script>

       <style type="text/css">
       	input {
              vertical-align: middle;
              }
       </style>
       <span></span>

       

      	<span style="padding-right: 10px; padding-left: 15px;">

      		<style type="text/css">

				@media print
						{    
						    #hide,#show, #message ,#settings
						    {
						        display: none !important;
						    }

						    .search

						    {
                                 display: none !important;

						    }
						}
      			
      		</style>
      		
      		
			      	<script type="text/javascript">
			      		$(document).ready(function(){
							    $("#hide").click(function(){
							        $("#main-navbar").hide(100);
							        $("#t1").hide(100);
							        $("#t2").show(100);
							        $("#main-content").removeClass("col-lg-10");
							        $("#main-content").addClass("col-lg-12");
							        $("#main-content").removeClass("col-xs-10");
							        $("#main-content").addClass("col-xs-12");
							        $("#chart_div").css("margin-left","+=150");

							        
							        // $("#main-content").addClass("fade");
							        
							    });
							    $("#show").click(function(){
							         $("#main-navbar").show(100);
							         $("#t1").show(100);
							         $("#t2").hide(100);
							         $("#main-content").removeClass("col-lg-12");
							        $("#main-content").addClass("col-lg-10");
							         $("#main-content").removeClass("col-xs-12");
							        $("#main-content").addClass("col-xs-10");
							         $("#chart_div").css("margin-left","0");
							       
							    });
							});

			      	</script>
      	</span>

<!-- 		<input type="text" name="search" class="search" placeholder="Search..." style="background: rgba(255,255,255,.9); border:none; vertical-align: top; height: 30px;"> -->
          
	    <style type="text/css">
			 	.search{
                       width: 250px; 
                       border-radius: 10px;
                       vertical-align: middle;
                      }

                      .search:focus{

                            width: 350px;
                            -webkit-transition: width 1s ease-in-out;
						    -moz-transition:width 1s ease-in-out;
						    -o-transition: width 1s ease-in-out;
						    transition: width 1s ease-in-out;

                  }
                  .displayed {
    display: block;
    margin-left: auto;
    margin-right: auto }
    .header-e1 {float: left;}
.header-e2 {overflow: hidden;}
.header-e3 {float: right;}
		</style>
					<div class="header-e1" >
				       
			
					</div>
					<div class="text-center">
					
  				</div>


		
<!-- 

		<i id="message" class="fa fa-envelope-o fa-2x" aria-hidden="true" style="float: right; color: white; padding-right:20px; ""><span class="badge badge-pill badge-success" style="margin-left: 10px;">Notification</span></i>
 -->


		<!-- <i id="settings" class="fa fa-cog fa-2x" aria-hidden="true" style=" float: right; padding-right:20px; color: white; padding-left: 10px; " ></i> -->


		

			<script>
			/* When the user clicks on the button, 
			toggle between hiding and showing the dropdown content */
			function myFunction() {
			    document.getElementById("myDropdown").classList.toggle("show");
			}

			// Close the dropdown if the user clicks outside of it
			window.onclick = function(event) {
			  if (!event.target.matches('.dropbtn')) {

			    var dropdowns = document.getElementsByClassName("dropdown-content");
			    var i;
			    for (i = 0; i < dropdowns.length; i++) {
			      var openDropdown = dropdowns[i];
			      if (openDropdown.classList.contains('show')) {
			        openDropdown.classList.remove('show');
			      }
			    }
			  }
			}
			</script>



        
        <script type="text/javascript">

        	$(document).ready(function(){
							    

							    $("#message").click(function(){

							    	alert("you have 3 notification");
							    });


							});
        	
        </script>

	  </div>


    
      <div class="col-xs-12 col-md-10 col-lg-12" id="main-content" style="padding: 0px;">

    
      
      

	  <div style="padding-left: 20px; padding-right: 20px;  margin-top: 10px">



<a  class="btn center-block" style="padding-top:0px" href="<?php echo site_url(); ?>"><img  src="<?php echo base_url();?>/images/1.jpg" height="80" ></a>
<!-- <h3 class="text-center font-ch">Welcome to baanik. A product of <a class="a-sty2" href="http://songsoptok.com/" target="_blank">Songsoptok.</a></h3>
<h4 class="text-center ">Easy and Smart || Log in as <?php echo "    $user_info->first_name $user_info->last_name    " . ($this->input->get("debug") == "true" ? $this->session->userdata('session_sha1') : ""); ?></h4> -->

<div id="home_module_list" style="padding:0px 30px">
	<div style="padding: 20px " class="module_item" title="<?php echo $this->lang->line('module_dashboard_desc');?>">
			<a href="<?php echo site_url("home/dashboard"); ?>" id="box1" class="a-sty" ><img style="padding: 5px; font-size: 20px;font-family: Poppins,sans-serif; list-style-type: none; height: 80px;" src="<?php echo base_url().'images/menubar/dashboard.png';?>" border="0" alt="Menubar Image" /><h4 class="margin-top-10"><?php echo $this->lang->line("module_dashboard") ?></h4></a>
		</div>

	<?php
	foreach($allowed_modules->result() as $module)
	{
	?>
		<div style="padding: 20px" class="module_item" title="<?php echo $this->lang->line('module_'.$module->module_id.'_desc');?>">
			<a href="<?php echo site_url("$module->module_id");?>" id="box1"class="a-sty" ><img style="padding: 5px; font-size: 20px;font-family: Poppins,sans-serif; list-style-type: none; height: 80px;" src="<?php echo base_url().'images/menubar/'.$module->module_id.'.png';?>" border="0" alt="Menubar Image" /><h4 class="margin-top-10"><?php echo $this->lang->line("module_".$module->module_id) ?></h4></a>
		</div>
	<?php
	}
	?>
</div>


<?php $this->load->view("partial/footer"); ?>

