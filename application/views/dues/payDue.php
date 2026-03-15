<?php

// echo '<pre>';
// var_dump($sale_info);
// echo '</pre>';
?>

<!-- <div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>
 -->


<?php
$i = 0;
echo form_open("dues/closeDue/".$sale_info['sale_id'], array('id'=>'sales_edit_form', 'class'=>'form-horizontal')); ?>
	<fieldset id="sale_basic_info">
		<div class="form-group form-group-sm text-center">
			<?php echo form_label($this->lang->line('sales_receipt_number'), 'receipt_number', array('class'=>'control-label col-xs-3')); ?>
			<?php echo anchor('sales/receipt/'.$sale_info['sale_id'], 'POS ' . $sale_info['sale_id'], array('target'=>'_blank', 'class'=>'control-label col-xs-8', "style"=>"text-align:left"));?>
		</div>
		
		<!-- <div class="form-group form-group-sm">
			<?php echo form_label($this->lang->line('sales_date'), 'date', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-4'>
				<?php echo form_input(array('name'=>'date','value'=>date($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'), strtotime($sale_info['sale_time'])), 'id'=>'datetime', 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
			</div>
		</div> -->
		
<!-- 		<?php
		if($this->config->item('invoice_enable') == TRUE)
		{
		?>
			<div class="form-group form-group-sm">
				<?php echo form_label($this->lang->line('sales_invoice_number'), 'invoice_number', array('class'=>'control-label col-xs-3')); ?>
				<div class='col-xs-8'>
					<?php if(!empty($sale_info["invoice_number"]) && isset($sale_info['customer_id']) && !empty($sale_info['email'])): ?>
						<?php echo form_input(array('name'=>'invoice_number', 'size'=>10, 'value'=>$sale_info['invoice_number'], 'id'=>'invoice_number', 'class'=>'form-control input-sm'));?>
						<a id="send_invoice" href="javascript:void(0);"><?php echo $this->lang->line('sales_send_invoice');?></a>
					<?php else: ?>
						<?php echo form_input(array('name'=>'invoice_number', 'value'=>$sale_info['invoice_number'], 'id'=>'invoice_number', 'class'=>'form-control input-sm'));?>
					<?php endif; ?>
				</div>
			</div>
		<?php
		}
		?> -->
			<div class="form-group form-group-sm">
				<?php echo form_label('Total Bill', 'payment_'.$i, array('class'=>'control-label col-xs-3')); ?>
				
				<div class='col-xs-3'>
					<div class="input-group input-group-sm">
						<?php if(!currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
						<?php echo form_input(array('name'=>'total_pay', 'value'=>$sale_info['amount_due']+$sale_info['transport_cost'], 'id'=>'amount_due', 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
						<?php if (currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
					</div>
				</div>
				<div class='col-xs-2'>
					
						<?php echo form_label($this->lang->line('sales_date'), 'datetime', array('class'=>'control-label col-xs-3')); ?>
				</div>
				<div class='col-xs-4'>
				<?php echo form_input(array('name'=>'date','value'=>date($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'), strtotime($sale_info['sale_time'])), 'id'=>'datetime', 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
			</div>
			</div>
		<?php 
		$i = 0;
		$count =0;
		$total_recive=0;

		foreach($payments as $row)
		{
			$count ++;
			$total_recive +=$row->payment_amount;
		?>
			<div class="form-group form-group-sm">
				<?php echo form_label('Payment '.$count, 'payment_'.$i, array('class'=>'control-label col-xs-3')); ?>
				
				<div class='col-xs-3'>
					<div class="input-group input-group-sm">
						<?php if(!currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
						<?php echo form_input(array('name'=>'payment_amount_'.$i, 'value'=>$row->payment_amount, 'id'=>'payment_amount_'.$i, 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
						<?php if (currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
					</div>
				</div>
				<div class='col-xs-2'>
						<?php // no editing of Gift Card payments as it's a complex change ?>
						<?php if( !empty(strstr($row->payment_type, $this->lang->line('sales_giftcard'))) ): ?>
							<?php echo form_input(array('name'=>'payment_type_'.$i, 'value'=>$row->payment_type, 'id'=>'payment_type_'.$i, 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
						<?php else: ?>
							<?php echo form_input(array('name'=>'payment_type_'.$i, 'value'=>$row->payment_type, 'id'=>'payment_type_'.$i, 'class'=>'form-control input-sm', 'readonly'=>'true'));?>
							<!-- <?php echo form_dropdown('payment_type_'.$i, $payment_options, $row->payment_type, array('id'=>'payment_types_'.$i, 'class'=>'form-control')); ?> -->
						<?php endif; ?>
				</div>
				<div class='col-xs-4'>
					<?php echo form_input(array('name'=>'date','value'=>date($this->config->item('dateformat') . ' ' . $this->config->item('timeformat'), strtotime($row->pay_date)), 'id'=>'datetime', 'class'=>'form-control input-sm', 'readonly'=>'true'));?>

							
						
				</div>
			</div>
		<?php 
			++$i;
		}
		echo form_hidden('number_of_payments', $i);	
		$due=$sale_info['amount_due']+$sale_info['transport_cost']-$total_recive;		
		?>
		<input class="form-control" name="sale_id" type="hidden" value="<?php echo $sale_info['sale_id']; ?>">
		<input class="form-control" name="customer_id" type="hidden" value="<?php echo $sale_info['customer_id']; ?>">
		<input class="form-control" name="due" type="hidden" value="<?php echo $due; ?>">

		<div class="form-group form-group-sm">
			<?php echo form_label(' Due ', 'customer', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-4'>
				<div class="input-group input-group-sm">
						<?php if(!currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
						<?php echo form_input(array('name'=>'due', 'value'=>$due, 'id'=>'payment_amount_'.$i, 'class'=>'form-control input-sm', 'readonly'=>'true' ));?>
						<?php if (currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
					</div>
			</div>

		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label(' Add New Payment ', 'customer', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-4'>
				<div class="input-group input-group-sm">
						<?php if(!currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
						<?php echo form_input(array('name'=>'payment_amount', 'value'=>$due, 'id'=>'payment_amount_'.$i, 'class'=>'form-control input-sm'));?>
						<?php if (currency_side()): ?>
							<span class="input-group-addon input-sm"><b><?php echo $this->config->item('currency_symbol'); ?></b></span>
						<?php endif; ?>
					</div>
			</div>
			<div class='col-xs-4'>
				<?php 
				$default_payment_type = '';
				if (isset($row) && !empty($row->payment_type)) {
					$default_payment_type = $row->payment_type;
				} elseif (!empty($payment_options)) {
					$keys = array_keys($payment_options);
					$default_payment_type = $keys[0];
				}
				echo form_dropdown('payment_type', $payment_options, $default_payment_type, array('name'=>'payment_type', 'class'=>'form-control')); 
				?>
				</div>
		</div>
		
		<!-- <div class='btn btn-sm btn-success pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span><?php echo $this->lang->line('sales_complete_sale'); ?></div> -->
	</fieldset>
<?php echo form_close(); ?>
		
<!-- 
<script type="text/javascript">
	$("#finish_sale_button").click(function()
    {
    	if (confirm('<?php echo $this->lang->line("sales_complete_sale_conformation"); ?>'))
	    {
	    	
			window.location.href = "<?php echo site_url()."/dues/closeDue/". $sale_info['sale_id']. "_".$sale_info['customer_id']. "_".$due ; ?>";
		}
		
    });




</script> -->
