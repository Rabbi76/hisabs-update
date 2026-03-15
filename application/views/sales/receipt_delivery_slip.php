<style media="print">
   @page {
      border:0px;
      margin:0px;
         }

  html{
         border:0px;
         margin: 0px;
       }
  body
    {
       
        border:0px;
        margin: 0px;
    }

    #main-header{

    	display: none;
    }
</style>
<?php $this->load->view("partial/header"); ?>



<?php
if (isset($error_message))
{
	echo "<div class='alert alert-dismissible alert-danger'>".$error_message."</div>";
	exit;
}
?>

<?php if(!empty($customer_email)): ?>
<script type="text/javascript">
$(document).ready(function()
{
	var send_email = function()
	{
		$.get('<?php echo site_url() . "/sales/send_receipt/" . $sale_id_num; ?>',
			function(response)
			{
				$.notify(response.message, { type: response.success ? 'success' : 'danger'} );
			}, 'json'
		);
	};

	$("#show_email_button").click(send_email);

	<?php if(!empty($email_receipt)): ?>
		send_email();
	<?php endif; ?>
});
</script>
<?php endif; ?>

<?php $this->load->view('partial/print_receipt', array('print_after_sale'=>$print_after_sale, 'selected_printer'=>'receipt_printer')); ?>




<div class="print_hide" id="control_buttons" style="text-align:right">
	<a href="javascript:printdoc();"><div class="btn btn-info btn-sm", id="show_print_button"><?php echo '<span class="glyphicon glyphicon-print">&nbsp</span>' . $this->lang->line('common_print'); ?></div></a>
	<?php /* this line will allow to print and go back to sales automatically.... echo anchor("sales", '<span class="glyphicon glyphicon-print">&nbsp</span>' . $this->lang->line('common_print'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_print_button', 'onclick'=>'window.print();')); */ ?>
	<!-- <?php if(isset($customer_email) && !empty($customer_email)): ?>
		<a href="javascript:void(0);"><div class="btn btn-info btn-sm", id="show_email_button"><?php echo '<span class="glyphicon glyphicon-envelope">&nbsp</span>' . $this->lang->line('sales_send_receipt'); ?></div></a>
	<?php endif; ?> -->
	<?php echo anchor("sales/receipt/".$sale_id_num, '<span class="glyphicon glyphicon-list-alt">&nbsp</span> View Recipt', array('class'=>'btn btn-info btn-sm', 'id'=>'show_takings_button')); ?>
	<?php echo anchor("sales", '<span class="glyphicon glyphicon-shopping-cart">&nbsp</span>' . $this->lang->line('sales_register'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_sales_button')); ?>
	<?php echo anchor("sales/manage", '<span class="glyphicon glyphicon-list-alt">&nbsp</span>' . $this->lang->line('sales_takings'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_takings_button')); ?>
</div>
<div id="receipt_wrapper">
<table id="receipt_items" class="recipt_header" >
		<tr>
			<?php
			if ($this->config->item('company_logo') != '') 
			{ 
			?>
				<th style="width: 20%;">
					<div id="company_name"><img id="image" class="recipt-image" src="<?php echo base_url('uploads/' . $this->config->item('company_logo')); ?>" alt="company_logo" /></div>		
				</th>	
			<?php
			}
			?>
			<th style="width: 70%; margin-left:20px;">
				<div id="company_name"><?php echo '<h2>'.$this->config->item('company').'</h2>'; ?></div>
				<div id="company_address"><?php echo nl2br($shop_address); ?></div>
				<div ><?php echo $this->config->item('phone'); ?></div>
				<div id="company_phone"><?php echo $this->config->item('email'); ?></div>
			</th>
			
			<th style="width: 10%;">
				<div id="sale_receipt" style='position: absolute; right: 20px; width: auto; padding: 3px; border:2px black solid; font-size:20px; font-weight:normal;'><?php echo  $this->lang->line('sales_delivery_slip'); ?></div>
			</th>
		</tr>
	</table>
	<table id="receipt_items" class="table table-bordered" style="font-size:13px; margin:0px;" >
		<tr>
			<th style="width: 40%; padding: 0px 8px; font-weight:normal;"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></th>
			<th style="width: 60%; padding: 0px 8px; font-weight:normal; text-align: right;" >
				<div id="sale_time"><?php echo $this->lang->line('sales_date').": ".$transaction_time ?></div>
			</th>
		</tr>
		<tr>
			<th colspan="2" style="padding: 0px 8px;">
				<?php
				if(!empty($customer))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('customers_customer').": ".$customer; ?></div>
				<?php
				}
				?>
			</th>
		</tr>
        <tr>
			<th colspan="2" style="padding: 0px 8px; font-weight:normal;">
				<?php
				if(!empty($phone_number))
				{
				?>
					<div ><?php echo $this->lang->line('common_phone_number').": ".$phone_number; ?></div>
				<?php
				}
				?>
			</th>
		</tr>
		<tr>
			<th  colspan="2" style="padding: 0px 8px; font-weight:normal;">
				<?php
				if(!empty($customer_address))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('common_address_1').": ".$customer_address; ?></div>
				<?php
				}
				?>
			</th>
		
		</tr>
        <tr>
			<th  colspan="2"  style="padding: 0px 8px; font-weight:normal;">
				<?php
				if(!empty($employee))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('sales_employee').": ".$employee; ?></div>
				<?php
				}
				?>
			</th>
		
		</tr>
		<table style="font-size: 12px; " id="receipt_items" class="table-bordered">
		
		<tr style="border-bottom: hidden; border-top: 2px solid; border-right: 2px solid; border-left: 2px solid;">
			<th  colspan="2" style=" padding: 5px">
				<u><b><?php echo $this->lang->line('sales_comment'); ?></b></u>
			</th>
		</tr>
		<tr  style="border-top: hidden; border-bottom: 2px solid; border-right: 2px solid; border-left: 2px solid;">
			<th  colspan="2" height="400" style=" padding: 0px !important">
			</th>
		</tr>
	</table>
</div>

<?php $this->load->view("partial/footer"); ?>