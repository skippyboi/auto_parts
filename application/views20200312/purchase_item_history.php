<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
				<div class="input-group">
					<div class="col-md-12" style="text-align:right;">	
						<!-- <a id="print" class="pointer"><button class="btn btn-primary btn-round btn-sm">Print</button></a>
						<a id="forward" class="pointer"><button class="btn btn-primary btn-round btn-sm">Forward</button></a> -->
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>

	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="data_content table-responsive">
                         <table class="table table-content table-striped table-responsive purchase-history">
                        <thead>
                            <tr>
                                <th style="text-align:center;">SUPPLIER</th>
                                <th style="text-align:center;">ITEM NAME</th>
                                <th style="text-align:center;">PO NUMBER</th>
                                <th style="text-align:center;">PO DATE</th>
                                <th style="text-align:center;">QTY</th>
                                <th style="text-align:center;">PO PRICE</th>
                                <th style="text-align:center;">PO TOTAL AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($purchases > 0){
                                foreach($purchases AS $rows){?>
                            <tr>
                                <td><?php echo $rows['supplier_name']; ?></td>
                                <td><?php echo $rows['item_name']; ?></td>
                                <td style="text-align:center;"><?php echo $rows['po_no'];?></td>
                                <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($rows['rr_date']));?></td>
                                <td style="text-align:center;"><?php echo $rows['qty'];?></td>
                                <td style="text-align:right;"><?php echo number_format($rows['po_price'],2);?></td>
                                <td style="text-align:right;font-weight;bold;"><?php echo number_format($rows['po_total_amount'],2);?></td>
                            </tr>
                                <?php }
                            }?>
                        </tbody>
                    </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content --><!-- 
<?php if($purchases > 0){
                            foreach($purchases AS $rows){?>


                            <?php }
                        }?>