<?php
// echo '<pre>';
// var_dump($cart);
// echo '</pre>';
// echo '<pre>';
// var_dump($customer_total);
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

<div id="receipt_wrapper" style="width:100%;">
	<div id="receipt_header" style="text-align:center;">
		
		<div id="company_name" style="font-size:150%; font-weight:bold;"><?php echo $this->config->item('company'); ?></div>
				<div id="company_address"><?php echo nl2br($shop_address); ?></div>
				<div ><?php echo $this->config->item('phone'); ?></div>
				<div id="company_phone"><?php echo $this->config->item('email'); ?></div>
		<br>
		<div id="sale_receipt"><?php echo $receipt_title; ?></div>
		<div id="sale_time"><?php echo $transaction_time ?></div>
	</div>
	
	<br>

	<div id="receipt_general_info" style="text-align:left;">
		<?php
		if(isset($customer))
		{
		?>
			<div id="customer"><?php echo $this->lang->line('customers_customer').": ".$customer; ?></div>
		<?php
		}
		?>
		<?php
				if(!empty($phone_number))
				{
				?>
					<div ><?php echo $this->lang->line('common_phone_number').": ".$phone_number; ?></div>
				<?php
				}
				?>
<?php
				if(!empty($customer_address))
				{
				?>
					<div id="customer"><?php echo $this->lang->line('common_address_1').": ".$customer_address; ?></div>
				<?php
				}
				?>
		<div id="sale_id"><?php echo $this->lang->line('sales_id').": ".$sale_id; ?></div>
		<div id="employee"><?php echo $this->lang->line('employees_employee').": ".$employee; ?></div>
	</div>
	
	<br>

	<table id="receipt_items" style="text-align:left;width:100%;">
		<tr>
			<th style="width:40%;"><?php echo $this->lang->line('sales_description_abbrv'); ?></th>
			<th style="width:20%;"><?php echo $this->lang->line('sales_price'); ?></th>
			<th style="width:20%;"><?php echo $this->lang->line('sales_quantity'); ?></th>
			<th style="width:20%;text-align:right;"><?php echo $this->lang->line('sales_total'); ?></th>
		</tr>
        <?php
		foreach(array_reverse($cart, true) as $line=>$item)
		{
		?>
			<tr>
				<td><?php echo ucfirst(to_quantity_decimals($item['item_id']).'. '.$item['name']); ?>
				<?php
				if ($item['discount'] > 0)
				{
				?>
				<?php echo ' ('.to_quantity_decimals($item['discount'], 0) . " " . $this->lang->line("sales_discount_included").' )'?></td>
						
				<?php
				}
				?>
				</td>
				<td><?php echo to_currency($item['price']); ?></td>
				<td><?php echo to_quantity_decimals($item['quantity']); ?></td>
				<td style="text-align:right;"><?php echo to_currency($item[($this->config->item('receipt_show_total_discount') ? 'total' : 'discounted_total')]); ?></td>
			</tr>
		
			
		<?php
		}
		?>
	
        <td colspan="3" style="text-align:right;border-top:2px solid #000000;"><?php echo $this->lang->line('sales_sub_total'); ?></td>
		<td style="text-align:right;border-top:2px solid #000000;"><?php echo to_currency($subtotal); ?></td>
        <?php
		if($discount>0)
		{
		?>
			<tr>
				<td  colspan="3" style="text-align:right;">[-] <?php echo $this->lang->line('sales_discount'); ?></td>
				<td   style="text-align:right;" ><?php echo to_currency($discount); ?></td>
			</tr>
		<?php
		}
		?>
		<?php
		if ($this->config->item('receipt_show_taxes'))
		{
		?> 
			<?php
			foreach($taxes as $name=>$value)
			{
                if($value>0){
			?>
				<tr>
					<td colspan="3" style="text-align:right;">[+] <?php echo $name; ?>:</td>
					<td style="text-align:right;"><?php echo to_currency($value); ?></td>
				</tr>
            <?php
                }
			}
			?>
		<?php
        }
		?>
         <?php
		if($transport_cost>0)
		{
		?>
			<tr>
				<td  colspan="3"  style="text-align:right;">[+] <?php echo $this->lang->line('sales_transport_cost'); ?></td>
				<td  style="text-align:right;"><?php echo to_currency($transport_cost); ?></td>
			</tr>
		<?php
		}
		?>
		<tr>
		</tr>
		
		
		<tr>
			<td colspan="3" style="border-top: 2px solid black; font-weight: bold; text-align:right;"><?php echo $this->lang->line('sales_total'); ?></td>
			<td style="border-top: 2px solid black; font-weight: bold; text-align:right"><?php echo to_currency($total); ?></td>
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
				<td colspan="3" style="text-align:right;">[-] <?php echo $splitpayment[0]; ?> </td>
				<td style="text-align:right;"><?php echo to_currency( $payment['payment_amount'] ); ?></td>
			</tr>
		<?php
		}
		?>

		<?php 
		if (isset($cur_giftcard_value) && $show_giftcard_remainder)
		{
		?>
		<tr>
			<td colspan="3" style="text-align:right;"><?php echo $this->lang->line('sales_giftcard_balance'); ?></td>
			<td style="text-align:right"><?php echo to_currency($cur_giftcard_value); ?></td>
		</tr>
		<?php 
		}
		?>
		<tr>
			<td colspan="3" style="text-align:right; font-weight: bold;"> <?php echo $this->lang->line($amount_change >= 0 ? ($only_sale_check ? 'sales_check_balance' : 'sales_change_due') : 'sales_amount_due') ; ?> </td>
			<td style="text-align:right; font-weight: bold;"><?php echo to_currency($amount_change* -1); ?></td>
		</tr>

	</table>
    <p style="font-size:13px; padding:0px; text-align: left;"><?php echo $this->lang->line('In_Word').': '.convert_number_to_words($total).' Taka Only';?></p>
    <?php
     if($comments){
        ?>
        <h5 style="border: none; text-align:left;  margin:0px;"><?php echo $this->lang->line('sales_comment'). ': ' . (empty($comments) ? $this->config->item('invoice_default_comments') : $comments); ?>
          </h5>
        <?php
    }
    ?>
    <br>
	<div id="sale_return_policy" style="text-align:center">
		<?php echo nl2br($this->config->item('return_policy')); ?>
	</div>

</div>