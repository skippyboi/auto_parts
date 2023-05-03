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
                                <i class="fa fa-globe"></i> Stock Card
                                <small class="pull-right">Branch: <?php echo $branch['branch_name'];?></small>
                            </h1>
                            <a id="print_stock_card" class="pointer" data-id="<?php echo $item_id;?>" data-branchid="<?php echo $branch_id;?>" data-mode="<?php echo $mode;?>"><button class="btn btn-primary btn-round btn-xs">Print</button></a>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                          	<b>ITEM NAME: <span style="color:blue;"><?php echo $name;?></span></b>
                            <br>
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
                          <b>CURRENT QTY: <span style="color:red;"><?php echo $qty;?></span></b>
                          <br>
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
                                		<th style="text-align:center;">REMARKS</th>
                                        <th style="text-align:center;display:none;">COST PRICE</th>
                                        <th style="text-align:center;display:none;">SELLING PRICE</th>
                                        <th style="text-align:center;">BIN LOCATION</th>
                                		<th style="text-align:center;">IN</th>
                                		<th style="text-align:center;">OUT</th>
                                        <th style="text-align:center;">BALANCE</th>
                                        <th style="text-align:center;">TRANS TYPE</th>
                                        <th style="text-align:center;">STATUS</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			if($list > 0){
                              				$balance = 0;
                                      foreach($list as $row){
                                        if($row['trans_type'] == 'RECEIVING'){
                                          $balance = $balance + $row['in_qty'];
                                        }elseif($row['trans_type'] == 'SALES'){
                                          $balance = $balance - $row['out_qty'];
                                        }elseif($row['trans_type'] == 'TRANSFER'){
                                          $balance = $balance - $row['out_qty'];
                                        }elseif($row['trans_type'] == 'WITHDRAW'){
                                          $balance = $balance - $row['out_qty'];
                                        }elseif($row['trans_type'] == 'RETURN RECEIVING'){
                                          $balance = $balance - $row['out_qty'];
                                        }elseif($row['trans_type'] == 'RETURN SALES'){
                                          $balance = $balance + $row['in_qty'];
                                        }elseif($row['trans_type'] == 'FORWARD'){
                                          $balance = $balance + $row['in_qty'];
                                        }elseif($row['trans_type'] == 'RETURN'){
                                          $balance = $balance + $row['in_qty'];
                                        }elseif($row['trans_type'] == 'CASHIER'){
                                          $balance = $balance - $row['out_qty'];
                                        }
                              		?>
                              		<tr>
                              			<td style="text-align:center;text-decoration:underline;" class="view_details pointer" data-id="<?php echo $row['trans_id'];?>" data-type="<?php echo $row['trans_type'];?>"><?php echo $row['trans_no'];?></td>
                              			<td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                              			<td>
                                      <?php
                                        echo $row['remarks'];
                                      ?>
                                    </td>
                                    <td style="text-align:right;display:none;">
                                      <?php 
                                        if($row['trans_type'] == 'RECEIVING'){
                                          if($this->session->userdata('user_type') == 'ADMIN'){
                                            echo number_format($row['price'],2);
                                          }else{
                                            echo number_format($row['cost_price'],2);  
                                          }
                                        }else{
                                          if($this->session->userdata('user_type') == 'ADMIN'){
                                            echo number_format($row['price'],2);
                                          }else{
                                            echo '0.00';
                                          }
                                        }
                                      ?>
                                    </td>
                                    <td style="text-align:right;display:none;">
                                      <?php
                                        if($row['trans_type'] == 'SALES'){
                                          if(!empty($row['selling_price'])){
                                            echo number_format($row['selling_price'],2);
                                          }else{
                                            echo '<font style="color:blue;">'.number_format($row['bundled_price'],2).'</font>';
                                          }
                                        }else{
                                          echo '0.00';
                                        }
                                      ?>
                                    </td>
                                    <td style="text-align:center;"><?php echo $row['bin_location'];?></td>
                              			<td style="text-align:center;"><?php echo $row['in_qty'];?></td>
                              			<td style="text-align:center;"><?php echo $row['out_qty'];?></td>
                                        <td style="text-align:center;"><?php echo $balance;?></td>
                                        <td style="text-align:center;"><?php echo $row['trans_type'];?></td>
                                        <td style="text-align:center;"><span class="btn btn-xs btn-round btn-danger"><?php echo $row['status'];?></span></td>
                              		</tr>
                              		<?php
                              				}
                              			}else{
                              		?>
                              		<tr>
                              			<td colspan="6" style="text-align:center;"><strong>No Data Available!</strong></td>
                              		</tr>
                              		<?php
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
    </div>
</div>

<script type="text/javascript">
$(document).ready(function(){
  $('body').on('click','.view_details',function(){
    var id = $(this).attr('data-id');
    var type = $(this).attr('data-type');

    if(type == 'SALES'){
      $.fancybox.showLoading();
      $.post(base_url+'sales/sales_items_details',{id:id},function(response){
        $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
      });
    }

    if(type == 'TRANSFER'){
      $.fancybox.showLoading();
      $.post(base_url+'transfer/transfer_items_details',{id:id},function(response){
        $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
      });
    }

    if(type == 'WITHDRAW'){
      $.fancybox.showLoading();
      $.post(base_url+'withdraw/withdraw_items_details',{id:id},function(response){
        $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
      });
    }
  });

  $('#print_stock_card').on('click',function(){
    var item_id = $(this).attr('data-id');
    var branch_id = $(this).attr('data-branchid');
    var mode = $(this).attr('data-mode');

    window.open(base_url+'inventory/print_stock_card/'+item_id+'/'+branch_id+'/'+mode,'_blank');
  });
});
</script>