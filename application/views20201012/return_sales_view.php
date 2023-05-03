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
                                <i class="fa fa-globe"></i> RETURN INVOICE
                                <small class="pull-right">Date: <?php echo date('m/d/Y',strtotime($list_main['sales_order_date']));?></small>
                            </h1>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                          	CUSTOMER:
                          	<address>
                                <strong><?php echo $list_main['customer_name'];?></strong>
                                <br><?php echo $list_main['address'];?>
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
                          <b>SALES NO: <?php echo $list_main['sales_order_no'];?></b>
                          <br>
                          <br>
                          <b>REFERENCE NO:</b> <?php echo $list_main['reference_no'];?>
                          <br>
                          <b>TOTAL AMOUNT:</b> <?php echo number_format(round($list_main['total_amount'],2),2);?>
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
                                		<th style="text-align:center;">DISCOUNT</th>
                                		<th style="text-align:center;">AMOUNT</th>
                                    <th style="text-align:center;">RETURN QTY</th>
                                    <th style="text-align:center;">CONDITION TYPE</th>
                                    <th style="text-align:center;">REASON</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			$total_amount = 0.00;
                              			if($list_detail > 0){
                              				foreach($list_detail as $row){
                              					$total_amount += $row['total_price'];
                              		?>
                              		<tr>
                              			<td><?php echo $row['item_name'];?></td>
                              			<td style="text-align:center;"><?php echo $row['qty'];?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['unit_price'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                                    <td style="text-align:center;"><input type="text" class="return_qty" data-id="<?php echo $list_main['id'];?>" data-qty="<?php echo $row['qty'];?>" data-itemid="<?php echo $row['item_id'];?>" data-price="<?php echo $row['unit_price'];?>" data-discount="<?php echo $row['discount_amount'];?>" data-branch="<?php echo $list_main['branch_id'];?>" data-tprice="<?php echo $row['total_price'];?>" data-customer="<?php echo $list_main['customer_id'];?>" data-vatsales="<?php echo $row['vat_sales'];?>" data-vat="<?php echo $row['vat'];?>" data-tvatsales="<?php echo $list_main['total_vat_sales'];?>" data-tvat="<?php echo $list_main['total_vat'];?>" data-division="<?php echo $list_main['division_id'];?>" data-total="<?php echo $list_main['total_amount'];?>" data-rqty="<?php echo $row['return_qty'];?>" style="width:30%;text-align:center;" value="0" /></td>
                              		  <td style="text-align:center;">
                                      <select class="condition">
                                        <option value="DAMAGED">DAMAGED</option>
                                        <option value="GOOD">GOOD</option>
                                        <option value="OTHERS">OTHERS</option>
                                      </select>
                                    </td>
                                    <td style="text-align:center;"><input type="text" class="reason" style="width:100%;" value="" /></td>
                                  </tr>
                              		<?php
                              				}
                              			}else{
                              		?>
                              		<tr>
                              			<td colspan="8" style="text-align:center;"><strong>No Data Available!</strong></td>
                              		</tr>
                              		<?php
                              			}
                              		?>
                            	</tbody>
                              <tfoot>
                                  <tr>
                                    <td colspan="7" style="text-align:right;"><strong>TOTAL VAT SALES:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($list_main['total_vat_sales'],2),2);?></strong></td>
                                  </tr>
                                  <tr>
                                    <td colspan="7" style="text-align:right;"><strong>TOTAL VAT:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($list_main['total_vat'],2),2);?></strong></td>
                                  </tr>
                                  <tr>
                                    <td colspan="7" style="text-align:right;"><strong>TOTAL AMOUNT:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($total_amount,2),2);?></strong></td>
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