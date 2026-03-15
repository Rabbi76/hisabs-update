<?php $this->load->view("partial/header"); ?>

<h2 class="text-center">Product Total Quantity</h2>

<?php
// var_dump($item);

// foreach ($item as $value) 
// {
//   echo $value->name;
// }
?>


<!-- 
<div id="table_holder">
    <table id="table"></table>
</div>
 -->

 <?php
 $mainArray = array();
    
 $query = $this->db->query("select * from items");
$i=0;
foreach ($query->result() as $row)
{
    
    $mainArray[$i]['name']=$row->name;
    $mainArray[$i]['id']=$row->item_id;
    $mainArray[$i]['totalQuantity']=0;
    $mainArray[$i]['sllQuantity']=0;
       // echo $row->name.',';
       // echo $row->name;
      //  echo $row->body;

        $item_id= $row->item_id;
        $this->db->select('*');
        $this->db->from('inventory');
        $this->db->where('trans_items', $item_id);
        
        $this->db->order_by('trans_date', 'desc');

        $test=$this->db->get();

        $array = $test->result_array();
        foreach($array as $ar)
        {
            if($ar['trans_inventory']>0)
            {
                $mainArray[$i]['totalQuantity'] +=$ar['trans_inventory'];
            }
            else
            {
                $mainArray[$i]['sllQuantity'] -=$ar['trans_inventory'];
            }
        }
        $i++;

        //echo '<pre>';
        //var_dump($mainArray);
        //echo '</pre>';
}
  // echo '<pre>';
  // var_dump($test_data);
  // echo '</pre>';
 //print_r($data);
 // print_r($headers);
 ?>
 

<div id="table_holder">
    <table id="table"></table>
</div>

<div id="report_summary">
    
        <div class="summary_row">Total Costing Amount : <?php echo to_currency($totalCost); ?></div>
    
</div>
<script type="text/javascript">
    $(document).ready(function()
    {
        <?php $this->load->view('partial/bootstrap_tables_locale'); ?>

        $('#table').bootstrapTable({
            columns: <?php echo $headers; ?>,
            pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
            striped: true,
            sortable: true,
            pageList: [15, 25, 50, 75, 100, 'ALL'],
            showExport: true,
            pagination: true,
            showColumns: true,
            showExport: true,
            data: <?php echo json_encode($data); ?>,
            iconSize: 'sm',
            paginationVAlign: 'bottom',
            escape: false,
        	search: true,
        });

    });
</script>

<?php $this->load->view("partial/footer"); ?>
