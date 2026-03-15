 <?php $this->load->view("partial/header"); ?>

 <u><h2 class="text-center">View Daily Cash Flow</h2> </u>
 <?php
// echo '<pre>';
// var_dump($final);
// echo '</pre>';
/*


$array[0] = array('key_a' => 'z', 'key_b' => 'c','key_c' => '3');
$array[1] = array('key_a' => 'x', 'key_b' => 'b','key_c' => '2');
$array[2] = array('key_a' => 'y', 'key_b' => 'a','key_c' => '1');

echo '<pre>';
var_dump($array);
echo '</pre>';*/

// function build_sorter($key) {
//     return function ($a, $b) use ($key) {
//         return strnatcmp($a[$key], $b[$key]);
//     };
// }

// usort($final, build_sorter('date'));
// $final[] = $this->xss_clean(array(
//              'type' => 'Total',
//              'debit' => $total_exp,
//              'credit' => $total_income,
//              'balance' => $total_income-$total_exp
//              ));
// echo '<pre>';
// var_dump($array);
// echo '</pre>';


// foreach ($array as $item) {
//     echo $item['key_a'] . ', ' . $item['key_b'] . "\n";
// }
?>

<script type="text/javascript">
    $(document).ready(function()
{
    $("#daterangepicker").on('apply.daterangepicker', function(ev, picker) {
        window.location = ['expenses/dailyCashFlow', start_date, end_date].join("/");
    });
});
</script>

<!-- <div id="toolbar">
    <div class="pull-left " role="toolbar"> -->
<?php echo form_open($controller_name."/dailyCashFlow", array( 'enctype'=>'multipart/form-data', 'class'=>'form-horizontal')); ?>
    <div class="form-group form-group-sm">
       <!--  <?php echo form_label($this->lang->line('reports_date_range'), 'report_date_range_label', array('class'=>'control-label col-xs-3 required')); ?> -->
        <div class="col-xs-2">
                <?php echo form_input(array('name'=>'daterangepicker', 'class'=>'form-control input-sm', 'id'=>'daterangepicker')); ?>

        </div>
        <div class="col-xs-4">
               <?php 
    echo form_button(array(
            'name'=>'generate_report',
            'id'=>'generate_report',
            'content'=>'Submit',
            'class'=>'btn btn-primary btn-sm')
    );
    ?>
        </div>

    </div>
<!--      </div>
      </div> -->
    
<?php echo form_close(); ?>

<div id="table_holder">
	<table id="table"></table>
</div>
    <div class="text-center">
        <h3>Total Balance between <?php echo $start.' To '.$end.' is <b>'.to_currency($balance).'</b>'; ?></h3>
    </div>

<script type="text/javascript">
    $(document).ready(function()
    {
        <?php $this->load->view('partial/daterangepicker'); ?>

        $("#generate_report").click(function()
        {
            window.location = ['expenses/dailyCashFlow', start_date, end_date].join("/");
        });


        <?php $this->load->view('partial/bootstrap_tables_locale'); ?>

        $('#table').bootstrapTable({
            columns: <?php echo $headers; ?>,
            pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
            striped: true,
           // sortName: 'count',
            sortable: false,
            pageList: [15, 25, 50, 75, 100, 'ALL'],
            showExport: true,
            pagination: true,
            showColumns: true,
            showExport: true,
            data: <?php echo json_encode($final); ?>,
            iconSize: 'sm',
            paginationVAlign: 'bottom',
            escape: false,
            search: true,
            onPostBody: function() {
                dialog_support.init("a.modal-dlg");
            },
            

        });

    });
</script>


<?php $this->load->view("partial/footer"); ?>