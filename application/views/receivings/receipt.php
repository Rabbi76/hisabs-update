<?php $this->load->view("partial/header"); ?>
<style media="print">
   @page {
      border:5px;
      margin: 5px 20px 0px 20px;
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
</style>

<?php
// echo '<pre>';
// var_dump($receiving_info['comment']);
// echo '</pre>';

function convert_number_to_words($number) {

    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = array(
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Fourty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        1000000             => 'Million',
        1000000000          => 'Billion',
        1000000000000       => 'Trillion',
        1000000000000000    => 'Quadrillion',
        1000000000000000000 => 'Quintillion'
    );

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convert_number_to_words($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convert_number_to_words($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}

if (isset($error_message))
{
	echo "<div class='alert alert-dismissible alert-danger'>".$error_message."</div>";
	exit;
}
?>

<?php $this->load->view('partial/print_receipt', array('print_after_sale', $print_after_sale, 'selected_printer'=>'receipt_printer')); ?>

<div class="print_hide" id="control_buttons" style="text-align:right">
	<a href="javascript:printdoc();"><div class="btn btn-info btn-sm", id="show_print_button"><?php echo '<span class="glyphicon glyphicon-print">&nbsp</span>' . $this->lang->line('common_print'); ?></div></a>
	<?php echo anchor("receivings", '<span class="glyphicon glyphicon-save">&nbsp</span>' . $this->lang->line('receivings_register'), array('class'=>'btn btn-info btn-sm', 'id'=>'show_sales_button')); ?>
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
				<div id="company_address"><?php echo nl2br($this->config->item('address')); ?></div>
				<div ><?php echo $this->config->item('phone'); ?></div>
				<div id="company_phone"><?php echo $this->config->item('email'); ?></div>
			</th>
			
			<th style="width: 10%;">
				<div id="sale_receipt" style='position: absolute; right: 20px; width: auto; padding: 3px; border:2px black solid; font-size:20px; font-weight:normal;'><?php echo $receipt_title; ?></div>
			</th>
		</tr>
	</table>
		<table id="receipt_items" class="table table-bordered" style="font-size:13px; margin:0px;" >
		<tr>
			<th style="width: 40%; padding: 0px 8px; font-weight:normal;"><?php echo $this->lang->line('receivings_id').": ".$receiving_id; ?></th>
			<th style="width: 60%; padding: 0px 8px; font-weight:normal; text-align: right;" >
				<div id="sale_time">Date & Time : <?php echo $transaction_time ?></div>
			</th>
		</tr>
		<tr>
			<th colspan="2" style="padding: 0px 8px;">
				<?php
				if(!empty($supplier))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('suppliers_supplier').": ".$supplier; ?></div>
				<?php
				}
				?>
			</th>
		</tr>
        <tr>
			<th colspan="2" style="padding: 0px 8px; font-weight:normal;">
				<?php
				if(!empty($supplier_phone))
				{
				?>
					<div ><?php echo "Phone : ".$supplier_phone; ?></div>
				<?php
				}
				?>
			</th>
		</tr>
		<tr>
			<th  colspan="2" style="padding: 0px 8px; font-weight:normal;">
				<?php
				if(!empty($supplier_address))
				{
				?>
					<div id="customer"><?php echo "Address : ".$supplier_address; ?></div>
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
					<div id="customer"><?php echo "Employee : ".$employee; ?></div>
				<?php
				}
				?>
			</th>
		
		</tr>
	</table>

	<table id="receipt_items">
	     <thead>
		<tr>
			<th style="width:40%;"><?php echo $this->lang->line('items_item'); ?></th>
			<th style="width:20%;"><?php echo $this->lang->line('common_price'); ?></th>
			<th style="width:20%;"><?php echo $this->lang->line('sales_quantity'); ?></th>
			<th style="width:15%;text-align:right;"><?php echo $this->lang->line('sales_total'); ?></th>
		</tr>
         </thead>
		<?php
		foreach(array_reverse($cart, true) as $line=>$item)
		{
		?>
			<tr style="border-top: 1px solid;">
				<td><?php echo $item['item_id'].'.'.$item['name']; ?></td>
				<td><?php echo to_currency($item['price']); ?></td>
				<td><?php echo to_quantity_decimals($item['quantity']) . " " . ($show_stock_locations ? " [" . $item['stock_name'] . "]" : ""); 
				?>&nbsp;&nbsp;&nbsp;x <?php echo $item['receiving_quantity'] != 0 ? to_quantity_decimals($item['receiving_quantity']) : 1; ?></td>
				<td><div class="total-value"><?php echo to_currency($item['total']); ?></div></td>
			</tr>
			<tr>
				<td ><?php echo $item['serialnumber']; ?></td>
			</tr>
			<?php
			if ($item['discount'] > 0 )
			{
			?>
				<tr>
					<td colspan="3" style="font-weight: bold;"> <?php echo number_format($item['discount'], 0) . " " . $this->lang->line("sales_discount_included")?> </td>
				</tr>
			<?php
			}
			?>
		<?php
		}
		?>	
		<tr>
			<td colspan="3" style='text-align:right;border-top:2px solid #000000;'><?php echo $this->lang->line('sales_total'); ?></td>
			<td style='border-top:2px solid #000000;'><div class="total-value"><?php echo to_currency($total); ?></div></td>
		</tr>
		<?php

			if($trans_cost>0)
			{ ?>
				<tr>
					<td colspan="3" style='text-align:right;'>Transport Cost</td>
					<td ><div class="total-value"><?php echo to_currency($trans_cost); ?></div></td>
				</tr>
				<tr>
					<td colspan="3" style='text-align:right;border-top:2px solid #000000;'><b>TOTAL</b></td>
					<td style='border-top:2px solid #000000;'><div class="total-value"><b><?php echo to_currency($total+$trans_cost); ?></b></div></td>
				</tr>
		<?php
			}
		?>
		<!-- <?php 
		if($mode!='requisition')
		{
		?>
			<tr>
				<td colspan="3" style='text-align:right;'><?php echo $this->lang->line('sales_payment'); ?></td>
				<td><div class="total-value"><?php echo $payment_type; ?></div></td>
			</tr>

			<?php if(isset($amount_change))
			{
			?>
				<tr>
					<td colspan="3" style='text-align:right;'><?php echo $this->lang->line('sales_amount_tendered'); ?></td>
					<td><div class="total-value"><?php echo to_currency($amount_tendered); ?></div></td>
				</tr>

				<tr>
					<td colspan="3" style='text-align:right;'><?php echo $this->lang->line('sales_change_due'); ?></td>
					<td><div class="total-value"><?php echo $amount_change; ?></div></td>
				</tr>
			<?php
			}
			?>
		<?php 
		}
		?> -->
	</table>
	<p style="font-size:13px; padding:0px; text-align: left;"><?php echo 'In Word : '.convert_number_to_words($total+$trans_cost).' Taka Only';?></p>
	<?php
	echo $comments;
	if($comment){
		?>
		<h5 style="border: none; text-align:left;  margin:0px;"><?php echo $this->lang->line('sales_comments'). ': ' . (empty($comment) ? $this->config->item('invoice_default_comments') : $comment); ?>
		  </h5>
		<?php
	}
	if($receiving_info['comment']){
		?>
		<h5 style="border: none; text-align:left;  margin:0px;"><?php echo $this->lang->line('sales_comments'). ': ' . $receiving_info['comment']; ?>
		  </h5>
		<?php
	}
	?>
	<div id="barcode" style="position: inherit; padding:40px 0px ; bottom: 10px;  text-align: center; right:10px">
        <table id="receipt_items"  style=" margin: 0px ">
            	<tr>
			<td class="blank" colspan="2" align="center"><?php echo '&nbsp;'; ?></td>
		</tr>
        		<tr style="border-top:2px solid #000000;">
        <td style="text-align:left;">
        </td>
        <td style="text-align:right; ">
        salesman Signature
        </td>
        	</tr>
        </table>
		<?php echo nl2br($this->config->item('return_policy')); ?>
	</br>*** Powered by baanik.com ***
</div>

<?php $this->load->view("partial/footer"); ?>
