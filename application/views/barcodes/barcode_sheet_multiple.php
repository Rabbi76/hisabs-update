<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo $this->lang->line('items_generate_barcodes'); ?></title>
	<link rel="stylesheet" rev="stylesheet" href="<?php echo base_url();?>dist/barcode_font.css" />
</head>

<body class=<?php echo "font_".$this->barcode_lib->get_font_name($barcode_config['barcode_font']); ?> style="font-size:<?php echo $barcode_config['barcode_font_size']; ?>px">
	<style type="text/css" media="print">
.dontprint
{ display: none; }
</style>

<div class="dontprint">
	<div class="form-group">
		<h1>
  <label>No of print</label>
  <input type="hidden" name="item" id="item" value="<?php echo $items[0]['item_id']; ?>">
  <select id="mySelect" onchange="myFunction()">
  	<?php
  	for ($i=1; $i <101 ; $i++) { 
  		echo '<option>'.$i.'</option>';
  	}

  	?>
  </select>
</h1>
</div>
</div>
	<?php
		// echo '<pre>';
		// var_dump($items);
		// echo '</pre>';
// echo '----';
// 		 echo '<pre>';
// 		 var_dump($items2);
// 		 echo '</pre>';
	?>
      
	<table cellspacing=<?php echo $barcode_config['barcode_page_cellspacing']; ?> width='<?php echo $barcode_config['barcode_page_width']."%"; ?>' >
		<tr>
			<?php
			$count = 0;
			for ($i=0; $i < $quantity; $i++) { 
				# code...
			
					foreach($items as $item)
					{
						if ($count % $barcode_config['barcode_num_in_row'] == 0 and $count != 0)
						{
							echo '</tr><tr>';
						}
						echo '<td>' . $this->barcode_lib->display_barcode($item, $barcode_config) . '</td>';
						++$count;
					}
				}
			?>
		</tr>
	</table> 
</body>

</html>
<script>
function myFunction() {
    var x = document.getElementById("mySelect").value;
    var y = document.getElementById("item").value;
    //document.getElementById("demo").innerHTML = x;
    window.close();
    window.open(
            '/items/generate_barcodes_multiple_one_product/'+y+'/'+x
            
        );
}
</script>