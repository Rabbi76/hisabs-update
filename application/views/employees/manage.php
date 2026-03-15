 <?php $this->load->view("partial/header"); ?>

 <?php
// echo '<pre>';
// var_dump($exp_data);
// echo '</pre>';
//echo $controller_name;
?>

<div class="col-md-12 padding-0">
    <div class="col-md-4 padding-0">
        <h2 id="name-sty"><?php echo $controller_name; ?> </h2> 
    </div>
    <div  class="col-md-8 padding-0">
        <button class='btn add-btn pull-right modal-dlg' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url($controller_name."/view"); ?>'
            title='<?php echo $this->lang->line($controller_name. '_new'); ?>'>
        <span class="glyphicon glyphicon-user">&nbsp</span><?php echo $this->lang->line($controller_name. '_new'); ?>
    </button>
  </div>
</div>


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
            data: <?php echo json_encode($employees_data); ?>,
            iconSize: 'sm',
            paginationVAlign: 'bottom',
            escape: false,
            search: true,
            onPostBody: function() {
                dialog_support.init("a.modal-dlg");
            },
            

        });

        table_support.init({
        resource: '<?php echo site_url($controller_name);?>',
        headers: <?php echo $headers; ?>,
        pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
        uniqueId: 'people.person_id',
        enableActions: function()
        {
            var email_disabled = $("td input:checkbox:checked").parents("tr").find("td a[href^='mailto:']").length == 0;
            $("#email").prop('disabled', email_disabled);
        }
    });


    });
</script>

    

<?php $this->load->view("partial/footer"); ?>