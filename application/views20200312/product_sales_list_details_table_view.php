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
                                <i class="fa fa-globe"></i> <?php if($type == 'SALES'){ ?>Invoice<?php }else{ ?>Quotation<?php } ?>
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
                          <br>
                          <?php if($type == 'SALES'){ ?>
                          <b>SALES AGENT:</b> <?php echo $list_main['sales_agent'];?>
                          <br>
                          <?php } ?>
                          <b>CUSTOMER PO NO.:</b> <?php echo $list_main['customer_po_no'];?>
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
                                        <th style="text-align:center;">COST PRICE</th>
                                        <th style="text-align:center;">AMOUNT COST PRICE</th>
                                		<th style="text-align:center;">QUANTITY</th>
                                		<th style="text-align:center;">PRICE</th>
                                		<th style="text-align:center;">DISCOUNT</th>
                                		<th style="text-align:center;">AMOUNT</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			$total_amount = 0.00;
                                        $total_cost_price = 0.00;
                              			if($list_detail > 0){
                              				foreach($list_detail as $row){
                              					$total_amount += $row['total_price'];
                                                $cost_price = $row['price'] * $row['qty'];

                                                $total_cost_price += $cost_price;
                              		?>
                              		<tr>
                              			<td><?php if(!empty($row['notes'])){ echo $row['notes']; }else{ echo $row['item_name']; }?></td>
                                        <td style="text-align:right;"><?php echo number_format(round($row['price'],2),2);?></td>
                                         <td style="text-align:right;"><?php echo number_format(round($cost_price,2),2);?></td>
                              			<td style="text-align:center;"><?php echo $row['qty'];?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['unit_price'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                              		</tr>
                                  <?php
                                        if($list_bundled > 0){
                                          foreach($list_bundled as $rw){
                                            if($rw['item_id'] == $row['item_id']){
                                  ?>
                                  <tr style="color:blue;">
                                    <td><?php echo $rw['item_name_bundled'];?></td>
                                    <td style="text-align:center;"></td>
                                    <td style="text-align:right;">0.00</td>
                                    <td style="text-align:right;">0.00</td>
                                    <td style="text-align:right;">0.00</td>
                                  </tr>
                              		<?php
                                            }
                                          }
                                        }
                              				}
                              			}else{
                              		?>
                              		<tr>
                              			<td colspan="7" style="text-align:center;"><strong>No Data Available!</strong></td>
                              		</tr>
                              		<?php
                              			}
                              		?>
                            	</tbody>
                              <tfoot>
                                  <tr>
                                    <td colspan="6" style="text-align:right;"><strong>TOTAL VAT SALES:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($list_main['total_vat_sales'],2),2);?></strong></td>
                                  </tr>
                                  <tr>
                                    <td colspan="6" style="text-align:right;"><strong>TOTAL VAT:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($list_main['total_vat'],2),2);?></strong></td>
                                  </tr>
                                  <tr>
                                    <td colspan="2" style="text-align:right;"><strong>TOTAL COST PRICE:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($total_cost_price,2),2);?></strong></td>
                                    <td colspan="3" style="text-align:right;"><strong>TOTAL AMOUNT:</strong></td>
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