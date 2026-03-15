 <?php $this->load->view("partial/header"); ?>

<!-- <div id="page_title"><?php echo $title ?></div> -->
 <?php
// echo '<pre>';
// var_dump($bank_info);
// echo '</pre>';

?>

<!-- <?php
    if($Exp_type==0)
    { ?>
        <div id="page_title" class="text-center">List of Transaction</div>
<?php
    }
    else
    { ?>
       <div id="page_title" class="text-center">List of Expenses of <?php echo $Exp_type; ?></div> 
<?php
    }
?> -->
<div id="page_title" class="text-center">List of Transaction of <?php echo $bank_info['bank_name']; ?></div>
 <div id="page_subtitle">Account No #<?php echo $bank_info['account_number']; ?></div>
 <div id="page_subtitle"><u>Branch Name: <?php echo $bank_info['branch_name']; ?></u></div>

 <div id="page_subtitle"><h3>Current Balance : <?php echo to_currency($balance); ?></h3></div>


<div id="table_holder">
	<table id="table"></table>
</div>

<!-- <div id="page_subtitle">Total Bill: <?php echo $total_exp; ?></div> -->
<script type="text/javascript">
    $(document).ready(function()
    {
        <?php $this->load->view('partial/bootstrap_tables_locale'); ?>

        $('#table').bootstrapTable({
            columns: <?php echo $headers; ?>,
            pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
            striped: true,
            sortName: 'id',
            sortable: false,
            pageList: [15, 25, 50, 75, 100, 'ALL'],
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