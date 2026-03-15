<style media="print">
   @page {
      border:5px;
      margin:30px 20px 0px 20px;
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

<div id="receipt_wrapper">
	<div id="receipt_header">
		<?php
		if ($this->config->item('company_logo') != '') 
        { 
        ?>
			<div id="company_name"><img id="image" src="<?php echo base_url('uploads/' . $this->config->item('company_logo')); ?>" alt="company_logo" /></div>			
		<?php
		}
		?>

		<!-- <div id="company_name"><?php echo $this->config->item('company'); ?></div> -->
<!-- 		<div id="company_name"><?php echo nl2br($shop_name); ?></div>
		<div id="company_address"><?php echo nl2br($shop_address); ?></div>
		<div id="company_phone"><?php echo $this->config->item('phone'); ?></div>
		<div id="sale_receipt"><?php echo $receipt_title; ?></div>
		<div id="sale_time"><?php echo $transaction_time ?></div>
	</div>

	<div id="receipt_general_info">
		<?php
		if(isset($customer))
		{
		?>
			<div id="customer"><?php echo $this->lang->line('customers_customer').": ".$customer; ?></div>
		<?php
		}
		?>
		
		<div id="sale_id"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div>

		<?php
		if (!empty($invoice_number))
		{
		?>
			<div id="invoice_number"><?php echo $this->lang->line('sales_invoice_number').": ".$invoice_number; ?></div>	
		<?php 
		}
		?>

		<div id="employee"><?php echo $this->lang->line('employees_employee').": ".$employee; ?></div>
	</div> -->
		<div id="company_name"><h2><?php echo nl2br($shop_name); ?></h2></div>
		<div id="company_address"><?php echo nl2br($shop_address); ?></div>
		<div id="company_phone"><?php echo $this->config->item('phone'); ?></div>
		<div style="background: #f2f2f2"><b><?php echo $receipt_title; ?></b></div><!-- 
		<div id="sale_time"><?php echo $transaction_time ?></div> -->
	</div>
		<table id="receipt_items">
		<tr>
			<th style="width: 65%"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></th>
			<th style="width: 40%" >
				<div id="sale_time">Date & Time : <?php echo $transaction_time ?></div>
			</th>
		</tr>
		<tr>
			<th style="width:60%;">
				<?php
				if(!empty($customer))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('customers_customer').": ".$customer; ?></div>
				<?php
				}
				?>
			</th>
			<th style="width:40%;">
				<?php
				if(!empty($phone_number))
				{
				?>
					<div id="customer"><?php echo "Customer Phone no : ".$phone_number; ?></div>
				<?php
				}
				?>
			</th>
		</tr>
		<tr>
			<th  colspan="2">
				<?php
				if(!empty($customer_address))
				{
				?>
					<div id="customer"><?php echo "Customer Address : ".$customer_address; ?></div>
				<?php
				}
				?>
			</th>
		
		</tr>
	</table>
	<table id="receipt_items">
		<tr>
			<th style="width:60%;"><?php echo $this->lang->line('sales_description_abbrv'); ?></th>
			<th style="width:15%;"><?php echo $this->lang->line('sales_price'); ?></th>
			<th style="width:10%;"><?php echo $this->lang->line('sales_quantity'); ?></th>
			<th style="width:15%;" class="total-value"><?php echo $this->lang->line('sales_total'); ?></th>
		</tr>
		<?php
		foreach(array_reverse($cart, true) as $line=>$item)
		{
		?>
			<tr>
				<td><?php echo ucfirst($item['item_id'].". ".$item['name']); 
					if ($item['discount'] > 0){
						echo "<b>(".number_format($item['discount'], 0).$this->lang->line("sales_discount_included").")</b>";
					}
					?>
				</td>
				<td><?php echo to_currency($item['price']); ?></td>
				<td><?php echo to_quantity_decimals($item['quantity']); ?></td>
				<td class="total-value"><?php echo to_currency($item[($this->config->item('receipt_show_total_discount') ? 'total' : 'discounted_total')]); ?></td>
			</tr>
			<tr>
				<?php
				if($this->config->item('receipt_show_description'))
				{
					if($item['description'])
					{
						?>
							<td ><?php echo 'Desc.'.$item['description']; ?></td>
						<?php
					}
				}
				?>
				<?php
				if($this->config->item('receipt_show_serialnumber'))
				{
					if($item['description'])
					{
						?>
							<td colspan="3"><?php echo '<b>'.$this->lang->line('sales_serial').'.</b>'.$item['serialnumber']; ?></td>
						<?php
					}
				}
				?>
			</tr>
			
		<?php
		}
		?>
	
		<?php
		if ($this->config->item('receipt_show_total_discount') && $discount > 0)
		{
		?> 
			<tr>
				<td colspan="3" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($subtotal); ?></td>
			</tr>
			<tr>
				<td colspan="3" class="total-value"><?php echo $this->lang->line('sales_discount'); ?>:</td>
				<td class="total-value"><?php echo to_currency($discount * -1); ?></td>
			</tr>
		<?php
		}
		?>

		<?php
		if ($this->config->item('receipt_show_taxes'))
		{
		?> 
			<tr>
				<td colspan="3" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($this->config->item('tax_included') ? $tax_exclusive_subtotal : $discounted_subtotal); ?></td>
			</tr>
			<?php
			foreach($taxes as $name=>$value)
			{
				if($value>0)
				{
			?>
				<tr>
					<td colspan="3" class="total-value"><?php echo $name; ?>:</td>
					<td class="total-value"><?php echo to_currency($value); ?></td>
				</tr>
			<?php
				}
			}
			?>
		<?php
		}
		if($transport_cost>0)
		{
		?>
			<tr>
				<td colspan="3" class="total-value">Transport Cost:</td>
				<td class="total-value"><?php echo to_currency($transport_cost); ?></td>
			</tr>
		<?php
		}
		?>

		<tr>
		</tr>
		
		<?php $border = (!$this->config->item('receipt_show_taxes') && !($this->config->item('receipt_show_total_discount') && $discount > 0)); ?> 
		<tr>
			<td rowspan="10" style="max-width:60%; border-top: 2px solid black">
				<?php
					if($comments) { ?>
					<b>Comment: </b>
				<?php
					echo $comments;
					}
				?>
				
			</td>
			<td colspan="2" style="text-align:right; border-top: 2px solid black"><b><?php echo $this->lang->line('sales_total'); ?></b></td>
			<td style="text-align:right; border-top: 2px solid black"><b><?php echo to_currency($total); ?></b></td>
		</tr>

		
		<?php
		$only_sale_check = FALSE;
		$show_giftcard_remainder = FALSE;
		foreach($payments as $payment_id=>$payment)
		{ 
			$only_sale_check |= $payment['payment_type'] == $this->lang->line('sales_check');
			$splitpayment = explode(':', $payment['payment_type']);
			$show_giftcard_remainder |= $splitpayment[0] == $this->lang->line('sales_giftcard');
		?>
			<tr>
				<td colspan="2" style="text-align:right;"><?php echo $splitpayment[0]; ?> </td>
				<td class="total-value"><?php echo to_currency( $payment['payment_amount'] * -1 ); ?></td>
			</tr>
		<?php
		}
		?>

		<?php 
		if (isset($cur_giftcard_value) && $show_giftcard_remainder)
		{
		?>
		<tr>
			<td colspan="2" style="text-align:right;"><?php echo $this->lang->line('sales_giftcard_balance'); ?></td>
			<td class="total-value"><?php echo to_currency($cur_giftcard_value); ?></td>
		</tr>
		<?php 
		}
		if($amount_change!=0)
		{
		?>
		<tr>
			<td colspan="2" style="text-align:right;"> <?php echo $this->lang->line($amount_change >= 0 ? ($only_sale_check ? 'sales_check_balance' : 'sales_change_due') : 'sales_amount_due') ; ?> </td>
			<td class="total-value"><?php echo to_currency($amount_change); ?></td>
		</tr>
		<?php
		}
		?>
	</table>

	<div id="barcode" style="position: fixed; bottom: 50px; width: 100%">
		<?php echo nl2br($this->config->item('return_policy')); ?>
	</br>*** Powered by Cashier.com.bd ***
	</div>

	<!-- <div id="sale_return_policy">
		<?php echo nl2br($this->config->item('return_policy')); ?>
	</div>

	<div id="barcode">
		*** Powered by Cashier.com.bd ***
	</div> -->
</div>