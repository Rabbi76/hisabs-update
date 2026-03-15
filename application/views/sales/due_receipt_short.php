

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

		<div id="company_name"><?php echo $this->config->item('company'); ?></div>
		<div id="company_address"><?php echo nl2br($this->config->item('address')); ?></div>
		<div id="company_phone"><?php echo $this->config->item('phone'); ?></div>
		<div id="sale_receipt">DUE Payment </div>
		<div id="sale_time"><?php echo date("d/m/Y h:i:sa"); ?></div>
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
		<div id="customer"><?php echo "Sale Date : ".$transaction_time; ?></div>
		<div id="sale_id"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div>

		<?php
		if (!empty($invoice_number))
		{
		?>
			<div id="invoice_number"><?php echo $this->lang->line('recvs_invoice_number').": ".$invoice_number; ?></div>	
		<?php 
		}
		?>

		<div id="employee"><?php echo $this->lang->line('employees_employee').": ".$employee; ?></div>
	</div>

	<table id="receipt_items">
		<tr>
			<th style="width:50%;"><?php echo $this->lang->line('sales_description_abbrv'); ?></th>
			<th style="width:25%;"><?php echo $this->lang->line('sales_quantity'); ?></th>
			<th colspan="4" style="width:25%;" class="total-value"><?php echo $this->lang->line('sales_total'); ?></th>
		</tr>
		<?php
		foreach(array_reverse($cart, true) as $line=>$item)
		{
		?>
			<tr>
				<td colspan="3"><?php echo ucfirst($item['item_id'].". ".$item['name']); ?></td>
			</tr>
			<tr>
				<td><?php echo to_currency($item['price']); 
				if ($item['discount'] > 0){
						echo "<b>(".number_format($item['discount'], 0).$this->lang->line("sales_discount_included").")</b>";
					}
				?></td>
				<td><?php echo to_quantity_decimals($item['quantity']); ?></td>
				<td class="total-value"><?php echo to_currency($item[($this->config->item('receipt_show_total_discount') ? 'total' : 'discounted_total')]); ?></td>
			</tr>
				<?php
				if($this->config->item('receipt_show_description'))
				{
					if($item['description'])
					{
						?>
							<tr>
								<td colspan="3"><?php echo $this->lang->line('sales_description_abbrv').'. '.$item['description']; ?></td>
							</tr>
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
							<tr>
								<td colspan="3"><?php echo '<b>'.$this->lang->line('sales_serial').'. </b>'.$item['serialnumber']; ?></td>
							</tr>
						<?php
					}
				}
				?>
			<!-- <?php
			if ($item['discount'] > 0)
			{
			?>
				<tr>
					<td colspan="2" class="discount"><?php echo number_format($item['discount'], 0) . " " . $this->lang->line("sales_discount_included")?></td>
					<td class="total-value"><?php echo to_currency($item['discounted_total']) ; ?></td>
				</tr>
			<?php
			}
			?> -->
		<?php
		}
		?>
	
		<?php
		if ($this->config->item('receipt_show_total_discount') && $discount > 0)
		{
		?> 
			<tr>
				<td colspan="2" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($subtotal); ?></td>
			</tr>
			<tr>
				<td colspan="2" class="total-value"><?php echo $this->lang->line('sales_discount'); ?>:</td>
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
				<td colspan="2" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_sub_total'); ?></td>
				<td style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($this->config->item('tax_included') ? $tax_exclusive_subtotal : $discounted_subtotal); ?></td>
			</tr>
			<?php
			foreach($taxes as $name=>$value)
			{
			?>
				<tr>
					<td colspan="2" class="total-value"><?php echo $name; ?>:</td>
					<td class="total-value"><?php echo to_currency($value); ?></td>
				</tr>
			<?php
			}
			?>
		<?php
		}
		?>

		<tr>
		</tr>
		<?php
		if($transport_cost>0)
		{
		?>
			<tr>
				<td colspan="2" class="total-value">Transport Cost:</td>
				<td class="total-value"><?php echo to_currency($transport_cost); ?></td>
			</tr>
		<?php
		}
		?>
		<?php $border = (!$this->config->item('receipt_show_taxes') && !($this->config->item('receipt_show_total_discount') && $discount > 0)); ?> 
		<tr>
			<td colspan="2" style="text-align:right;<?php echo $border? 'border-top: 2px solid black;' :''; ?>"><b><?php echo $this->lang->line('sales_total'); ?></b></td>
			<td style="text-align:right;<?php echo $border? 'border-top: 2px solid black;' :''; ?>"><b><?php echo to_currency($total); ?></b></td>
		</tr>
		<?php
		// echo '<pre>';
		// var_dump($payme);
		// echo '</pre>';
			$co=0;
			foreach ($payme as $pay) 
			{
				$d=strtotime($pay->pay_date);	
				if($co==0)
				{ ?>
					<tr>
						<td  style='text-align:right;border-top:2px solid #000000;'><?php echo $pay->payment_type ; ?></td>
						<td style='text-align:right;border-top:2px solid #000000;'><?php echo date("d/m/Y h:i:sa", $d) ; ?></td>
						<td style='text-align:right;border-top:2px solid #000000;'><?php echo to_currency($pay->payment_amount) ; ?></td>
					</tr>
	<?php		}
				else
				{ ?>
					<tr>
						<td  style='text-align:right;'><?php echo $pay->payment_type; ?></td>
						<td style='text-align:right;'><?php echo  date("d/m/Y h:i:sa", $d); ?></td>
						<td style='text-align:right;'><?php echo to_currency($pay->payment_amount); ?></td>
					</tr>
	<?php		}
				$co++;
			}
			//echo $co;
		?>
			

		<!-- <?php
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
		?> -->
		<tr>
			<td colspan="2" style="text-align:right; border-top:2px solid #000000;"> <?php echo $this->lang->line($amount_change >= 0 ? ($only_sale_check ? 'sales_check_balance' : 'sales_change_due') : 'sales_amount_due') ; ?> </td>
			<td class="total-value" style="text-align:right; border-top:2px solid #000000;"><?php echo to_currency($amount_change); ?></td>
		</tr>
	</table>

	<div id="sale_return_policy">
		<?php 
		if($comments) 
		{ 
			echo '<b>Comment: </b>'.$comments.'</br></br>';
		}
		echo nl2br($this->config->item('return_policy')); ?>
	</br>
		<p>**Power By: hisabs.com**</p>
	</div>

	<!-- <div id="barcode">
		<img src='data:image/png;base64,<?php echo $barcode; ?>' /><br>
		<?php echo $sale_id; ?>
	</div> -->
</div>