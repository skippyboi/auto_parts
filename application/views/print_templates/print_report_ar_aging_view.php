<!DOCTYPE html>
<html lang="en">
<head>
	<title>PRINT: Item Re-Order</title>

	<!-- Bootstrap -->
    <link href="<?php echo site_url('vendors/bootstrap/dist/css/bootstrap.css');?>" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo site_url('vendors/font-awesome/css/font-awesome.css');?>" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo site_url('vendors/nprogress/nprogress.css');?>" rel="stylesheet">
    
    <!-- Custom styling plus plugins -->
    <link href="<?php echo site_url('build/css/custom.css');?>" rel="stylesheet">
	<link href="<?php echo site_url('build/css/print.css');?>" rel="stylesheet">
</head>

<body>
	<div class="x_panel">
		<div class="x_title">
			<div class="row">
				<div class="col-xs-12 invoice-header">
					<h1 class="col-right">
						AR AGING REPORT
					</h1>
				</div>
				<!-- /.col -->
			</div>
		</div>
		<div class="x_content">
			<section class="content invoice">
			<!-- title row -->
				
				<!-- info row -->
				<div class="row invoice-info">
					<div class="col-md-6 invoice-col col-left">
						<table class="col-left">
							<tr>
								<tr>
									<td style="font-weight: bold; font-size: 14px;">BRANCH:</td>
								</tr>
								<td class="text-left">
									<span class="print-label"><?php echo ucwords($branch_data->branch_name); ?></span><br/>
									<span><?php echo ucwords($branch_data->address); ?></span>
								</td>
							</tr>
						</table>
					</div>
					<!-- /.col -->
					<div class="col-md-6 invoice-col col-right">
						<table class="col-right">
							<tr>
								<td class="text-right"><span class="print-label">TOTAL CUSTOMERS : </span></td>
								<td style="padding-left: 10px;"><span class="print-label"><?php echo count($ar_aging); ?></span></td>
							</tr>
						</table>
					</div>
					<!-- /.col -->
				</div>
				<!-- /.row -->

				<div class="ln-solid"></div>

				<!-- Table row -->
				<div class="row" style="margin-top: 35px;">
					<div class="col-xs-12 table">
						<table class="tb_padding">
						    <thead class="border_top">
						        <tr>
						            <th class="text-center" colspan="7"></th>
						            <td style="width:1%"></td>
						            <th class="text-center" colspan="9" >Days in Arrears</th>
						    </thead>
						    <tbody id="listtr">
						        <tr>
						            <th class="text-center" style="width:20%">Customer</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">Total Receivables</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">Current</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">Total Arrears</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">16 - 30</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">31 - 60</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">61 - 90</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">91 - 120</th>
						            <td style="width:1%"></td>
						            <th class="text-center" style="width:10%">Over 120</th>
						        </tr>
						        <?php
						            if(!empty($ar_aging)){
						                foreach($ar_aging as $row){
						        ?>
						        <tr>
						            <td class="text-center"><?php echo $row['customer_name']; ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['total_receivables'], 2);?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['current'], 2);?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['total_arrears'], 2); ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['16-30'], 2); ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['31-60'], 2); ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['61-90'], 2); ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['91-120'], 2); ?></td>
						            <td style="width:1%"></td>
						            <td class="text-center"><?php echo number_format($row['over_120'], 2); ?></td>
						        </tr>
						        <?php
						                }
						            }
						        ?>
						    </tbody>                            
						</table>
					</div>
					<!-- /.col -->
				</div>
				<!-- /.row -->
			</section>
		</div>
	</div>
</body>
</html>