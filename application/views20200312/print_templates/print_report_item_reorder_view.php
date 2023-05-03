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
						ITEM RE-ORDER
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
								<td class="text-right"><span class="print-label">TOTAL ITEMS : </span></td>
								<td style="padding-left: 10px;"><span class="print-label"><?php echo count($items_reorder_level); ?></span></td>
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
						<table class="table table-striped table-responsive">
							<thead>
								<tr>
									<th class="print-th">ITEM NAME</th>
									<th class="print-th text-right" style="display:none;">PO PRICE</th>
									<th class="print-th text-right" style="display:none;">SELLING PRICE</th>
									<th class="print-th text-right" style="display:none;">RETAIL PRICE</th>
									<th class="print-th text-center">QTY</th>
									<th class="print-th text-center">RE-ORDER LEVEL</th>
									<th class="print-th text-center">UNIT MEASURE</th>
								</tr>
							</thead>
							<tbody>
								<?php 
									if ( count($items_reorder_level) ) { 
										foreach ( $items_reorder_level AS $item ) { ?>
											<tr>
												<td><?php echo $item->item_description; ?></td>
												<td class="text-right" style="display:none;"><?php echo number_format($item->po_price, 2, '.', ','); ?></td>
												<td class="text-right" style="display:none;"><?php echo number_format($item->selling_price, 2, '.', ','); ?></td>
												<td class="text-right" style="display:none;"><?php echo number_format($item->retail_price, 2, '.', ','); ?></td>
												<td class="text-center"><?php echo $item->qty; ?></td>
												<td class="text-center"><?php echo $item->reorder_level; ?></td>
												<td class="text-center"><?php echo $item->unit_measure; ?></td>
											</tr>
								<?php 	} 
									} else { ?>
									<tr>
										<td colspan="4" class="text-center"><strong>No Data Available!</strong></td>
									</tr>
								<?php } ?>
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