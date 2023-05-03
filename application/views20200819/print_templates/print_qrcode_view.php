<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - QR Code</title>
<body>

<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<div class="" style="float:center;">
					<div class="p_title"><?php echo $header['title']; ?></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
			</div> 
			<div class="table_content">
				<table style="width: 100%;margin-top:15px;">
					<tbody>
						<tr>
							<th>&nbsp;</th>
							<td colspan='3' class="col-3">&nbsp;</td>
							<th colspan="2" class="border text-center">QR Codes  </th>
						
						</tr>
						<tr>
							<th>Location: </th>
							<td colspan='3' class="col-8"><?php echo $main['location_name']; ?></td>
							<th class="right">&nbsp;</th>
							<td>&nbsp;</td>
						</tr>
						<tr>
							<th>Remarks: </th>
							<td colspan='3' class="col-8"><?php echo $main['remarks']; ?></td>
							<th class="right">Title :</th>
							<td><?php echo $main['title']; ?></td>
						</tr>
					</tbody>
				</table>
		
				<table style="width:100%;margin-top:8px;" class="item-table">
					<tbody>
						<?php 
							if($details > 0){
								foreach($details as $row): 
						?>
						<tr>
							<td style="width:100px;height:175px;">
								<?php
									require_once("phpqrcode/qrlib.php");

									$qrtext = $row['item_code'].'_'.$row['date_generated'].'_'.$row['location_id'].'_'.$row['qty'];

									if(isset($qrtext)){
										$SERVERFILEPATH = $_SERVER['DOCUMENT_ROOT'].'/processing_plant/images/qrcodes/';
										$text = $qrtext;
									 	$text1= substr($text, 0,9);	
									 	$folder = $SERVERFILEPATH;
									 	$file_name1 = $qrtext. ".png";
									 	$file_name = $folder.$file_name1;
									 	QRcode::png($text,$file_name);		
									 	echo "<img src=".base_url().'images/qrcodes/'.$file_name1." style='width:100px;height:100px;'>";
									}else{
										echo 'No text for QR Code!';
									}
								?>
							</td>
							<td style="width:1%"></td>
							<td>
								<span><strong>ITEM:</strong> <?php echo $row['item_name']; ?></span>
								<br/>
								<span><strong>QTY:</strong> <?php echo $row['qty'].' '.$row['unit_measure'];?>
							</td>
						</tr>
						
						<?php 
								endforeach; 
							}
						?>
					</tbody>
				</table> 
			</div>
	</div>
	<div class="row run_date">
		<div class="col-md-12">
			<div class="pull-right">
				Run Date :
				<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
			</div>
		</div>
	</div>
</div>
</body>
</html>
<script>
$(function(){

	var d = new Date();

	var month = d.getMonth()+1;
	var day = d.getDate();

	var output = d.getFullYear() + '/' +
	    (month<10 ? '0' : '') + month + '/' +
	    (day<10 ? '0' : '') + day;

	var dt = new Date();
	var time = dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();

	    $('#date').html(output);
	    $('#time').html(time);
});

</script>



