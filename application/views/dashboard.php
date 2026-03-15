<?php $this->load->view("partial/header"); 
?>
<div class="row">

		<?php

	$todaySdate=date("Y-m-d 0:0:0" );
	$todayEdate=date("Y-m-d 23:59:59");
	$this->db->select('*'); 
	$this->db->from('sales AS A');
	$this->db->join('sales_items AS B', 'B.sale_id = A.sale_id', 'left');  
	//$this->db->join('sales_items_taxes AS C', 'C.sale_id = A.sale_id', 'left');
	 
	$this->db->where('A.sale_time >=', $todaySdate);
	$this->db->where('A.sale_time <=', $todayEdate);
	$Todaysales = $this->db->get()->result_array();
	    
	
	$todaySale=0;
	$tax=0;
	$sale=0;
	 foreach($Todaysales as $d)
	 {

	 	//$tax=(($d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100)))*$d['percent'])/100;
	 	$sale=$d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100));
	 	$todaySale=$todaySale+$sale;

	 }

     

     $startDateDaily=date("Y-m-d" );
	 $endDateDaily=date("Y-m-d");

	$todaySdate=date("Y-m-d 0:0:0" , strtotime( '-1 days' ));
	$todayEdate=date("Y-m-d 23:59:59" , strtotime( '-1 days' ));
	$this->db->select('*'); 
	$this->db->from('sales AS A');
	$this->db->join('sales_items AS B', 'B.sale_id = A.sale_id', 'left');   
	// $this->db->join('sales_items_taxes AS C', 'C.sale_id = A.sale_id', 'left'); 
	// $this->db->where('C.item_id=B.item_id');
	$this->db->where('A.sale_time >=', $todaySdate);
	$this->db->where('A.sale_time <=', $todayEdate);
	$yesterSale = $this->db->get()->result_array(); 

	$yesterdaySale= 0;     
	$tax=0;
	$sale=0;
	 foreach($yesterSale as $d)
	 {
	 	//$tax=(($d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100)))*$d['percent'])/100;
	 	$sale=$d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100));
	 	$yesterdaySale=$yesterdaySale+$sale;
	 	
	 }

	 $startDateYesterday=date("Y-m-d" , strtotime( '-1 days' ));
	 $endDateYesterday=date("Y-m-d" , strtotime( '-1 days' ));

	$today = time();
	$wday = date('w', $today);   
	$weekSDate = date('Y-m-d', $today - ($wday + 1)*86400);
	$weekEDate = date('Y-m-d', $today - ($wday - 5)*86400);

	$this->db->select('*'); 
	$this->db->from('sales AS A');
	$this->db->join('sales_items AS B', 'B.sale_id = A.sale_id', 'left');   
	// $this->db->join('sales_items_taxes AS C', 'C.sale_id = A.sale_id', 'left'); 
	// $this->db->where('C.item_id=B.item_id');
	$this->db->where('A.sale_time >=', $weekSDate);
	$this->db->where('A.sale_time <=', $weekEDate);
	$weeklySale = $this->db->get()->result_array();      
	
	$weekSale=0;
	$tax=0;
	$sale=0;
	 foreach($weeklySale as $d)
	 {
	 	
	 	// echo $d['sale_id'].'+'.$d['payment_amount'].'</br>';
	 	//$tax=(($d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100)))*$d['percent'])/100;
	 	$sale=$d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100));
	 	$weekSale=$weekSale+$sale;
	 	
	 }

   

     $startDateWeekly = date('Y-m-d', $today - ($wday + 1)*86400);
	 $endDateWeekly = date('Y-m-d', $today - ($wday - 5)*86400);

?>


<?php

	$monthSdate=date("Y-m-1 0:0:0");
	$monthEdate=date("Y-m-t 23:59:59");
	$this->db->select('*'); 
	$this->db->from('sales AS A');
	$this->db->join('sales_items AS B', 'B.sale_id = A.sale_id', 'left');
	// $this->db->join('sales_items_taxes AS C', 'C.sale_id = A.sale_id', 'left'); 
	// $this->db->where('C.item_id=B.item_id');    
	$this->db->where('A.sale_time >=', $monthSdate);
	$this->db->where('A.sale_time <=', $monthEdate);
	$MonthlySale = $this->db->get()->result_array();      
	
	$MonthSale=0;
	$tax=0;
	$sale=0;
	 foreach($MonthlySale as $d)
	 {
	 	//$tax=(($d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100)))*$d['percent'])/100;
	 	$sale=$d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100));
	 	$MonthSale=$MonthSale+$sale;
	 }


    // echo 'TK  :'.number_format($MonthSale,"2");
     $startDateMonth = date("Y-m-1");
     $endDateMonth = date("Y-m-t");
?>	

<div class="row ">
	<div class="col-lg-12">

		<div class="col-lg-3" >
			<div id="box-dashborad">
			<h3><?php echo to_currency($todaySale); ?></h3>
			<p style="font-size: 13px; "><?php echo $this->lang->line("module_today") ?></p>

			<a  id="bottom-dashborad-bottom" href="<?php echo base_url().'reports/detailed_sales/'.$startDateDaily.'/'.$endDateDaily.'/all/all'; ?>"> 
				<?php echo $this->lang->line("module_details") ?> 
			</a>
			</div>
		</div>

		<div class="col-lg-3" >
			<div id="box-dashborad">
			<h3><?php echo to_currency($yesterdaySale); ?></h3>
			<p style="font-size: 13px; "><?php echo $this->lang->line("module_yesterday") ?></p>
			
			<a  id="bottom-dashborad-bottom" href="<?php echo base_url().'reports/detailed_sales/'.$startDateYesterday.'/'.$endDateYesterday.'/all/all'; ?>"> 
				<?php echo $this->lang->line("module_details") ?> 
			</a>
			</div>
		</div>

		<div class="col-lg-3" >
			<div id="box-dashborad">
			<h3><?php echo to_currency($weekSale); ?></h3>
			<p style="font-size: 13px; "><?php echo $this->lang->line("module_weekly") ?></p>
			
			<a  id="bottom-dashborad-bottom" href="<?php echo base_url().'reports/detailed_sales/'.$startDateWeekly.'/'.$endDateWeekly.'/all/all'; ?>"> 
				<?php echo $this->lang->line("module_details") ?> 
			</a>
			</div>
		</div>

		<div class="col-lg-3" >
			<div id="box-dashborad">
			<h3><?php echo to_currency($MonthSale); ?></h3>
			<p style="font-size: 13px; "><?php echo $this->lang->line("module_monthly") ?></p>
			
			<a  id="bottom-dashborad-bottom" href="<?php echo base_url().'reports/detailed_sales/'.$startDateMonth.'/'.$endDateMonth.'/all/all'; ?>"> 
				<?php echo $this->lang->line("module_details") ?> 
			</a>
			</div>
		</div>
	</div>
</div>
<div class="row well" style="margin: 20; padding:20px;">

<div class="center-block" id="box-chart"><?php echo $this->lang->line("module_last30") ?>
</div>

<?php 

	$todaySdate = date("Y-m-d " );

    $todayEdate = date("Y-m-d 23:59:59 ");

   for ($i=1; $i<=30 ; $i++) 

   {
   
	$this->db->select('*'); 

	$this->db->from('sales AS A');

	$this->db->join('sales_items AS B', 'B.sale_id = A.sale_id', 'left');  

	//$this->db->join('sales_payments AS B', 'B.sale_id = A.sale_id', 'left');  

	$this->db->where('A.sale_time >=', $todaySdate);

	$this->db->where('A.sale_time <=', $todayEdate);

	$Todaysales = $this->db->get()->result_array();      

	$todaySale=0;


	 foreach($Todaysales as $d)

	 {  

	     $x = date("Y-m-d", strtotime($d['sale_time']));
	     $sale=$d['quantity_purchased']*($d['item_unit_price']-($d['discount_percent']*$d['item_unit_price']/100));

	     if(isset($data[$x]))
	     	
         $data[$x] += $sale;

         else

         $data[$x] = $sale;

	     

	 }

     $todaySdate= date('Y-m-d', strtotime("$todaySdate -1 day"));

     $todayEdate= date('Y-m-d 23:59:59', strtotime("$todayEdate -1 day")); 

     }


     
     $new_array = [];
     
     foreach ($data as $key => $value) {
     $new_array[] = [
        'cols' => $key,
        'rows' => $value,
     ];
     }
      
     
     $encoded_data = json_encode($new_array);



?>

<script src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
	google.charts.load('current', {
  callback: drawChart,
  packages: ['corechart']
});

function drawChart() {

  var jsonData = <?php echo $encoded_data;?>;

  
  var data = new google.visualization.DataTable();
  data.addColumn('string', 'x');
  data.addColumn('number', 'BDT');

  jsonData.forEach(function (row) {
    data.addRow([
      row.cols,
      parseFloat(row.rows)
    ]);
  });

  var options = {
    title: ' ',
    width: 'auto',
    height: 500,
    colors: ['#ffb850'],
    chartArea: {
      left: 140
    }
  };

  var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
  chart.draw(data, options);
}

</script>


<div id="chart_div" style="text-align: center;"></div>
	
</div>

</div>

<?php $this->load->view("partial/footer"); ?>