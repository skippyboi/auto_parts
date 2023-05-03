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
                                <i class="fa fa-globe"></i> Order Slip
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
                          <!-- To
                          <address>
                                          <strong>John Doe</strong>
                                          <br>795 Freedom Ave, Suite 600
                                          <br>New York, CA 94107
                                          <br>Phone: 1 (804) 123-9876
                                          <br>Email: jon@ironadmin.com
                                      </address> -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                          <b>TRANS NO: <?php echo $main['trans_no'];?></b>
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