<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Customer Ledger</title>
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
                        <th>Customer:</th>
                        <td colspan='3' class="col-3" style="font-size:14px;font-weight:bold;"><?php echo $customer->customer_name; ?></td>
                        <th colspan="2" class="border text-center">Customer Ledger</th>
                    </tr>
                    <tr>
                        <td></td>
                        <td colspan='3' class="col-8"><?php echo $customer->address; ?></td>					
                    </tr>
                    <tr>
                        <td></td>
                        <td colspan='3' class="col-8"><?php echo $customer->contact_no; ?></td>					
                    </tr>
                    <tr>
                        <th>Balance</th>					
                        <td colspan='3' class="col-8" style="font-size:16px;font-weight:bold;"><?php echo number_format(round($balance,2),2); ?></td>
                        <th class="right">&nbsp;</th>
                        <td>&nbsp;</td>
                    </tr>
                </tbody>
            </table>
    
            <table style="width:100%;margin-top:8px;" class="item-table">
                <thead class="tb_padding">
                    <tr class="border_top">
                        <th style="width:10%" class="text-center border_bottom">Date</th>
                        <td style="width:1%"></td>
                        <th style="width:10%" class="text-center border_bottom">Trans No</th> 
                        <td style="width:1%"></td>
                        <th style="width:10%" class="text-center border_bottom">Debit</th>
                        <td style="width:1%"></td>
                        <th style="width:10%" class="text-center border_bottom">Credit</th>
                        <td style="width:1%"></td>
                        <th style="width:10%" class="text-center border_bottom">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $bal = 0.00; 
                        if(!empty($ledger)){
                            foreach($ledger as $row){
                                if($row['trans_type'] == 'ORDER SLIP'){
                                    $bal = $bal + $row['debit'];
                                }elseif($row['trans_type'] == 'CASHIER'){
                                    $bal = $bal - $row['credit'];
                                }
                    ?>
                    <tr>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td style="width:1%"></td>
                        <td class="text-center"><?php echo $row['trans_no'];?></td>
                        <td style="width:1%"></td>
                        <td class="text-right"><?php echo number_format(round($row['debit'],2),2);?></td>
                        <td style="width:1%"></td>
                        <td class="text-right"><?php echo number_format(round($row['credit'],2),2);?></td>
                        <td style="width:1%"></td>
                        <td class="text-right"><?php echo number_format(round($bal,2),2);?></td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr class="dash">
                        <td></td>
                        <th class="text-right">&nbsp;</th>
                        <td style="width:1%"></td>
                        <th class="text-right">&nbsp;</th>
                        <td style="width:1%"></td>
                        <th class="text-right">&nbsp;</th>
                        <td style="width:1%"></td>
                        <th colspan="2" class="text-right">Balance: <?php echo number_format(round($balance,2),2); ?></th>
                    </tr>
                </tfoot>
            </table> 
        </div>
    </div>
	<div class="row run_date">
		<div class="col-md-6">
			<div class="pull-left">
				&nbsp;
			</div>
		</div>

		<div class="col-md-6">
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