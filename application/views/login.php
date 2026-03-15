<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<base href="<?php echo base_url();?>" />
	<title>hisabs | make Business Easier</title>
	<link rel="shortcut icon" type="image/x-icon" href="images/4.jpg">
	<link rel="stylesheet" type="text/css" href="<?php echo 'dist/bootswatch/' . (empty($this->config->item('theme')) ? 'flatly' : $this->config->item('theme')) . '/bootstrap.min.css' ?>"/>
	<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<!-- start css template tags -->
	<link rel="stylesheet" type="text/css" href="dist/login.css"/>
	<link rel="stylesheet" type="text/css" href="dist/custom.css"/>
	<!-- end css template tags -->
</head>

<style type="text/css">
	
	@media only screen 
										  and (min-device-width: 360px) 
										  and (max-device-width: 700px) 
										  and (-webkit-min-device-pixel-ratio: 3) 
										   and (orientation: portrait)

						 { 

                                #login

                                {

                                   width: 60%;
                                  

                                }


                                #login_form{

                                	height: 370px;



                                }

                                .form-control{

                                	height: 100px;
                                	
                                }



						 }

</style>

<body  id="login_body">

	

		<div id="login" >
			<div class="row" >
				<div class="col-lg-12">
					<div class="col-lg-6">
						<div id="logo" align="center">
							<img  class="basic-logo" src="<?php echo base_url();?>/images/1.jpg" height="80">
						</div>
						</br>
						<p style="text-align: justify; padding: 8px;">Hisabs is one of the best POS (point-of-sale)  & accounting system in Bangladesh. Reliable POS systems are vital if you’re a business retailer. A good POS system does much more than process customer purchases – it’ll help boost sales, save money and make you more efficient.  </p>
						<div class="font-ch">
							For more quarry. . .
						</br>
						<i class="fa fa-phone"></i> 01932-321881
						</br>
						<i class="fa fa-envelope"></i> info@hisabs.com
						</br>
						<i class="fa fa-globe"></i> <a class="a-sty2" href="http://hisabs.com/" target="_blank"> www.hisabs.com</a>
						</div>
						
					</div>
					<div class="col-lg-6 " id="login-left">
						<?php echo form_open('login') ?>
							<div align="center" style="color:red"><?php echo validation_errors(); ?></div>
							<div id="login_form">
								<h3 class="text-center">Login</h3>
								<div class="input-group">
									
									<input class="form-control" placeholder="<?php echo $this->lang->line('login_username')?>" name="username" type="username" size=40 autofocus></input>
								</div>
								<br>
								
								<div class="input-group">
									
									<input class="form-control" placeholder="<?php echo $this->lang->line('login_password')?>" name="password" type="password" size=40></input>
								</div>
								<br>

								<input type="checkbox" value="1" name="remember_me" checked="checked">

								<span>Remember Me</span>					
								
								<input class="btn center-block custom-btn-3" type="submit" name="loginButton" value="Log In"/>
								
							</div>
						<?php echo form_close(); ?>	
						</div>
					</div>
				</div>
			</div>
		</div>
	
	<!-- <div  id="footer"">
		 Powered By : <a class="a-sty" href="http://songsoptok.com/" target="_blank">Songsoptok</a>
	
	</div>	 -->
	
</body>
</html>
