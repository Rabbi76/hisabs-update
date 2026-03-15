<div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>

<?php
// echo '<pre>';
// var_dump($expen_data);
// echo '</pre>';
// // echo $expense_data->exp_de_add_date;
// echo $expense_data['exp_id'];
?>
<ul id="error_message_box" class="error_message_box"></ul>

<?php echo form_open('expenses/editExpense/', array('id'=>'edit_expenses_form', 'class'=>'form-horizontal')); ?>

<input type="hidden" name="exp_de_id" value="<?php echo $expense_data['id']; ?>">
<!-- <input type="hidden" name="old_exp_date" value="<?php echo $expense_data['exp_date']; ?>">
<input type="hidden" name="old_exp_ammount" value="<?php echo $expense_data['exp_ammount']; ?>">
<input type="hidden" name="old_exp_details" value="<?php echo $expense_data['exp_details']; ?>">
<input type="hidden" name="old_exp_id" value="<?php echo $expense_data['exp_id']; ?>">
 -->
	<fieldset id="supplier_basic_info">
		<div class="form-group form-group-sm">
			<?php echo form_label('Expense Date', 'expenses_date', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'exp_date',
					'id'=>'exp_date',
					'class'=>'form-control input-sm',
					'value'=>$expense_data['exp_date'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Ammount ', 'ammount', array('class'=>'required control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'exp_ammount',
					'type'=> "number",
					'min'=> "0",
					'id'=>'exp_ammount',
					'class'=>'form-control input-sm',
					'value'=>$expense_data['exp_ammount'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Expense Info', 'exp_details', array('class'=>' control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_textarea(array(
					'name'=>'exp_details',
					'id'=>'exp_details',
					'class'=>'form-control input-sm',
					'value'=>$expense_data['exp_details'])
					);?>
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Expense Type', 'exp_name', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>

				<select class="form-control input-sm" name="exp_de_type">
				<?php
				foreach ($expen_data as $data)
				{
					if($expense_data['exp_id']==$data['exp_id'])
					{
						echo '<option value="'.$data['exp_id'].'" selected >'.$data['exp_name'].'</option>';
					}
					else
					{
						echo '<option value="'.$data['exp_id'].'" >'.$data['exp_name'].'</option>';
					}
					

					
				}
				?>
				 </select> 
				<!-- <?php echo form_input(array(
					'name'=>'exp_name',
					'id'=>'exp_name',
					'class'=>'form-control input-sm',
					'value'=>$expense_data['exp_name'])
					);?> -->
			</div>
		</div>

		<div class="form-group form-group-sm">	
			<?php echo form_label('Employee Name', 'exp_by', array('class'=>'control-label col-xs-3')); ?>
			<div class='col-xs-8'>
				<?php echo form_input(array(
					'name'=>'exp_by',
					'id'=>'exp_by',
					'disabled'  => 'disabled',
					'class'=>'form-control input-sm disabled',
					'value'=>$expense_data['exp_by'])
					);?>
			</div>
		</div>
	</fieldset>
<?php echo form_close(); 
$controller_name='expenses';
?>

<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{

	$('#edit_expenses_form').validate($.extend({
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
			exp_ammount: "required",
			exp_date: "required"
   		},
		messages: 
		{
			exp_ammount: "Ammount is required",
			exp_date: "Date is required"
		}
	}, form_support.error));
});

</script>