 <?php $this->load->view("partial/header"); ?>


 <?php
// echo '<pre>';
// var_dump($exp_data);
// echo '</pre>';
//echo $this->lang->line('customers_discount');
$controller_name="items";
?>
<div class="col-md-12 padding-0">
    <div class="col-md-4 padding-0">
        <h2 id="name-sty">Banks Details</h2> 
    </div>
    <div class="col-md-8 padding-0">
        <button type="button" class="btn add-btn pull-right" data-toggle="modal" data-target="#myModal"><span class="glyphicon glyphicon-th-list">&nbsp</span>Add Bank</button>
        <button type="button" class="btn add-btn pull-right" style="margin-right: 10px" data-toggle="modal" data-target="#myModal2"><span class="glyphicon glyphicon-ok">&nbsp</span>Add Bank Transaction</button>
        
  </div>
</div>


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


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Add Bank</h4>

            </div>
            <?php echo form_open("banks/addbank", array('id'=>'expenses_type_form', 'class'=>'form-horizontal')); ?>
                
            <div class="modal-body">
        
                
        <div class="row">
            <?php echo form_label('Bank Name', 'name', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="bank_name" cols="55" rows="1" class="form-control" required></textarea>
                    </div>
            </div>
        </div>
        <div class="row" style="padding-top: 10px">
            <?php echo form_label('Account No', 'account', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="account_number" cols="55" rows="1" class="form-control" required></textarea>
                    </div>
            </div>
        </div>
        <div class="row" style="padding-top: 10px">
            <?php echo form_label('Branch Name', 'branch', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="branch_name" cols="55" rows="1" class="form-control" required></textarea>
                    </div>
            </div>
        </div>
        <div class="row" style="padding-top: 10px">
            <?php echo form_label('Initial Balanch', 'initial_balanch', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="initial_balanch" cols="55" rows="1" class="form-control" required></textarea>
                    </div>
            </div>
        </div>
            <div class="row" style="padding-top: 10px">
                <?php echo form_label('Other Info', 'Comment', array('class'=>'control-label col-xs-3')); ?>
                <div class='col-xs-8'>
                    <textarea name="bank_details" cols="55" rows="5" class="form-control"></textarea>
                </div>
            </div>
        
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm add-btn  pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Add Bank Info</button>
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
                 <h4 class="modal-title">Add Transaction</h4>

            </div>
            <?php echo form_open("banks/transaction", array('id'=>'expenses_form', 'class'=>'form-horizontal')); ?>
                
            <div class="modal-body">
        <div class="row"  style="padding-top: 10px">
            <?php echo form_label('Select Bank', 'bank', array('class'=>'control-label col-xs-3')); ?>
         
            <div class='col-xs-6'>
                <select class="form-control input-sm" name="bank_id">
                     <?php
                        foreach ($banks_data as $data) 
                        {
                            echo '<option value="'.$data[bank_id].'_'.$data[current_balance].'">'.$data[bank_name].'</option>';
                        }
                    ?>
                </select> 
            
            </div>
        </div>
        
        <div class="row"  style="padding-top: 10px">
            <?php echo form_label(' Transaction Ammount', 'transaction', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-4'>
                <div class="input-group input-group-sm">
                        <input type="text"  name="trans_amount" placeholder="Ammount" class="form-control input-lg" required>
                    </div>
            </div>

            <div class='col-xs-4'>
                <select class="form-control input-sm" name="trans_type">
                    <option value="0">Debit</option>
                    <option value="1">Credit</option>
                   
                </select> 
            
            </div>
        </div>

        <div class="row" style="padding-top: 10px">
            <?php echo form_label('Transaction Comment', 'Expenses', array('class'=>'control-label col-xs-3')); ?>
            <div class='col-xs-8'>
                <div class="input-group input-group-sm">
                    <textarea name="trans_comment" cols="57" rows="5"></textarea>
                </div>
            </div>
        </div>
      
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm add-btn pull-right" ><span class="glyphicon glyphicon-ok">&nbsp</span>Add Transaction</button>
               <!--  <div class='btn btn-sm btn-success pull-right' id='finish_sale_button' data-dismiss="modal"><span class="glyphicon glyphicon-ok">&nbsp</span>Give Payment</div> -->
                <!-- <a class="btn btn-primary" href="<?php echo site_url()."/sales/dueReceipt/".$sale_id; ?>">Print</a> -->
            </div>
            <?php echo form_close(); ?>
        </div>
        <!-- /.modal-content -->
        </div>
</div>
        <!-- /.modal-content -->

<!-- <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Bank Info</h4>

            </div>
           
            <div class="modal-body">
     
    <table class="table table-hover">
    <thead>
      <tr>
        <th>Id</th>
        <th>Bank Name</th>
        <th>Account No</th>
        <th>Branch Name</th>
        <th>Other Info</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
              <?php

            foreach ($banks_data as $key) 
            {   ?>
                <tr>
                    <td><?php echo $key['bank_id']; ?></td>
                    <td><?php echo $key['bank_name']; ?></td>
                    <td><?php echo $key['account_number']; ?></td>
                    <td><?php echo $key['branch_name']; ?></td>
                    <td><?php echo $key['bank_details']; ?></td>
                    <td><a class="btn btn-sm btn-primary" href="<?php echo site_url()."/banks/expenses_details/".$key['bank_id']; ?>">View</a></td>
                </tr>
            <?php
            }  
            ?>
            </tbody>
  </table>
        
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
             
               
            </div>
        </div>
      
    </div>
   
</div> -->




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