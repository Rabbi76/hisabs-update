<?php echo form_open('config/save_locations/', array('id' => 'location_config_form', 'class' => 'form-horizontal')); ?>
    <div id="config_wrapper">
        <fieldset id="config_info">
			<div style="margin:20px;">
				<button type="button" class="btn add-btn pull-right btn-sm" data-toggle="modal" data-target="#myModal"><?php echo $this->lang->line('config_new_store'); ?></button>
			</div>
            <div id="required_fields_message"><?php echo $this->lang->line('common_fields_required_message'); ?></div>
            <ul id="stock_error_message_box" class="error_message_box"></ul>

            <div id="stock_locations">
				<?php
$i = 0;
$y=0;
foreach($stock_locations as $location=>$location_data)
{

	$location_id = $location_data['location_id'];
	$location_name = $location_data['location_name'];
	$location_address = $location_data['location_address'];
	++$i;
	if($location_data['deleted']==0)
	{
		$y++;
	}
?>
	<div class="form-group form-group-sm" style="<?php echo $location_data['deleted'] ? 'display:none;' : 'display:block;' ?>">
		<?php echo form_label($this->lang->line('config_stock_location') . ' ' . $y, 'stock_location_' . $i, array('class'=>'required control-label col-xs-2')); ?>
		<div class='col-xs-2'>
			<input class="form-control input-sm required"  value="<?php echo $location_name ; ?>" disabled>
				<!--	<?php //$form_data = array(disabled,  
				// 	'name'=>'stock_location_' . $location_id,
				// 	'id'=>'stock_location_' . $location_id,
				// 	'class'=>' form-control input-sm required ' ,

				// 	'value'=>$location_name
				// ); 
				// $location_data['deleted'] && $form_data['disabled'] = 'disabled';
				// echo form_input($form_data, true); 
			?> -->
		</div>
 		<div class='col-xs-4'>
			<?php $form_data = array(
					'name'=>'stock_location_address_' . $location_id,
					'id'=>'stock_location_address_' . $location_id,
					'class'=>' form-control input-sm ',
					'value'=>$location_address
				); 
				$location_data['deleted'] && $form_data['disabled'] = 'disabled';
				echo form_input($form_data);
			?>
		</div> 
		<!-- <span class="add_stock_location glyphicon glyphicon-plus" style="padding-top: 0.5em;"></span> -->
		<span>&nbsp;&nbsp;</span>
		<span class="remove_stock_location glyphicon glyphicon-minus" style="padding-top: 0.5em;"></span>
	</div>
<?php
}
?>
			</div>
            
            <?php echo form_submit(array(
                'name' => 'submit',
                'id' => 'submit',
                'value'=>$this->lang->line('common_submit'),
                'class' => 'btn center-block custom-btn')); ?>
        </fieldset>
    </div>
<?php echo form_close(); ?>


<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $this->lang->line('config_store'); ?></h4>
      </div>
      <?php echo form_open('config/add_new_store/', array( 'class' => 'form-horizontal')); ?>
      <div class="modal-body">
      	<div class="form-group form-group-sm">
	    	<div class="control-label col-xs-3">
	    		<?php echo $this->lang->line('config_store_name'); ?>
	    	</div>
    
	    	<div class="col-xs-6">
	        	<input class="valid_chars form-control input-sm " name="stock_location" required>
	    	</div>
    	</div>
    	<div class="form-group form-group-sm">
	    	<div class="control-label col-xs-3">
	    		<?php echo $this->lang->line('config_store_address'); ?>
	    		
	    	</div>
    
	    	<div class="col-xs-8">
	        	<input class="valid_chars form-control input-sm required" name="stock_location_address" >
	    	</div>
    	</div>
      </div>
      <div class="modal-footer">
      	<button type="submit" class="btn add-btn" ><?php echo $this->lang->line('config_store_save'); ?></button>
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo $this->lang->line('config_store_close'); ?></button>
      </div>
  		<?php echo form_close(); ?>
    </div>

  </div>
</div>
<script type="text/javascript">
//validation and submit handling
$(document).ready(function()
{
	var location_count = <?php echo sizeof($stock_locations); ?>;

	var hide_show_remove = function() {
		if ($("input[name*='stock_location']:enabled").length > 1)
		{
			$(".remove_stock_location").show();
		} 
		else
		{
			$(".remove_stock_location").hide();
		}
	};

	var add_stock_location = function() {
		var id = $(this).parent().find('input').attr('id');
		id = id.replace(/.*?_(\d+)$/g, "$1");
		var block = $(this).parent().clone(true);
		var new_block = block.insertAfter($(this).parent());

		var new_block_id = 'stock_location_' + ++id;
		//var new_block_id_2 = 'stock_location_address_' + id;
		$(new_block).find('label').html("<?php echo $this->lang->line('config_stock_location'); ?> " + ++location_count).attr('for', new_block_id).attr('class', 'control-label col-xs-2');
		$(new_block).find('input').attr('id', new_block_id).removeAttr('disabled').attr('name', new_block_id).attr('class', 'form-control input-sm').val('');
		// $(new_block).find('input').attr('id', new_block_id_2).removeAttr('disabled').attr('name', new_block_id_2).attr('class', 'form-control input-sm').val('');

		hide_show_remove();
	};

	var remove_stock_location = function() {
		$(this).parent().remove();
		hide_show_remove();
	};

	var init_add_remove_locations = function() {
		$('.add_stock_location').click(add_stock_location);
		$('.remove_stock_location').click(remove_stock_location);
		hide_show_remove();
	};
	init_add_remove_locations();

	var duplicate_found = false;
	// run validator once for all fields
	$.validator.addMethod('stock_location' , function(value, element) {
		var value_count = 0;
		$("input[name*='stock_location']").each(function() {
			value_count = $(this).val() == value ? value_count + 1 : value_count; 
		});
		return value_count < 2;
    }, "<?php echo $this->lang->line('config_stock_location_duplicate'); ?>");

    $.validator.addMethod('valid_chars', function(value, element) {
		return value.indexOf('_') === -1;
    }, "<?php echo $this->lang->line('config_stock_location_invalid_chars'); ?>");
	
	$('#location_config_form').validate($.extend(form_support.handler, {
		submitHandler: function(form) {
			$(form).ajaxSubmit({
				success: function(response)	{
					$.notify({ message: response.message }, { type: response.success ? 'success' : 'danger'});
					$("#stock_locations").load('<?php echo site_url("config/stock_locations"); ?>', init_add_remove_locations);
				},
				dataType: 'json'
			});
		},

		errorLabelContainer: "#stock_error_message_box",

		rules:
		{
			<?php
			$i = 0;

			foreach($stock_locations as $location=>$location_data)
			{
			?>
				<?php echo 'stock_location_' . ++$i ?>:
				{
					required: true,
					stock_location: true,
					valid_chars: true
				},
			<?php
			}
			?>
   		},

		messages: 
		{
			<?php
			$i = 0;

			foreach($stock_locations as $location=>$location_data)
			{
			?>
				<?php echo 'stock_location_' . ++$i ?>: "<?php echo $this->lang->line('config_stock_location_required'); ?>",
			<?php
			}
			?>
		}
	}));
});
</script>
