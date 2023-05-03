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
                                <i class="fa fa-globe"></i> Payment
                                <small class="pull-right">Date: <?php echo date('m/d/Y',strtotime($list_main['trans_date']));?></small>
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
                          <b>TRANS NO: <?php echo $list_main['trans_no'];?></b>
                          <br>
                          <br>
                          <b>PAYMENT AMOUNT:</b> <?php echo number_format(round($list_main['payment_amount'],2),2);?>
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
                                		<th style="text-align:center;">TRANS NO</th>
                                		<th style="text-align:center;">TRANS DATE</th>
                                    <th style="text-align:center;">REF NO</th>
                                    <th style="text-align:center;">PARTICULARS</th>
                                		<th style="text-align:center;">AMOUNT DUE</th>
                                		<th style="text-align:center;">PAID AMOUNT</th>
                                    <th style="text-align:center;">SALES AGENT</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			$total_amount = 0.00;
                                    $total_paid = 0.00;
                              			if($list_detail > 0){
                              				foreach($list_detail as $row){
                              					$total_amount += $row['total_price'];
                              		?>
                              		<tr>
                              			<td style="text-align:center;"><?php echo $row['trans_no'];?></td>
                              			<td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                                    <td style="text-align:center;"><?php echo $row['ref_no'];?></td>
                                    <td><?php echo $row['remarks'];?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                              			<td style="text-align:right;"><?php echo number_format(round($row['price_paid'],2),2);?></td>
                                    <td><?php echo $row['sales_agent'];?></td>
                              		</tr>
                              		<?php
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
                                    <td colspan="5" style="text-align:right;"><strong>TOTAL AMOUNT:</strong></td>
                                    <td style="text-align:right;"><strong><?php echo number_format(round($list_main['payment_amount'],2),2);?></strong></td>
                                    <td>&nbsp;</td>
                                  </tr>
                              </tfoot>
                          	</table>

                            <div style="height:15px;"></div>

                            <?php
                              if($list_main['has_check'] == '1' || $list_main['payment_type'] == 'BANK-BANK'){
                            ?>
                            <table class="table table-striped table-responsive">
                              <thead>
                                  <tr>
                                    <th style="text-align:center;">BANK</th>
                                    <th style="text-align:center;">CHECK NO</th>
                                    <th style="text-align:center;">CHECK DATE</th>
                                    <th style="text-align:center;">CHECK AMOUNT</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php
                                    if($list_check_detail > 0){
                                      foreach($list_check_detail as $row){
                                  ?>
                                  <tr>
                                    <td style="text-align:center;"><?php echo $row['bank'];?></td>
                                    <td style="text-align:center;"><?php echo $row['check_no'];?></td>
                                    <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['check_date']));?></td>
                                    <td style="text-align:center;"><?php echo number_format(round($row['check_amount'],2),2);?></td>
                                  </tr>
                                  <?php
                                      }
                                    }
                                  ?>
                              </tbody>
                            </table>
                            <?php
                              }
                            ?>

                            <?php
                              if($list_payment_account_detail > 1){
                            ?>
                            <table class="table table-striped table-responsive">
                              <thead>
                                  <tr>
                                    <th style="text-align:center;">PAYMENT ACCOUNT</th>
                                    <th style="text-align:center;">AMOUNT</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php
                                    if($list_payment_account_detail > 0){
                                      foreach($list_payment_account_detail as $row){
                                  ?>
                                  <tr>
                                    <td style="text-align:center;"><?php echo $row['payment_account'];?></td>
                                    <td style="text-align:center;"><?php echo number_format(round($row['amount'],2),2);?></td>
                                  </tr>
                                  <?php
                                      }
                                    }
                                  ?>
                              </tbody>
                            </table>
                            <?php
                              }
                            ?>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </section>
            </div>
        </div>
    </div>
</div>