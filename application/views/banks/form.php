<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<?php
// echo '<pre>';
// var_dump($bank_data);
// echo '</pre>';
// echo $expense_data->exp_de_add_date;
//echo $expense_data['exp_id'];
?>
<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open('banks/edit_bank_data/', array('id'=>'edit_bank_form', 'class'=>'form-horizontal')); ?>

<input type="hidden" name="bank_id" value="<?php echo $bank_data['bank_id']; ?>">
<input type="hidden" name="p_init_bal" value="<?php echo $bank_data['initial_balanch']; ?>">
<input type="hidden" name="current_balance" value="<?php echo $bank_data['current_balance']; ?>">

	<fieldset id="supplier_basic_info">
		<div class="form-group form-group-sm">
			<?php echo form_label('Bank Name', 'bank_name', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'bank_name',
					'id'=>'bank_name',
					'class'=>'form-control input-sm',
					'value'=>$bank_data['bank_name'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label('Account No', 'account_number', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'account_number',
					'id'=>'account_number',
					'class'=>'form-control input-sm',
					'value'=>$bank_data['account_number'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">
			<?php echo form_label('Branch Name', 'branch_name', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'branch_name',
					'id'=>'branch_name',
					'class'=>'form-control input-sm',
					'value'=>$bank_data['branch_name'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Other Info', 'bank_details', array('class'=>' control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_textarea(array(
					'name'=>'bank_details',
					'id'=>'bank_details',
					'class'=>'form-control input-sm',
					'value'=>$bank_data['bank_details'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Initial Balanch ', 'initial_balanch', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'initial_balanch',
					'type'=> "number",
					'id'=>'initial_balanch',
					'class'=>'form-control input-sm',
					'value'=>$bank_data['initial_balanch'])
					);?>
			</div>
		</div>

		
	</fieldset>
<?php echo form_close(); 
$controller_name='bank';
?>

<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{

	$('#edit_bank_form').validate($.extend({
		submitHandler:function(form)
		{
			$(form).ajaxSubmit({
			success:function(response)
			{
				dialog_support.hide();
				//table_support.handle_submit('<?php echo site_url($controller_name); ?>', response);
				window.location.reload();
			},
			dataType:'json'
		});

		},
		rules:
		{
			bank_name: "required",
			account_number: "required",
			branch_name: "required",
			initial_balanch: "required"
   		},
		messages: 
		{
			bank_name: "Bank Name is required",
			account_number: "Account No required",
			branch_name: "Branch Name is required",
			initial_balanch: "Initial Ammount is required"
		}
	}, form_support.error));
});

</script>