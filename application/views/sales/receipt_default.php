<style media="print">
   @page {
      border:5px;
      margin:0px 0px 0px 20px;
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
<?php
// echo '<pre>';
// var_dump($customer_info);
// echo '</pre>';
// print_r($customer_info);
// echo '<pre>';
// var_dump($report_data);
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
?>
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
				<div id="sale_receipt" style='position: absolute; right: 20px; width: auto; padding: 3px; border:2px black solid; font-size:20px; font-weight:normal;'><?php echo $receipt_title; ?></div>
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
	</table>
 <div id="page-wrap" style="margin-top: 5px; max-width: 100%" >   
	<table id="items" style="margin:0px; table-layout: fixed; ">
	    <thead>
		<tr>
			
			
			<?php
			if($discount>0)
			{
			?>	
				<th style="width: 5%">#</th>
				<th style="width: 50%"><?php echo $this->lang->line('sales_item_name'); ?></th>
				<th style="width: 10%"><?php echo $this->lang->line('sales_quantity'); ?></th>
				<th style="width: 12%"><?php echo $this->lang->line('sales_price'); ?></th>	
				<!-- <th style="width: 11%"><?php echo $this->lang->line('sales_total'); ?></th> -->
				<th style="width: 11%"><?php echo $this->lang->line('sales_discount_par'); ?></th>
				<th style="width: 12%"><?php echo $this->lang->line('sales_total'); ?></th>
			<?php
			}
			else{
				?>
				<th style="width: 3%">#</th>
				<th style="width: 55%"><?php echo $this->lang->line('sales_item_name'); ?></th>
				<th style="width: 10%"><?php echo $this->lang->line('sales_quantity'); ?></th>
				<th style="width: 12%"><?php echo $this->lang->line('sales_price'); ?></th>
				<th colspan="2" style="width: 20%"><?php echo $this->lang->line('sales_total'); ?></th>
				<?php
			}
			?>
		</tr>
		</thead>
		<?php
		$sl=1;
		foreach($cart as $line=>$item)
		{
		?>
			<tr class="item-row" style="border-bottom: 1px solid;">
				<td style="padding:0px 5px; font-size: 13px;"><?php echo to_quantity_decimals($sl++); ?></td>
				<td class="item-name" style="padding:0px 5px; font-size: 13px;"><?php echo to_quantity_decimals($item['item_id']).'. '.$item['name']; ?></td>
				<td style="text-align:center; padding:0px 5px; font-size: 13px;"><?php echo to_quantity_decimals($item['quantity']); ?></td>
				<td style="text-align:center; padding:0px 5px; font-size: 13px;"><?php echo to_quantity_decimals($item['price']); ?></td>
				
				<?php
			if($discount>0)
			{
			?>
				<!-- <td style='text-align:center; padding:0px 5px; font-size: 13px;'><?php echo to_quantity_decimals($item['total']); ?></td> -->
				<td style="text-align:center; padding:0px 5px; font-size: 13px;"><?php echo to_quantity_decimals($item['discount']) ; ?></td>
				<td style='border-right: solid 1px; text-align:center; padding:0px 5px; font-size: 13px;'><?php echo to_quantity_decimals($item['total']); ?></td>
				<!-- <td style='border-right: solid 1px; text-align:center; padding:0px 5px; font-size: 13px;'><?php echo to_quantity_decimals($item['discounted_total']); ?></td> -->
			<?php
			}
			else
			{
			?>
				<td colspan="2" style='border-right: solid 1px; text-align:center; padding:0px 5px; font-size: 13px;'><?php echo to_quantity_decimals($item['total']); ?></td>
			<?php	
			}
			?>
				
			</tr>
        <!--
			<tr class="item-row">
				<td></td>
				<td class="item-name"><textarea cols="6"><?php echo $item['description']; ?></td>
				<td style='text-align:center;' colspan="4"><textarea cols="6"><?php echo $item['serialnumber']; ?></textarea></td>
			</tr>
        -->
		<?php
		}
		?>
		<tr>
			<td class="blank" colspan="6" align="center"><?php echo '&nbsp;'; ?></td>
		</tr>
		<tr>
			<td colspan="2" class="blank-bottom"> </td>
			<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left; " colspan="2"   class="total-line"><?php echo $this->lang->line('sales_sub_total'); ?></td>
			<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2" class="total-value"><?php echo to_currency($subtotal); ?></td>
		</tr>
        <?php
		if($discount>0)
		{
		?>
			<tr>
        		<td colspan="2" class="blank"> </td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left; " colspan="2" class="total-line">[-] <?php echo $this->lang->line('sales_discount'); ?></td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2" class="total-value"><?php echo to_currency($discount); ?></td>
			</tr>
		<?php
		}
		?>
		<?php
		foreach($taxes as $name=>$value)
		{
        if($value>0)
        {
		?>
			<tr>
				<td colspan="2" class="blank"> </td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"  class="total-line">[+] <?php echo $name; ?></td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2" class="total-value"><?php echo to_currency($value); ?></td>
			</tr>
		<?php
        }
		}
		?>
        <?php
		if($transport_cost>0)
		{
		?>
			<tr>
        		<td colspan="2" class="blank"> </td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"  class="total-line">[+] <?php echo $this->lang->line('sales_transport_cost'); ?></td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2" class="total-value"><?php echo to_currency($transport_cost); ?></td>
			</tr>
		<?php
		}
		?>
		<tr>
			<td colspan="2" class="blank"> </td>
			<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"  class="total-line"><?php echo $this->lang->line('sales_total'); ?></td>
			<td style="padding: 0px 0px 0px 15px; font-size: 13px; font-weight: bold; text-align: left;" colspan="2" class="total-value" style="font-weight: bold"><?php echo to_currency($total); ?></td>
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
        		<td colspan="2" class="blank"> </td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"   class="total-line">[-] <?php echo $splitpayment[0]; ?></td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2" class="total-value"><?php echo to_currency($payment['payment_amount']); ?> </td>
			</tr>
		<?php
		}
		if($amount_change!=0)
		{
			if($amount_change<0){
		?>
		<tr>
        	<td colspan="2" class="blank"> 
        	</td>
			<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"  class="total-line"><?php echo $this->lang->line('sales_bill_due'); ?></td>
        	<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left; font-weight: bold" colspan="2" class="total-value"><?php echo to_currency($amount_change*-1); ?> </td>
		</tr>
		<?php
			}
			else{
				?>
			<tr>
				<td colspan="2" class="blank"> 
				</td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left;" colspan="2"  class="total-line"><?php echo $this->lang->line('sales_change_due'); ?> </td>
				<td style="padding: 0px 0px 0px 15px; font-size: 13px; text-align: left; font-weight: bold" colspan="2" class="total-value"><?php echo to_currency($amount_change); ?> </td>
			</tr>
			<?php
			}
		}
		?>
	</table>
        <p style="font-size:13px; padding:0px; text-align: left;"><?php echo  $this->lang->line('In_Word').': '.convert_number_to_words($total).' Taka Only';?></p>
        <div id="block2">
       	<div id="company-title" rows="5" cols="60">
        <?php
             if($delivery_man){
        	?>
            <h5 style="border: none; text-align:left; margin: 0px;"><?php echo 'Delivery Man : ' . $delivery_man; ?>
		  	</h5>
            <?php
        }
        if($comment){
        	?>
            <h5 style="border: none; text-align:left; width: 50%;  margin:0px;"><?php echo $this->lang->line('sales_comment'). ': ' . (empty($comment) ? $this->config->item('invoice_default_comments') : $comment); ?>
		  	</h5>
            <?php
        }
		?>
		<?php
        $due=$amount_change*-1;
        ?>
        </div>
        <?php
        if($customer_total)
        {
        if(strpos($_SERVER['REQUEST_URI'], 'complete') !== false)
        {
         ?>
        <table  id="meta" style="position: absolute; right: 45px ; margin-top:2px; font-size:13px; width: fit-content;">
            
            <tr>
                <td class="meta-head"><?php echo $this->lang->line('sales_previous_due'); ?>  </td>
                <td><?php echo to_currency($customer_total); ?></td>
            </tr>
            <tr>
                <td class="meta-head"><b><?php echo $this->lang->line('sales_net_payable'); ?></b></td>
                <td><b><?php echo to_currency($customer_total+$due); ?></b></td>
            </tr>
        </table>
        <?php
        }
        else{ 
        ?>
            <table  id="meta" style="position: absolute; right: 45px ; margin-top:2px; font-size:13px; width: fit-content;">
          
            <tr>
                <td class="meta-head"><b><?php echo $this->lang->line('sales_net_payable'); ?></b></td>
                <td><b><?php echo to_currency($customer_total); ?></b></td>
            </tr>
        </table>
        <?php
        }
        }
		?>
	</div>

        </div>
       
	
	<div id="barcode" style="position: inherit; padding:40px 0px ; bottom: 10px;  text-align: center; right:10px">
        <table id="receipt_items"  style=" margin: 0px ">
            	<tr>
			<td class="blank" colspan="2" align="center"><?php echo '&nbsp;'; ?></td>
		</tr>
        		<tr style="border-top:2px solid #000000;">
        <td style="text-align:left;">
        </td>
        <td style="text-align:right; ">
		<?php echo $this->lang->line('sales_salesman_signature'); ?>
        </td>
        	</tr>
        </table>
		<?php echo nl2br($this->config->item('return_policy')); ?>
	</br>*** Powered by hisabs.com ***
	</div>
 </div>
        </div>