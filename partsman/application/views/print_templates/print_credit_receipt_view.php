<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print_receipt.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<style>
	.table-border-print tfoot td{
		border-top: none !important
	}
	.letter-spacing{
		letter-spacing: 1.2px;
		line-height: 120%;
	}
	.table td,.table th{
		line-height: 0.9 !important;
		font-size:24px;
	}
	.divider{
	    color:#ccc;
	    width:100%;
	    border-top: 2px solid;
	    height: 10px;
	}
</style>
<title>Print Receipt</title>
<body>

<div class="container font-18 letter-spacing" style="width:500px;font-size:15px;font-family:Arial;">

	<h2 style="text-align:center;font-weight:bold;">ORDER SLIP(CREDIT)</h2>
    <h3 style="text-align:center;font-weight:bold;">
        <?php
            require_once("phpqrcode/qrlib.php");

            $qrtext = $main['trans_no'];

            if(isset($qrtext)){
                $SERVERFILEPATH = $_SERVER['DOCUMENT_ROOT'].'/auto_parts/partsman/images/qrcodes/';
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
    </h3>

	<div class="col-xs-10">
        <span>Trans No: <?php echo $main['trans_no']; ?></span><br>
		<span>Date: <?php echo date('m/d/Y',strtotime($main['trans_date'])); ?></span><br>
		<span>Customer: <?php echo $main['customer_name']; ?></span><br>
	</div>

	<div style="clear:both;"></div>

	<table class="table">
		<thead>
			<tr>
				<th style="width:10px;">QTY</th>
				<th style="width:470px;">ITEM</th>
				<th style="width:10px;">PRICE</th>
				<th style="width:10px;">TOTAL</th>				
			</tr>
		</thead>
		<tbody style="font-size:20px">
			<?php
				$total = 0;
                if(!empty($details)){
                    foreach($details as $row){
                        $total += $row['amount'];
			?>
			<tr id="<?php echo $row['item_id'];?>">
				<td style="text-align:center;font-size:20px;"><?php echo $row['qty']; ?></td>
				<td style="font-size:20px;"><?php echo $row['item_name']; ?></td>
				<td style="text-align:center;font-size:20px;"><?php echo number_format(round($row['price'],2),2); ?></td>
				<td style="text-align:center;font-size:20px;"><?php echo number_format(round($row['amount'],2),2); ?></td>					
			</tr>
			<?php
				    }
                }
			?>
		</tbody>
		<tfoot>
			<tr>
				<td colspan="3">&nbsp;</td>
				<td style="text-align:center;font-size:20px;"><?php echo number_format(round($total,2),2)?></td>
			</tr>
		</tfoot>
	</table>

	<div style="clear:both;"></div>

	<div class="col-xs-10">
		<span><?php echo count($details).' item/s'; ?></span><br>
		<span>Prepared: <?php echo $main['prepared']; ?></span><br>
	</div>
</div>
</body>
</html>
<script>
$(function(){
	window.print();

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