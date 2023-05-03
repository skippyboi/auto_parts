<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <section class="content invoice">
                <!-- title row -->
                  	<div class="row">
                        <div class="col-xs-12 invoice-header">
                          	<h1>
                                <i class="fa fa-globe"></i> Cashier
                                <small class="pull-right">Date: <?php echo date('m/d/Y',strtotime($main['trans_date']));?></small>
                            </h1>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                          	CUSTOMER:
                          	<address>
                                <strong><?php echo $main['customer_name'];?></strong>
                            </address>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                            PAYMENT STATUS:
                            <address>
                                <?php 
                                    if($main['payment_status'] == 'UNPAID') { 
                                ?>
                                <span class="label label-sm label-warning">UNPAID</span>
                                <?php 
                                    }
                                    if($main['payment_status'] == 'PAID'){
                                ?>
                                <span class="label label-sm label-success">PAID</span>
                                <?php 
                                    }
                                ?>    
                            </address>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                          <b>TRANS NO: <?php echo $main['trans_no'];?></b>
                          <br>
                          <br>
                          <b>ORDER NO: <?php echo $main['order_no'];?></b>
                          <br>
                          <br>
                          <b>DISCOUNT: <?php echo number_format(round($main['discount'],2),2);?></b>
                          <br>
                          <br>
                          <b>DUE: <?php echo number_format(round($main['due'],2),2);?></b>
                          <br>
                          <br>
                          <b>AMOUNT PAID: <?php echo number_format(round($main['amount_paid'],2),2);?></b>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->

                    <div class="ln-solid"></div>

                    <!-- Table row -->
                    <div class="row">
                        <div class="col-xs-12 table">
                          	<table class="table table-striped table-responsive">
                            	<thead>
                              		<tr>
                                		<th style="text-align:center;">ITEM NAME</th>
                                		<th style="text-align:center;">QUANTITY</th>
                                		<th style="text-align:center;">PRICE</th>
                                		<th style="text-align:center;">AMOUNT</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			if($details > 0){
                              				foreach($details as $row){
                              		?>
                              		<tr>
                              			<td><?php if(!empty($row['notes'])){ echo $row['notes']; }else{ echo $row['item_name']; }?></td>
                              			<td style="text-align:center;"><?php echo $row['qty'];?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['price'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['amount'],2),2);?></td>
                              		</tr>
                              		<?php
                                            }
                              			}else{
                              		?>
                              		<tr>
                              			<td colspan="4" style="text-align:center;"><strong>No Data Available!</strong></td>
                              		</tr>
                              		<?php
                              			}
                              		?>
                            	</tbody>
                              <tfoot>
                                  <tr>
                                    <td colspan="3" style="text-align:right;"><strong>TOTAL AMOUNT:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($main['total'],2),2);?></strong></td>
                                  </tr>
                              </tfoot>
                          	</table>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </section>
            </div>
        </div>
    </div>
</div>