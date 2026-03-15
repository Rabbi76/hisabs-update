 <?php $this->load->view("partial/header"); ?>

<!-- <div id="page_title"><?php echo $title ?></div> -->
<?php
// echo '<pre>';
// var_dump($sup_data);
// echo '</pre>';

?>
<div class="col-md-12 padding-0">
    <div class="col-md-8 padding-0">
		<h2 id="name-sty">Company Name : <?php echo $person_info->company_name; ?> </h2> 
		<h4>Supplier Name : <?php echo $person_info->first_name.' '.$person_info->last_name; ?><h4>
		
		<h4>Address : <?php echo $person_info->address_1; ?></h4>
		<h4>Phone Number : <?php echo $person_info->phone_number; ?></h4>
		<h4>Email : <?php echo $person_info->email; ?></h4>
    </div>
    <div  class="col-md-4 padding-0">
            <button style="margin-left:10px;" type="button" class="btn add-btn pull-right" data-toggle="modal" data-target="#myModal"><span class="glyphicon glyphicon-usd">&nbspGive Payment</button>
        	<button type="button" class="btn add-btn pull-right" data-toggle="modal" data-target="#myModal2"><span class="glyphicon glyphicon-circle-arrow-up">&nbspExcel Import</button>

    </button>
    
    </br></br></br>
    	<b><u><h2 class="text-center">Balance : </u><?php echo $balance; ?></h2></b>
  </div>

</div>


<!-- <div id="page_subtitle"><?php echo $person_info->company_name; ?></div> -->


<div id="table_holder">
	<table id="table"></table>
</div>

<!-- <div id="report_summary">
	<h2 class="text-center">Total Due : <?php echo $totalDue ; ?></h2>
	<?php
	foreach($overall_summary_data as $name=>$value)
	{
	?>
		<div class="summary_row"><?php echo $this->lang->line('reports_'.$name). ': '.to_currency($value); ?></div>
	<?php
	}
	?>
</div> -->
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
            data: <?php echo json_encode($sup_data); ?>,
            iconSize: 'sm',
            paginationVAlign: 'bottom',
            escape: false,
            search: true

        });

    });
</script>


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Payment</h4>

            </div>
            <?php echo form_open("suppliers/addPayment", array('id'=>'sales_edit_form', 'class'=>'form-horizontal')); ?>
            	<input type="hidden" name="person_id" value="<?php echo $person_info->person_id; ?>">

            <div class="modal-body">
        
            	
        <div class="row">
			<?php echo form_label(' Add New Payment ', 'customer', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-4'>
				<div class="input-group input-group-sm">
						<input type="number" step="any" name="sup_acc_balance" placeholder="Ammount" class="form-control input-lg" required>
						<?php //echo form_input(array('name'=>'sup_acc_balance', 'class'=>'form-control input-sm', 'placeholder' => 'Ammount'));?>
					</div>
			</div>

			<div class='col-xs-4'>
				<?php echo form_dropdown('payment_type', $payment_options, $row->payment_type, array('name'=>'payment_type', 'class'=>'form-control input-sm')); ?>
			</div>
		</div>
			<div class="row" style="padding-top: 10px">
				<?php echo form_label(' Comment ', 'Comment', array('class'=>'control-label col-xs-3')); ?>
				<div class='col-xs-6'>
					<textarea name="comment" cols="57" rows="5"></textarea>
				</div>
			</div>
		
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm  add-btn pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</button>
               <!--  <div class='btn btn-sm btn-success pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</div> -->
                <!-- <a class="btn btn-primary" href="<?php echo site_url()."/sales/dueReceipt/".$sale_id; ?>">Print</a> -->
            </div>
            <?php echo form_close(); ?>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Excel Import</h4>

            </div>
            <ul id="error_message_box" class="error_message_box"></ul>
            <?php echo form_open_multipart('suppliers/excel_import/', array('id'=>'excel_form', 'class'=>'form-horizontal')); ?>
            
            	<input type="hidden" name="person_id" value="<?php echo $person_info->person_id; ?>">

            <div class="modal-body">
        		<fieldset id="item_basic_info">
					<div class="form-group form-group-sm">
						<div class="col-xs-12">
							<a href="<?php echo site_url('suppliers/excel'); ?>"><?php echo $this->lang->line('common_download_import_template'); ?></a>
						</div>
					</div>

					<div class="form-group form-group-sm">
						<div class='col-xs-12'>
							<div class="fileinput fileinput-new input-group" data-provides="fileinput">
								<div class="form-control" data-trigger="fileinput"><i class="glyphicon glyphicon-file fileinput-exists"></i><span class="fileinput-filename"></span></div>
								<span class="input-group-addon input-sm btn btn-default btn-file"><span class="fileinput-new"><?php echo $this->lang->line("common_import_select_file"); ?></span><span class="fileinput-exists"><?php echo $this->lang->line("common_import_change_file"); ?></span><input type="file" id="file_path" name="file_path" accept=".csv"></span>
								<a href="#" class="input-group-addon input-sm btn btn-default fileinput-exists" data-dismiss="fileinput"><?php echo $this->lang->line("common_import_remove_file"); ?></a>
							</div>
						</div>
					</div>
				</fieldset>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm add-btn pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Upload File</button>
            </div>
            <?php echo form_close(); ?>
        </div>
        <!-- /.modal-content -->
 <script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{	
	$('#excel_form').validate($.extend({
		submitHandler:function(form) {
			$(form).ajaxSubmit({
				success:function(response)
				{
					dialog_support.hide();
					$.notify(response.message, { type: response.success ? 'success' : 'danger'} );
				},
				dataType: 'json'
			});
		},
		errorLabelContainer: "#error_message_box",
 		wrapper: "li",
		rules: 
		{
			file_path: "required"
   		},
		messages: 
		{
   			file_path: "<?php echo $this->lang->line('common_import_full_path'); ?>"
		}
	}, form_support.error));
});
</script>
    </div>
</div>

<?php $this->load->view("partial/footer"); ?>