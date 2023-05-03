<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Statement of Account</title>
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
                        <td colspan='3' class="col-3" style="font-size:14px;font-weight:bold;">&nbsp;</td>
                        <th class="border text-center">Z Reading</th>
                    </tr>
                </tbody>
            </table>

            <div class="row">
                <div class="col-md-6">
                    <table style="width:100%;margin-top:8px;" class="item-table">
                        <thead class="tb_padding">
                            <tr class="border_top">
                                <th style="width:70%" class="text-center border_bottom">Category</th>
                                <td style="width:1%"></td>
                                <th style="width:30%" class="text-center border_bottom">Total Sales</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $total_category = 0; 
                                if(!empty($category)){
                                    foreach($category as $row){
                                        $total_category = $total_category + $row['total_sales'];
                            ?>
                            <tr>
                                <td><?php echo $row['category_name'];?></td>
                                <td style="width:1%"></td>
                                <td class="text-right"><?php echo number_format(round($row['total_sales'],2),2);?></td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="dash">
                                <th class="text-right">&nbsp;</th>
                                <td style="width:1%"></td>
                                <th class="text-right">TOTAL: <?php echo number_format(round($total_category,2),2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="col-md-6">
                    <table style="width:100%;margin-top:8px;" class="item-table">
                        <thead class="tb_padding">
                            <tr class="border_top">
                                <th style="width:70%" class="text-center border_bottom">Salesman</th>
                                <td style="width:1%"></td>
                                <th style="width:30%" class="text-center border_bottom">Total Sales</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $total_salesman = 0; 
                                if(!empty($salesman)){
                                    foreach($salesman as $row){
                                        $total_salesman = $total_salesman + $row['total_sales'];
                            ?>
                            <tr>
                                <td><?php echo $row['name'];?></td>
                                <td style="width:1%"></td>
                                <td class="text-right"><?php echo number_format(round($row['total_sales'],2),2);?></td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr class="dash">
                                <th class="text-right">&nbsp;</th>
                                <td style="width:1%"></td>
                                <th class="text-right">TOTAL: <?php echo number_format(round($total_salesman,2),2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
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