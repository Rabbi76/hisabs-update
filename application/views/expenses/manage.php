 <?php $this->load->view("partial/header"); ?>

 <?php
// echo '<pre>';
// var_dump($exp_data);
// echo '</pre>';
$controller_name="items";
?>
<div class="col-md-12 padding-0">
    <div class="col-md-4 padding-0">
        <h2 >Expenses Details</h2> 
    </div>
    <div class="col-md-8 padding-0">
       
        <button class='btn add-btn  pull-right' data-toggle="modal" data-target="#myModal3"> <span class="glyphicon glyphicon-import">&nbsp</span>View Expenses Type</button>
        <button type="button" class="btn add-btn pull-right "  style="margin-right: 10px"  data-toggle="modal" data-target="#myModal"> <span class="glyphicon glyphicon-plus">&nbsp</span>Add Expenses Type</button>
        <button type="button" class="btn add-btn pull-right "  style="margin-right: 10px"  data-toggle="modal" data-target="#myModal2"> <span class="glyphicon glyphicon-ok">&nbsp</span>Add Expenses</button>
        
    <!--    <button class='btn add-btn pull-right modal-dlg' data-btn-new='<?php echo $this->lang->line('common_new') ?>' data-btn-submit='<?php echo $this->lang->line('common_submit') ?>' data-href='<?php echo site_url($controller_name."/view"); ?>' >-->
    <!--    <span class="glyphicon glyphicon-ok">&nbsp</span>Add Expenses-->
    <!--</button>-->
  </div>
</div>


<!-- <a class="btn btn-primary" href="<?php echo site_url()."/expenses/cashflow/"; ?>">Print</a> 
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
            pageList: [15, 25, 50, 75, 100, 'ALL'],
            showExport: true,
            pagination: true,
            showColumns: true,
            showExport: true,
            data: <?php echo json_encode($exp_data); ?>,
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


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Add Expenses Type</h4>

            </div>
            <?php echo form_open("expenses/addExpensesType", array('id'=>'expenses_type_form', 'class'=>'form-horizontal')); ?>
            	
            <div class="modal-body">
        
            	
        <div class="row">
			<?php echo form_label(' Expenses Type', 'customer', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<div class="input-group input-group-sm">
					<textarea name="exp_name" cols="55" rows="1" class="form-control" required></textarea>
					<!-- 	<input style="width: 100% !important; " type="text"  name="exp_name" placeholder="Type of Expenses" class="form-control" required> -->
						
					</div>
			</div>
		</div>
			<div class="row" style="padding-top: 10px">
				<?php echo form_label(' Comment ', 'Comment', array('class'=>'control-label col-xs-3')); ?>
				<div class='col-xs-8'>
					<textarea name="exp_details" cols="55" rows="5" class="form-control"></textarea>
				</div>
			</div>
		
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm add-btn  pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Add Expenses Type</button>
               <!--  <div class='btn btn-sm add-btn  pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</div> -->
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
                 <h4 class="modal-title">Add Expense</h4>

            </div>
            <?php echo form_open("expenses/addExpense", array('id'=>'expenses_form', 'class'=>'form-horizontal')); ?>
                
            <div class="modal-body">
        
        <div class="row">
            <?php echo form_label(' Expenses Ammount', 'Expenses', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-4'>
                <div class="input-group input-group-sm">
                        <input type="text"  name="exp_de_cost" placeholder="Ammount" class="form-control input-lg" required>
                        <?php //echo form_input(array('name'=>'sup_acc_balance', 'class'=>'form-control input-sm', 'placeholder' => 'Ammount'));?>
                    </div>
            </div>

            <div class='col-xs-4'>
               <!--  <?php echo form_dropdown('expen_data', $expen_data, $row->payment_type, array('name'=>'expen_data', 'class'=>'form-control input-sm')); ?> -->
                <select class="form-control input-sm" name="exp_de_type">
                    <?php
                        foreach ($expen_data as $data) 
                        {
                            echo '<option value="'.$data[exp_id].'">'.$data[exp_name].'</option>';
                        }
                    ?>
                    
                </select> 
            
            </div>
        </div>

        <div class="row" style="padding-top: 10px">
            <?php echo form_label(' Expenses Info', 'Expenses', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="exp_de_info" cols="57" rows="5"></textarea>
                    <!--    <input style="width: 100% !important; " type="text"  name="exp_name" placeholder="Type of Expenses" class="form-control" required> -->
                        
                    </div>
            </div>
        </div>
      
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm " data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm add-btn  pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Add Expenses</button>
               <!--  <div class='btn btn-sm add-btn  pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</div> -->
                <!-- <a class="btn btn-primary" href="<?php echo site_url()."/sales/dueReceipt/".$sale_id; ?>">Print</a> -->
            </div>
            <?php echo form_close(); ?>
        </div>
        <!-- /.modal-content -->
        </div>
</div>
        <!-- /.modal-content -->

<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Expenses Type</h4>

            </div>
           
            <div class="modal-body">
        <?php
// echo '<pre>';
// var_dump($expen_data);
// echo '</pre>';
        ?>
        <table class="table table-hover">
    <thead>
      <tr>
        <th>Id</th>
        <th>Expenses Type</th>
        <th>Details</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
              <?php

            foreach ($expen_data as $key) 
            {   ?>
                <tr>
                    <td><?php echo $key['exp_id']; ?></td>
                    <td><?php echo $key['exp_name']; ?></td>
                    <td><?php echo $key['exp_details']; ?></td>
                    <td style="float: right"><a class="btn btn-sm btn-primary" href="<?php echo site_url()."/expenses/expenses_details/".$key['exp_id']; ?>">View</a></td>
                </tr>
            <?php
            }  
            ?>
            </tbody>
  </table>
        
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
               <!--  <button type="submit" class="btn btn-sm add-btn  pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Add Expenses Type</button> -->
               <!--  <div class='btn btn-sm add-btn  pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</div> -->
                <!-- <a class="btn btn-primary" href="<?php echo site_url()."/sales/dueReceipt/".$sale_id; ?>">Print</a> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>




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
    

<?php $this->load->view("partial/footer"); ?>