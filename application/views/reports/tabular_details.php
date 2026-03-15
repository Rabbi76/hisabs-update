<?php $this->load->view("partial/header"); ?>



<div id="page_title" class="text-center"><?php echo $title ?></div>

<div id="page_subtitle"><?php echo $subtitle ?></div>

<div id="table_holder">
	<table id="table"></table>
</div>

<div id="report_summary">
	<?php
	$total=0;
		$profit=0;
		$cost=0;

		// echo '<pre>';
		// var_dump($overall_summary_data );
		// echo '</pre>';
		
	foreach($overall_summary_data as $name=>$value)
	{
		
		//echo $name;

		if($name=='profit')
		{
			//$profit=$total+$total_transport_cost-$cost;
			?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name). ': '.to_currency($value); ?></div>
			<?php
		}
		else if($name=='total')
		{
			$total=$value;
			if($total_transport_cost){
			?>
				<div class="summary_row"><?php echo 'Transport Cost : '.to_currency($total_transport_cost); ?></div>
				<?php
			}?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name). ': '.to_currency($value+$total_transport_cost); ?></div>
			<?php
		}
		else if($name=='cost')
		{
			$cost=$value;
			?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name). ': '.to_currency($value); ?></div>
			<?php
		}
		else
		{
			?>
				<div class="summary_row"><?php echo $this->lang->line('reports_'.$name). ': '.to_currency($value); ?></div>
			<?php
		}	
	}
			if($total_due)
		{ ?>
			<div class="summary_row"><?php echo 'DUE: '.to_currency($total_due); ?></div>
<?php
		}
	?>
	
</div>

<script type="text/javascript">

	$(document).ready(function()
	{
	 	<?php $this->load->view('partial/bootstrap_tables_locale'); ?>

		var detail_data = <?php echo json_encode($details_data); ?>;

		var init_dialog = function()
		{

			<?php if (isset($editable)): ?>
			table_support.submit_handler('<?php echo site_url("reports/get_detailed_" . $editable . "_row")?>');
			dialog_support.init("a.modal-dlg");
			<?php endif; ?>
		};

		$('#table').bootstrapTable({
			columns: <?php echo transform_headers($headers['summary'], TRUE); ?>,
			pageSize: <?php echo $this->config->item('lines_per_page'); ?>,
			striped: true,
			pagination: true,
			pageList: [15, 25, 50, 75, 100, 'ALL'],
			sortable: true,
			showColumns: true,
			uniqueId: 'id',
			showExport: true,
			data: <?php echo json_encode($summary_data); ?>,
			iconSize: 'sm',
			paginationVAlign: 'bottom',
			detailView: true,
			uniqueId: 'id',
			escape: false,
			onPageChange: init_dialog,
			onPostBody: function() {
				dialog_support.init("a.modal-dlg");
			},
			onExpandRow: function (index, row, $detail) {
				$detail.html('<table></table>').find("table").bootstrapTable({
					columns: <?php echo transform_headers_readonly($headers['details']); ?>,
					data: detail_data[(!isNaN(row.id) && row.id) || $(row[0] || row.id).text().replace(/(POS|RECV)\s*/g, '')]
				});
			}
		});

		init_dialog();
	});
</script>
<?php
// echo '<pre>';
// var_dump($report_data);
// echo '<pre>';
?>
<?php $this->load->view("partial/footer"); ?>