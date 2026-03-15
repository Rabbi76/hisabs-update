<?php $this->load->view("partial/header"); ?>

<!-- <div id="page_title"><?php echo $title ?></div> -->
 <?php
// 	echo '<pre>';
// 	var_dump(transform_headers($headers['summary']));
// 	echo '</pre>';
// 	echo '<pre>';
// 	var_dump(transform_headers_readonly($headers['details']));
// 	echo '</pre>'
?> 
<!-- <div id="page_subtitle"><?php echo $title ?></div> -->
	<h2 class="text-center"><?php echo $title ; ?></h2>
	<!-- <h4 class="text-center">Initial Balance : <?php echo $initial_balance; ?></h4> -->
	<h3 class="text-center">Total Due : <?php echo $totalDue ; ?></h3>
<div id="table_holder">
	<table id="table"></table>
</div>
<!--
<div id="report_summary">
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
			pageList: [10, 25, 50, 75, 100, ,200,'ALL'],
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
        	search: true,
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
	if($load_print==1)
	{ ?>
		
		<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title">Print</h4>

            </div>
            <div class="modal-body"><div class="te"> Do you Want to Print the Due Receiv Bill??</div></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <a class="btn btn-primary" href="<?php echo site_url()."/sales/dueReceipt/".$sale_id; ?>">Print</a>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script type="text/javascript">
	 $(window).load(function(){        
   $('#myModal').modal('show');
    }); 
</script>
		 <!--  <div class="modal show" id="myModal">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">x</button>
            <h3>Login to MyWebsite.com</h3>
        </div>
        <div class="modal-body">
             <form method="post" action='' name="login_form">
                 <p><input type="text" class="span3" name="eid" id="email" placeholder="Email"></p>
                <p><input type="password" class="span3" name="passwd" placeholder="Password"></p>
                <p><button type="submit" class="btn btn-primary">Sign in</button>
                <a href="#">Forgot Password?</a>
                </p>
             </form>
        </div>
        <div class="modal-footer">
            New To MyWebsite.com?
        <a href="#" class="btn btn-primary">Register</a>
        </div>
		</div> -->
	<?php }
	else
	{

	}
?>

<?php $this->load->view("partial/footer"); ?>