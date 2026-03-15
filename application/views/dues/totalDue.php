 <?php $this->load->view("partial/header"); ?>

<div style="text-align: center; font-size: 22px; font-weight: 400;">Detailed Reports of Customers Due Sales</div> 
 <div style="text-align: center; font-size: 16px;">Total Due : <?php echo $totalDue ; ?></div>
 <?php
// echo '<pre>';
// var_dump($report_data);
// echo '</pre>';
// $controller_name="items";
?>

<!--  <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal2">Add Bank Transaction</button>
 <button type="button" class="btn btn-info " data-toggle="modal" data-target="#myModal">Add Bank</button> --!>

 <!-- <button class='btn btn-info pull-right' data-toggle="modal" data-target="#myModal3">
     View Bank Info 
 </button>
  -->

<div id="table_holder">
    <table id="table"></table>
</div>

<script type="text/javascript">
    $(document).ready(function()
    {
        <?php $this->load->view('partial/bootstrap_tables_locale'); ?>

        $('#table').bootstrapTable({
            columns: <?php echo $headers; ?>,
            pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
            striped: true,
            sortName: 'id',
            sortable: true,
            pageList: [15, 25, 50, 75, 100, 200, 300, 400, 'ALL'],
            showExport: true,
            pagination: true,
            showColumns: true,
            showExport: true,
            data: <?php echo json_encode($banks_data); ?>,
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