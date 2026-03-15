<?php $this->load->view("partial/header"); ?>

<?php
if (isset($error))
{
	echo "<div class='alert alert-dismissible alert-danger'>".$error."</div>";
}

if (!empty($warning))
{
	echo "<div class='alert alert-dismissible alert-warning'>".$warning."</div>";
}

if (isset($success))
{
	echo "<div class='alert alert-dismissible alert-success'>".$success."</div>";
}
?>

<div id="register_wrapper" style="background-color: #9291B7"> 

<!-- Top register controls -->

	<?php echo form_open($controller_name."/change_mode", array('id'=>'mode_form', 'class'=>'form-horizontal panel panel-default', 'style'=>'background-color: #F2F2F2')); ?>
		<div class="panel-body form-group">
			<ul>
				<li class="pull-left first_li">
					<label class="control-label"><?php echo $this->lang->line('sales_mode'); ?></label>
				</li>
				<li class="pull-left">
					<?php echo form_dropdown('mode', $modes, $mode, array('onchange'=>"$('#mode_form').submit();", 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'add-btn btn-sm', 'data-width'=>'fit')); ?>
				</li>
				<?php
					//echo $sales_module_allowed;
					//echo '<pre>';
					//var_dump($sales_module_allowed);
					//echo '</pre>';
				if($sales_module_allowed==TRUE)
				{ ?>
					<li class="pull-left">
					<label class="control-label"><?php echo $this->lang->line('sales_type'); ?></label>
				</li>
				<li class="pull-left">
					<?php echo form_dropdown('sale_type', $sales_type, $sale_type, array('onchange'=>"$('#mode_form').submit();", 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'add-btn btn-sm', 'data-width'=>'fit')); ?>
				</li>
				<?php
				}

				?>
				
    <!--            <li class="pull-left ">-->
				<!--	<label class="control-label">Delivery Man</label>-->
				<!--</li>-->
				<!--<li class="pull-left">-->
				<!--	<?php echo form_dropdown('delivery_man', $delivery_manes, $delivery_man, array('onchange'=>"$('#mode_form').submit();", 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit')); ?>-->
				<!--</li>-->
				<?php
				if (count($stock_locations) > 1)
				{
				?>
					<!-- </br> -->
					<li class="pull-left">
						<label class="control-label"><?php echo $this->lang->line('sales_stock_location'); ?></label>
					</li>
				<li class="pull-left">
						<?php echo form_dropdown('stock_location', $stock_locations, $stock_location, array('onchange'=>"$('#mode_form').submit();", 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'add-btn btn-sm', 'data-width'=>'fit')); ?>
					</li>
					
				<?php
				}
				?>
 
<!-- 				<li class="pull-right">
					<button class='btn add-btn btn-sm modal-dlg' id='show_suspended_sales_button' data-href='<?php echo site_url($controller_name."/suspended"); ?>'
							title='<?php echo $this->lang->line('sales_suspended_sales'); ?>'>
						<span class="glyphicon glyphicon-align-justify">&nbsp</span><?php echo $this->lang->line('sales_suspended_sales'); ?>
					</button>
				</li>  -->
			
				<?php
				if ($this->Employee->has_grant('reports_sales', $this->session->userdata('person_id')))
				{
				?>
					<li class="pull-right">						
						<?php echo anchor($controller_name."/manage", '<span class="glyphicon glyphicon-list-alt">&nbsp</span>' . $this->lang->line('sales_takings'), 
									array('class'=>'btn btn-primary btn-sm', 'id'=>'sales_takings_button', 'title'=>$this->lang->line('sales_takings'))); ?>
					</li>
				<?php
				}
				?>
			</ul>
		</div>
	<?php echo form_close(); ?>

	<?php $tabindex = 0; ?>

	<?php echo form_open($controller_name."/add", array('id'=>'add_item_form', 'class'=>'form-horizontal panel ','style'=>'background-color: #f0f0f0' )); ?>
		<div class="panel-body form-group">
			<ul>
				<li class="pull-left first_li">
					<label for="item" class='control-label'><?php echo $this->lang->line('sales_find_or_scan_item_or_receipt'); ?></label>
				</li>
				<li class="pull-left">
					<?php echo form_input(array('name'=>'item', 'id'=>'item', 'class'=>'form-control input-sm', 'size'=>'50', 'tabindex'=>++$tabindex, 'data-search-url'=>site_url($controller_name.'/item_search'))); ?>
					<span class="ui-helper-hidden-accessible" role="status"></span>
				</li>
				<li class="pull-right">
					<button type="button" id='new_item_button' class='btn add-btn2 btn-sm pull-right modal-dlg' data-btn-new='<?php echo $this->lang->line('common_new') ?>' data-btn-submit='<?php echo $this->lang->line('common_submit')?>' data-href='<?php echo site_url("items/view"); ?>'
							title='<?php echo $this->lang->line($controller_name . '_new_item'); ?>'>
						<span class="glyphicon glyphicon-tag">&nbsp</span><?php echo $this->lang->line($controller_name. '_new_item'); ?>
					</button>
				</li>
			</ul>
		</div>
	<?php echo form_close(); ?>


<!-- Sale Items List -->
	
	<table class="sales_table_100 " id="register" >
		<thead>
			<tr style="" >
				
				<th style="width: 15%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_item_number'); ?></th>
				<th style="width: 35%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_item_name'); ?></th>
				<th style="width: 10%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_price'); ?></th>
				<th style="width: 10%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_quantity'); ?></th>
				<th style="width: 10%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_discount'); ?></th>
				<th style="width: 10%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_total'); ?></th>
				<th style="width: 5%; background-color: #9291B7 !important"><?php echo $this->lang->line('common_delete'); ?></th>
				<th style="width: 5%; background-color: #9291B7 !important"><?php echo $this->lang->line('sales_update'); ?></th>
			</tr>
		</thead>

		<tbody id="cart_contents" style="background-color: #EBF4FA !important">
			<?php
			if(count($cart) == 0)
			{
			?>
				<tr>
					<td colspan='8'>
						<div class='alert alert-dismissible alert-info' style="background-color: #9291b7;"><?php echo $this->lang->line('sales_no_items_in_cart'); ?></div>
					</td>
				</tr>
			<?php
			}
			else
			{				
				foreach(array_reverse($cart, true) as $line=>$item)
				{					
			?>
					<?php echo form_open($controller_name."/edit_item/$line", array('class'=>'form-horizontal', 'id'=>'cart_'.$line)); ?>
						<tr>
							
							<td><?php echo $item['item_id']; ?></td>
							<td style="align: center;">

								<?php echo $item['name']; ?><br /> 
								<?php
								if($item['in_stock']>0)
								{
								 echo '[' . to_quantity_decimals($item['in_stock']) . ' in ' . $item['stock_name'] . ']'; 
								}
								else
								{
									echo '<font color="red">[' . to_quantity_decimals($item['in_stock']) . ' in ' . $item['stock_name'] . '] </font>'; 
								}
									?>
								<?php //echo '[' . to_quantity_decimals($item['in_stock']) . ' in ' . $item['stock_name'] . ']'; ?>
								<?php echo form_hidden('location', $item['item_location']); ?>
							</td>

							<?php
							if ($items_module_allowed)
							{
							?>
								<td><?php echo form_input(array('name'=>'price', 'class'=>'form-control input-sm', 'value'=>to_currency_no_money($item['price']), 'tabindex'=>++$tabindex));?></td>
							<?php
							}
							else
							{
							?>
								<td>
									<?php echo to_currency_no_money($item['price']); ?>
									<?php echo form_hidden('price', to_currency_no_money($item['price'])); ?>
								</td>
							<?php
							}
							?>

							<td>
								<?php
								if($item['is_serialized']==1)
								{
									echo to_quantity_decimals($item['quantity']);
									echo form_hidden('quantity', $item['quantity']);
								}
								else
								{								
									echo form_input(array('name'=>'quantity', 'class'=>'form-control input-sm', 'value'=>to_quantity_decimals($item['quantity']), 'tabindex'=>++$tabindex));
								}
								?>
							</td>

							<td><?php echo form_input(array('name'=>'discount', 'class'=>'form-control input-sm', 'value'=>to_decimals($item['discount'], 0), 'tabindex'=>++$tabindex));?></td>
							<td><?php echo to_currency($item['price']*$item['quantity']-$item['price']*$item['quantity']*$item['discount']/100); ?></td>
							<td><?php echo anchor($controller_name."/delete_item/$line", '<span class="glyphicon glyphicon-trash"></span>');?></td>
							<td><a href="javascript:document.getElementById('<?php echo 'cart_'.$line ?>').submit();" title=<?php echo $this->lang->line('sales_update')?> ><span class="glyphicon glyphicon-refresh"></span></a></td>
							
						</tr>
						<tr>
							<?php 
							if($item['allow_alt_description']==1)
							{
							?>
								<td style="color: #2F4F4F;"><?php echo $this->lang->line('sales_description_abbrv');?></td>
							<?php 
							}
							?>

							<td colspan='2' style="text-align: left;">
								<?php
								if($item['allow_alt_description']==1)
								{
									echo form_input(array('name'=>'description', 'class'=>'form-control input-sm', 'value'=>$item['description']));
								}
								else
								{
									if ($item['description']!='')
									{
										echo $item['description'];
										echo form_hidden('description', $item['description']);
									}
									else
									{
										echo $this->lang->line('sales_no_description');
										echo form_hidden('description','');
									}
								}
								?>
							</td>
							<td>&nbsp;</td>
							<td style="color: #2F4F4F;">
								<?php
								if($item['is_serialized']==1)
								{
									echo $this->lang->line('sales_serial');
								}
								?>
							</td>
							<td colspan='4' style="text-align: left;">
								<input type="hidden" name="hasSerial" id="hasSerial" value="<?php echo $item['is_serialized']; ?>" >
								<?php
								echo '';
								if($item['is_serialized']==1)
								{
									echo form_input(array('name'=>'serialnumber', 'id'=>'serialnumber', 'class'=>'form-control input-sm required', 'value'=>$item['serialnumber']));

								}
								else
								{
									echo form_hidden('serialnumber', '');
								}
								?>
							</td>
						</tr>
					<?php echo form_close(); ?>
			<?php
				}
			}
			?>
		</tbody>
	</table>
</div>

<!-- Overall Sale -->

<div id="overall_sale"  style="background-color: #9291b7; margin-left: .5em">
	<div class="panel-body">
		<?php
		
		if(isset($customer))
		{
		?>
			<table class="sales_table_100">
				<tr>
					<th style='width: 55%;'><?php echo $this->lang->line("sales_customer"); ?></th>
					<th style="width: 45%; text-align: right;"><?php echo $customer; ?></th>
				</tr>
				<?php
				if(!empty($customer_email))
				{
				?>
					<tr>
						<th style='width: 55%;'><?php echo $this->lang->line("sales_customer_email"); ?></th>
						<th style="width: 45%; text-align: right;"><?php echo $customer_email; ?></th>
					</tr>
				<?php
				}
				?>
				<?php
				if(!empty($customer_address))
				{
				?>
					<tr>
						<th style='width: 55%;'><?php echo $this->lang->line("sales_customer_address"); ?></th>
						<th style="width: 45%; text-align: right;"><?php echo $customer_address; ?></th>
					</tr>
				<?php
				}
				?>
				<?php
				if(!empty($customer_location))
				{
				?>
					<tr>
						<th style='width: 55%;'><?php echo $this->lang->line("sales_customer_location"); ?></th>
						<th style="width: 45%; text-align: right;"><?php echo $customer_location; ?></th>
					</tr>
				<?php
				}
				?>
				<tr>
					<th style='width: 55%;'><?php echo $this->lang->line("sales_customer_discount"); ?></th>
					<th style="width: 45%; text-align: right;"><?php echo $customer_discount_percent . ' %'; ?></th>
				</tr>
				<tr>
					<th colspan="2"> <h4  style='text-align:center; border: 1px solid black; color: #b00909; padding: 5px;'>Previous Due : <?php echo to_currency($customer_total); ?></h4></th>
				</tr>
				<!-- <tr>
					<th style='width: 55%;'><?php echo $this->lang->line("sales_customer_total"); ?></th>
					<th style="width: 45%; text-align: right;"><?php echo to_currency($customer_total); ?></th>
				</tr> -->
			</table>

			<?php echo anchor($controller_name."/remove_customer", '<span class="glyphicon glyphicon-remove">&nbsp</span>' . $this->lang->line('common_remove').' '.$this->lang->line('customers_customer'),
								array('class'=>'btn btn-danger btn-sm', 'id'=>'remove_customer_button', 'title'=>$this->lang->line('common_remove').' '.$this->lang->line('customers_customer'))); ?>
		<?php
		}
		else
		{
		?>
			<?php echo form_open($controller_name."/select_customer", array('id'=>'select_customer_form', 'class'=>'form-horizontal')); ?>
				
				<div class="form-group" id="select_customer">
				<label id="customer_label" for="customer" class="control-label" style="margin-bottom: 1em; margin-top: -1em;"><?php echo $this->lang->line('sales_select_customer'); ?></label>
				<div class="col-lg-10 padding-0">
					
					<?php echo form_input(array('name'=>'customer', 'id'=>'customer', 'class'=>'form-control input-sm', 'value'=>'', 'placeholder'=>$this->lang->line('sales_start_typing_customer_name'), 'data-search-url'=>site_url('customers/suggest')));?>
				</div>
				<div class="col-lg-2">
					<button class='btn plus-btn btn-sm modal-dlg' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url("customers/view"); ?>'
							title='<?php echo $this->lang->line($controller_name. '_new_customer'); ?>'>
						<span class="glyphicon glyphicon-plus"></span>
					</button>

				</div>
				</div>
			<?php echo form_close(); ?>
		<?php
		}
		if(count($cart)>0)
					{				
					?>
					<div class="col-md-12" style="margin: 10px; font-size: 15px;">
						<div class="col-md-6" style="padding-top: 5px;">
						<?php echo $this->lang->line('sales_transport_cost'); ?>
						</div>
						<div class="col-md-6">
							<?php echo form_input(array('name'=>'transport_cost', 'id'=>'transport_cost',  'class'=>'form-control input-sm', 'value'=>$transport_cost, 'rows'=>'4')); ?>
						</div>

					</div>
					
					<?php
					}
		?>

		<table class="sales_table_100 margin-top-10" id="sale_totals">
			<tr>
				<th style="width: 55%; font-weight: normal;"><?php echo $this->lang->line('sales_sub_total'); ?></th>
				<th style="width: 45%; font-weight: normal; text-align: right;"><?php echo to_currency($this->config->item('tax_included') ? $tax_exclusive_subtotal : $subtotal); ?></th>
			</tr>
			
			<?php
			if($transport_cost>0)
			{?>
			</tr>
				<th style="width: 55%; font-weight: normal;"><?php echo $this->lang->line('sales_transport_cost'); ?></th>
				<th style="width: 45%; font-weight: normal; text-align: right;"><?php echo to_currency($transport_cost); ?></th>
			<tr>
			<?php
			}
				
			foreach($taxes as $name=>$value)
			{
				if($value>0){
			?>
				<tr>
					<th style='width: 55%; font-weight: normal;'><?php echo $name; ?></th>
					<th style="width: 45%; font-weight: normal; text-align: right;"><?php echo to_currency($value); ?></th>
				</tr>
			<?php
				}
			}
			?>
			<!-- <tr>
				<th style='width: 55%; '>Discount</th>
				<th style="width: 45%; text-align: right;"><?php echo to_currency($discounttotal); ?></th>
			</tr> -->
		</table>
		<table class="sales_table_100" id="payment_totals">
			<tr>
				<th style='width: 55%; '><?php echo $this->lang->line('sales_total'); ?></th>
				<th style="width: 45%; text-align: right;"><?php echo to_currency($total+$transport_cost); ?></th>
			</tr>
			
		</table>
	
		<?php
		// Only show this part if there are Items already in the sale.
		if(count($cart) > 0)
		{
		?>
			<table class="sales_table_100" id="payment_totals">
				<tr>
					<th style="width: 55%; font-weight: normal;"><?php echo $this->lang->line('sales_payments_total');?></th>
					<th style="width: 45%; font-weight: normal; text-align: right;"><?php echo to_currency($payments_total); ?></th>
				</tr>
				<tr>
					<th style="width: 55%; font-weight: normal;"><?php echo $this->lang->line('sales_amount_due');?></th>
					<th style="width: 45%; text-align: right;"><?php echo to_currency($amount_due); ?></th>
				</tr>
			</table>

			<div id="payment_details" class="padding-0" style="background-color: #9291b7">
					<?php

					// Show Complete sale button instead of Add Payment if there is no amount due left
					if($payments_cover_total)
					{
					?>
						<?php echo form_open($controller_name."/add_payment", array('id'=>'add_payment_form', 'class'=>'form-horizontal')); ?>
							<table class="sales_table_100">
								<tr>
									<td><?php echo $this->lang->line('sales_payment');?></td>
									<td>
										<?php echo form_dropdown('payment_type', $payment_options, array(), array('id'=>'payment_types', 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'add-btn btn-sm btn-block', 'data-width'=>'100%', 'disabled'=>'disabled')); ?>
									</td>
								</tr>
								<tr>
									<td><span id="amount_tendered_label"><?php echo $this->lang->line('sales_amount_tendered'); ?></span></td>
									<td>
										<?php echo form_input(array('name'=>'amount_tendered', 'id'=>'amount_tendered', 'class'=>'form-control input-sm disabled', 'disabled'=>'disabled', 'value'=>'0', 'size'=>'5', 'tabindex'=>++$tabindex)); ?>
									</td>
								</tr>
							</table>
						<?php echo form_close(); ?>

						<?php echo form_open($controller_name."/complete", array('id'=>'complete_sale_form')); ?>
						<button type="submit" class='btn btn-block add-btn pull-right' id='finish_sale_button' tabindex='<?php echo ++$tabindex; ?>'><span class="glyphicon glyphicon-ok">&nbsp</span><?php echo $this->lang->line('sales_complete_sale'); ?></button>
						<?php echo form_close(); ?>
					<?php
					}
					else
					{
					?>
						<?php echo form_open($controller_name."/add_payment", array('id'=>'add_payment_form', 'class'=>'form-horizontal')); ?>
							<table class="sales_table_100 ">
								<tr>
									<td><?php echo $this->lang->line('sales_payment');?></td>
									<td>
										<?php echo form_dropdown('payment_type', $payment_options, array(), array('id'=>'payment_types', 'class'=>'selectpicker show-menu-arrow ', 'data-style'=>'add-btn btn-sm btn-block', 'data-width'=>'100%')); ?>
									</td>
								</tr>
								<tr>
									<td><span id="amount_tendered_label"><?php echo $this->lang->line('sales_amount_tendered'); ?></span></td>
									<td>
										<?php echo form_input(array('name'=>'amount_tendered', 'id'=>'amount_tendered', 'class'=>'form-control input-sm', 'value'=>to_currency_no_money($amount_due), 'size'=>'5', 'tabindex'=>++$tabindex)); ?>
									</td>
								</tr>
								<!-- <tr>
									<td><span id="amount_tendered_label">Discount Ammount</span></td>
									<td>
										<?php echo form_input(array('name'=>'discounttotal', 'id'=>'discounttotal', 'class'=>'form-control input-sm', 'value'=>$discounttotal)); ?>
									</td>
								</tr> -->
								
							</table>
							<button type="submit" class='btn btn-block btn-sm add-btn' id='add_payment_button' tabindex='<?php echo ++$tabindex; ?>'><span class="glyphicon glyphicon-credit-card">&nbsp</span><?php echo $this->lang->line('sales_add_payment'); ?></button>
						<?php echo form_close(); ?>
						
					<?php
					}
					?>

				<?php
				// Only show this part if there is at least one payment entered.

				if(count($payments) > 0)
				{
				?>
					<table class="sales_table_100" id="register">
						<thead>
							<tr>
								<th style="width: 10%; "><?php echo $this->lang->line('common_delete'); ?></th>
								<th style="width: 45%; "><?php echo $this->lang->line('sales_payment_type'); ?></th>
								<th style="width: 45%; "><?php echo $this->lang->line('sales_payment_amount'); ?></th>
							</tr>
						</thead>
			
						<tbody id="payment_contents">
							<?php
							foreach($payments as $payment_id=>$payment)
							{
							?>
								<tr>
									<td><?php echo anchor($controller_name."/delete_payment/$payment_id", '<span class="glyphicon glyphicon-trash"></span>'); ?></td>
									<td><?php echo $payment['payment_type']; ?></td>
									<td style="text-align: right;"><?php echo to_currency( $payment['payment_amount'] ); ?></td>
								</tr>
							<?php
							}
							?>
						</tbody>
					</table>
				<?php
				}
				?>
			</div>
						<div class="col-md-12 marPad0">
							
							<?php
						// if($sales_due==TRUE)
						// echo $sale_due;
						if(!$payments_cover_total)
						{ ?>
						<div class="col-md-8 marPad0" style="padding-right:5px">
							<div class='btn btn-block btn-sm due-btn pull-left' id='finish_sale_button_with_due' tabindex='<?php echo ++$tabindex; ?>'><span class="glyphicon glyphicon-ok">&nbsp</span><?php echo $this->lang->line('sales_complete_sale_with_due'); ?></div>
							</div>
							<div class="col-md-4 marPad0">
							<?php echo form_open($controller_name."/cancel", array('id'=>'buttons_form')); ?>
								<div class="form-group" id="buttons_sale">
									<!-- <div class='btn btn-sm add-btn pull-left' id='suspend_sale_button'><span class="glyphicon glyphicon-align-justify">&nbsp</span><?php echo $this->lang->line('sales_suspend_sale'); ?></div> -->

									<div class='btn btn-block btn-sm btn-danger ' id='cancel_sale_button'><span class="glyphicon glyphicon-remove">&nbsp</span><?php echo $this->lang->line('sales_cancel_sale'); ?></div>
								</div>
							<?php echo form_close(); ?>
							</div>
		<?php			} else {
						?>
							
							<div class="col-md-12 marPad0">
							<?php echo form_open($controller_name."/cancel", array('id'=>'buttons_form')); ?>
								<div class="form-group" id="buttons_sale">
									<!-- <div class='btn btn-sm add-btn pull-left' id='suspend_sale_button'><span class="glyphicon glyphicon-align-justify">&nbsp</span><?php echo $this->lang->line('sales_suspend_sale'); ?></div> -->

									<div class='btn btn-block btn-sm btn-danger ' id='cancel_sale_button'><span class="glyphicon glyphicon-remove">&nbsp</span><?php echo $this->lang->line('sales_cancel_sale'); ?></div>
								</div>
							<?php echo form_close(); ?>
							</div>
							<?php
							}
							?>
						</div>
						
			


			<?php

				// Only show this part if the payment cover the total
			if(count($cart) > 0)
				{
					?>
					<div class="col-md-12" style="margin: 10px; font-size: 15px;">
						<div class="col-md-6" style="padding-top: 5px;">
						<?php echo $this->lang->line('sales_delivery_man'); ?>
						</div>
						<div class="col-md-6">
						    <?php echo form_open($controller_name."/change_delivery_mode", array('id'=>'mode_form2', 'class'=>'form-horizontal')); ?>
						    <?php echo form_dropdown('delivery_man', $delivery_manes, $delivery_man, array('onchange'=>"$('#mode_form2').submit();", 'class'=>'selectpicker show-menu-arrow', 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit')); ?>
							<!--<?php echo form_input(array('name'=>'transport_cost', 'id'=>'transport_cost',  'class'=>'form-control input-sm', 'value'=>$transport_cost, 'rows'=>'4')); ?>-->
							<?php echo form_close(); ?>
						</div>

					</div>
					<div class="container-fluid">
					<div class="no-gutter row">
						<div class="form-group form-group-sm">
							<div class="col-xs-12">
								<?php echo form_label($this->lang->line('common_comments'), 'comments', array('class'=>'control-label', 'id'=>'comment_label', 'for'=>'comment')); ?>
								<?php echo form_textarea(array('name'=>'comment', 'id'=>'comment', 'class'=>'form-control input-sm', 'value'=>$comment, 'rows'=>'2')); ?>
							</div>
						</div>
					</div>
					<?php
				}
				// if($payments_cover_total)
				// {
				?>
				
					<div class="row">

						<div class="form-group form-group-sm">
							<div class="col-xs-6">
								<label for="sales_print_after_sale" class="control-label checkbox">
									<?php echo form_checkbox(array('name'=>'sales_print_after_sale', 'id'=>'sales_print_after_sale', 'value'=>1, 'checked'=>$print_after_sale)); ?>
									<?php echo $this->lang->line('sales_print_after_sale')?>
								</label>
							</div>

							<?php
							if(!empty($customer_email))
							{
							?>
								<div class="col-xs-6">
									<label for="email-receipt" class="control-label checkbox">
										<?php echo form_checkbox(array('name'=>'email_receipt', 'id'=>'email_receipt', 'value'=>1, 'checked'=>$email_receipt)); ?>
										<?php echo $this->lang->line('sales_email_receipt');?>
									</label>
								</div>
							<?php
							}
							?>
						</div>
					</div>
				<?php
				if ( $this->config->item('invoice_enable') == TRUE)
				{
				?>
					<div class="row">
						<div class="form-group form-group-sm">
							<div class="col-xs-6">
								<label class="control-label checkbox" for="sales_invoice_enable">
									<?php echo form_checkbox(array('name'=>'sales_invoice_enable', 'id'=>'sales_invoice_enable', 'value'=>1, 'checked'=>$invoice_number_enabled)); ?>
									<?php echo $this->lang->line('sales_invoice_enable');?>
								</label>
							</div>

							<div class="col-xs-6">
								<div class="input-group input-group-sm">
									<span class="input-group-addon input-sm">#</span>
									<?php echo form_input(array('name'=>'sales_invoice_number', 'id'=>'sales_invoice_number', 'class'=>'form-control input-sm', 'value'=>$invoice_number));?>
								</div>
							</div>
						</div>
					</div>
				<?php
				}
				?>
				</div>
			<?php
			// }
			?>
		<?php
		}
		?>
	</div>
</div>

<style type="text/css">.ui-autocomplete { z-index: 9999 !important; }</style>
<script type="text/javascript">
$(document).ready(function()
{
	var itemPlaceholder = <?php echo json_encode($this->lang->line('sales_start_typing_item_name')); ?>;
	var customerPlaceholder = <?php echo json_encode($this->lang->line('sales_start_typing_customer_name')); ?>;

	$('#item').focus();
	$('#item').keypress(function (e) {
		if (e.which == 13) { $('#add_item_form').submit(); return false; }
	});
	$('#item').blur(function() {
		if ($(this).val().trim() === '') $(this).val(itemPlaceholder);
	});
	var clear_placeholder = function() {
		var v = $(this).val().trim();
		if (v === itemPlaceholder || v === customerPlaceholder) $(this).val('');
	};
	$('#item').on('click focus', clear_placeholder);
	$('#customer').on('click focus', clear_placeholder);
	$('#item, #customer').dblclick(function() {
		if ($(this).autocomplete('instance')) $(this).autocomplete('search', $(this).val());
	});

	$('#comment').keyup(function() 
	{
		$.post('<?php echo site_url($controller_name."/set_comment");?>', {comment: $('#comment').val()});
	});
	
	function isNormalInteger(str) {
    var n = Math.floor(Number(str));
    return n !== Infinity && String(n) === str && n >= 0;
}
	$('#transport_cost').keyup(function() 
	{
	    var trans_cost = $('#transport_cost').val();
	    //alert('transport_cost'JSON.stringify(transport_cost));
	   //if(isNormalInteger(trans_cost)){
		$.post('<?php echo site_url($controller_name."/set_transport_cost");?>', {transport_cost: trans_cost});
	   // }
	   // else{
	   //     alert('Please give a valid Cost');
	   // }
	    
	});
	
	// $('#discounttotal').keyup(function() 
	// {
	// 	$.post('<?php echo site_url($controller_name."/set_discounttotal");?>', {discounttotal: $('#discounttotal').val()});
	// });

	<?php
	if ($this->config->item('invoice_enable') == TRUE) 
	{
	?>
		$('#sales_invoice_number').keyup(function() 
		{
			$.post('<?php echo site_url($controller_name."/set_invoice_number");?>', {sales_invoice_number: $('#sales_invoice_number').val()});
		});

		var enable_invoice_number = function() 
		{
			var enabled = $("#sales_invoice_enable").is(":checked");
			$("#sales_invoice_number").prop("disabled", !enabled).parents('tr').show();
			return enabled;
		}

		enable_invoice_number();
		
		$("#sales_invoice_enable").change(function()
		{
			var enabled = enable_invoice_number();
			$.post('<?php echo site_url($controller_name."/set_invoice_number_enabled");?>', {sales_invoice_number_enabled: enabled});
		});
	<?php
	}
	?>

	$("#sales_print_after_sale").change(function()
	{
		$.post('<?php echo site_url($controller_name."/set_print_after_sale");?>', {sales_print_after_sale: $(this).is(":checked")});
	});
	
	$('#email_receipt').change(function() 
	{
		$.post('<?php echo site_url($controller_name."/set_email_receipt");?>', {email_receipt: $('#email_receipt').is(':checked') ? '1' : '0'});
	});
	
    $("#complete_sale_form").submit(function(e)
    {
	    var trans_cost = $('#transport_cost').val();
	    var trans_num = parseFloat(trans_cost) || 0;
	    if (isNaN(trans_num) || trans_num < 0) {
	        e.preventDefault();
	        alert('Please give a valid Transport Cost. Positive numeric number.');
	        return false;
	    }
    });
    $("#finish_sale_button_with_due").click(function()
    {
    	var customer = <?php echo json_encode($customer); ?>;
        
        var trans_cost = $('#transport_cost').val();
	    //alert('transport_cost'JSON.stringify(transport_cost));
	    if(isNormalInteger(trans_cost)){
	
	   
    	if(typeof(customer) != "undefined" && customer !== null)
		{
	    	if (confirm('<?php echo $this->lang->line("sales_confirm_with_due"); ?>'))
	    	{
				$('#buttons_form').attr('action', '<?php echo site_url($controller_name."/complete"); ?>');
				$('#buttons_form').submit();
			}
		}

		else
		{
			alert('Please Add customer For Due Sale.');

		}
	    }
	    else{
	        alert('Please give a valid Transport Cost. Positive numaric number.');
	    }
    });
	$("#suspend_sale_button").click(function()
	{ 	
		$('#buttons_form').attr('action', '<?php echo site_url($controller_name."/suspend"); ?>');
		$('#buttons_form').submit();
	});

    $("#cancel_sale_button").click(function()
    {
    	if (confirm('<?php echo $this->lang->line("sales_confirm_cancel_sale"); ?>'))
    	{
			$('#buttons_form').attr('action', '<?php echo site_url($controller_name."/cancel"); ?>');
    		$('#buttons_form').submit();
    	}
    });

	$("#add_payment_button").click(function(e)
	{
		if ($(this).attr('type') !== 'submit') {
			e.preventDefault();
			$('#add_payment_form').submit();
		}
    });

	$("#payment_types").change(check_payment_type_giftcard).ready(check_payment_type_giftcard);

	$("#cart_contents input").keypress(function(event)
	{
		if (event.which == 13)
		{
			$(this).parents("tr").prevAll("form:first").submit();
		}
	});

	$("#amount_tendered").keypress(function(event)
	{
		if( event.which == 13 )
		{
			$('#add_payment_form').submit();
		}
	});
	
    $("#finish_sale_button").keypress(function(event)
	{
		if ( event.which == 13 )
		{
			$('#finish_sale_form').submit();
		}
	});

	 $("#finish_sale_button_with_due").keypress(function(event)
	{
		if ( event.which == 13 )
		{
			$('#finish_sale_form').submit();
		}
	});
	

	if (typeof dialog_support !== 'undefined') dialog_support.init("a.modal-dlg, button.modal-dlg");

	table_support.handle_submit = function(resource, response, stay_open)
	{
		if(response.success) {
			if (resource.match(/customers$/))
			{
				$("#customer").val(response.id);
				$("#select_customer_form").submit();
			}
			else
			{
				var $stock_location = $("select[name='stock_location']").val();
				$("#item_location").val($stock_location);
				$("#item").val(response.id);
				if (stay_open)
				{
					$("#add_item_form").ajaxSubmit();
				}
				else
				{
					$("#add_item_form").submit();
				}
			}
		}
	}
});

function check_payment_type_giftcard()
{
	if ($("#payment_types").val() == "<?php echo $this->lang->line('sales_giftcard'); ?>")
	{
		$("#amount_tendered_label").html("<?php echo $this->lang->line('sales_giftcard_number'); ?>");
		$("#amount_tendered:enabled").val('').focus();
	}
	else
	{
		$("#amount_tendered_label").html("<?php echo $this->lang->line('sales_amount_tendered'); ?>");
		$("#amount_tendered:enabled").val('<?php echo to_currency_no_money($amount_due); ?>');
	}
}

</script>

<?php $this->load->view("partial/footer"); ?>
