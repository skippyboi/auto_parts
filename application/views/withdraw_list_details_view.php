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
                                <i class="fa fa-globe"></i> Withdraw
                                <small class="pull-right">Date: <?php echo date('m/d/Y',strtotime($list_main['trans_date']));?></small>
                            </h1>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                            <b>CUSTOMER NAME: <?php echo $list_main['customer_name'];?></b>
                            <br>
                            <b>PARTICULARS:</b> <input type="text" id="remarks" value="<?php echo $list_main['remarks'];?>" /><button type="button" id="update_remarks" class="btn btn-primary btn-xs btn-round" data-id="<?php echo $list_main['id'];?>">Update</button><span style="color:red;font-weight:bold;" id="update_notification"></span>
                            <br>
                            <b>PRODUCT CODE:</b> <?php echo $list_main['product_code'];?>
                            <br>
                            <b>PROJECT FOREMAN:</b> <?php echo $list_main['project_foreman'];?>
                            <br>
                            <b>REQUESTED BY:</b> <?php echo $list_main['requested_by'];?>
                            <br>
                            <b>REFERENCE NO:</b> <?php echo $list_main['reference_no'];?>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                         
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                          <b>WITHDRAW NO: <?php echo $list_main['trans_no'];?></b>
                          <br>
                          <b>TYPE:</b> <?php if($list_main['terms'] != '0'){ echo $list_main['terms']; }else{ echo ''; } ;?>
                          <!-- <br>
                          <b>TOTAL AMOUNT:</b> <?php echo number_format(round($list_main['total_amount'],2),2);?> -->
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
                                        <th style="text-align:center;">BIN LOCATION</th>
                                		<th style="text-align:center;display:none;">PRICE</th>
                                		<!-- <th style="text-align:center;">DISCOUNT</th> -->
                                		<th style="text-align:center;display:none;">AMOUNT</th>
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
                              			<td><?php if(!empty($row['notes'])){ echo $row['notes']; }else{ echo $row['item_description']; } ?></td>
                              			<td style="text-align:center;"><?php echo $row['qty'];?></td>
                                        <td style="text-align:center;"><?php echo $row['bin_location'];?></td>
                              			<td style="text-align:right;display:none;"><?php echo number_format(round($row['price'],2),2);?></td>
                              			<!-- <td style="text-align:right;"><?php echo number_format(round($row['discount_amount'],2),2);?></td> -->
                              			<td style="text-align:right;display:none;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                              		</tr>
                              		<?php
                              				}
                              			}else{
                              		?>
                              		<tr>
                              			<td colspan="2" style="text-align:center;"><strong>No Data Available!</strong></td>
                              		</tr>
                              		<?php
                              			}
                              		?>
                            	</tbody>
                              <tfoot>
                                  <tr>
                                    <td colspan="3" style="text-align:right;display:none;"><strong>TOTAL AMOUNT:</strong></td>
                                    <td style="text-align:right;display:none;"><strong><?php echo number_format(round($total_amount,2),2);?></strong></td>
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
<script type="text/javascript">
$(document).ready(function(){
    $('#update_remarks').on('click',function(){
        $.fancybox.showLoading();
        $.post(base_url+'withdraw/withdraw_update_remarks',{id:$(this).attr('data-id'),remarks:$('#remarks').val()},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                $('#update_notification').html('Successfully Updated');
            }
        }).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });
    });
});
</script>