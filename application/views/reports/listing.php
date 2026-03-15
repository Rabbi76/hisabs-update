<?php $this->load->view("partial/header"); ?>

<?php
if(isset($error))
{
	echo "<div class='alert alert-dismissible alert-danger'>".$error."</div>";
}
?>

<div class="row" style="padding: 0px 20px">

	    <div class="col-md-3" >	   
		<div class="text-center" style=" margin-top: 15px;">
		  	
		  		<h2 style="color:#444444; ">
		  			 <?php echo $this->lang->line('reports_detailed_reports'); ?>
		  		</h2>
		  				  		
				<?php 			
				$person_id = $this->session->userdata('person_id');

				show_report_if_allowed('detailed', 'sales', $person_id);?>
									
					<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('detailed', 'receivings', $person_id);?>
					
				
				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('specific', 'customer', $person_id, 'reports_customers');
				?>
					
				
				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('specific', 'discount', $person_id, 'reports_discounts');?>
					
				
				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('specific', 'employee', $person_id, 'reports_employees');
				?>

				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('specific', 'expenses', $person_id, 'reports_expenses');
				?>

				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('', 'cashFlows', $person_id, 'reports_cashFlows');
				?>

				<?php 			
				$person_id = $this->session->userdata('person_id');
				show_report_if_allowed('', 'dues', $person_id, 'reports_dues');
				?>
				
	
       </div>
	   </div>

		  
    <div class="col-md-3" >

		<div class="text-center" style="margin-top: 15px;">
		  	
		  		<h2 style="color: #444444;"> 
		  			<?php echo $this->lang->line('reports_summary_reports'); ?>		        
		  		</h2>
		  		
				<?php 
				
				foreach($grants as $grant) 
				{
					// echo '<pre>';
					// var_dump($grant) ;
					// echo '</pre>';

					if($grant['permission_id']=="reports_expenses"||$grant['permission_id']=="reports_cashFlows"||$grant['permission_id']=="reports_dues"||$grant['permission_id']=="sales_due")
					{
						
					}
					else
					{
						if (!preg_match('/reports_(inventory|receivings)/', $grant['permission_id']))
						{

	              	 		show_report3('summary', $grant['permission_id']);
						 
						}
                     }
				
				}
				?>
					
	</div>   	
    </div> 
 
    <div class="col-md-3" >

		<div class="text-center" style="margin-top: 15px;">
		  	<div class="text-center">
				<h2 style="color: #444444;">
					<?php echo $this->lang->line('reports_graphical_reports'); ?>
				</h2>
		
				<?php
				foreach($grants as $grant) 
				{
					if($grant['permission_id']=="reports_expenses"||$grant['permission_id']=="reports_cashFlows"||$grant['permission_id']=="reports_dues"||$grant['permission_id']=="sales_due")
					{
						
					}
					else
					{
						if (!preg_match('/reports_(inventory|receivings)/', $grant['permission_id']))
						{
							
							show_report4('graphical_summary', $grant['permission_id']);

						}
					}

				}
				?>
			</div>
		</div>
    </div>

		 <div class="col-md-3">
        

		<?php
		if ($this->Employee->has_grant('reports_inventory', $this->session->userdata('person_id')))
		{
		?>
			<div class="text-center" style=" margin-top: 15px;">
				
                  <h2 style="color: #444444;">
				  <?php echo $this->lang->line('reports_inventory_reports'); ?>
                 	
                  </h2>
				
						<?php 
					    show_report2('', 'reports_inventory_low');?>
						
					
						<?php

						show_report2('', 'reports_inventory_summary');

						?>
										
						<?php
						
						show_report2('', 'reports_inventory_totalInOut');
					
				        ?>																					
			</div>
		<?php 
		}
		?>
	</div>
</div>

<?php $this->load->view("partial/footer"); ?>