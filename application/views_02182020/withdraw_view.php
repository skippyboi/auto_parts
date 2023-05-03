<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
				<div class="input-group">
					
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>

	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
        			<div class="x_title">
        			</div>

                    <form id="form3" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="withdraw_id" value="<?php echo $withdraw_id?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="date" class="form-control col-md-7 col-xs-12 date-picker" style="text-align:center;" value="<?php if(!empty($list_main)){ echo date('m/d/Y',strtotime($list_main['trans_date'])); }else{ echo date('m/d/Y'); } ?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="customer" class="select2" style="width:250px;">
                                            <option value="0">Select</option>
                                            <?php foreach($customer as $row): ?>
                                                <option value="<?php echo $row['id']; ?>" <?php if(!empty($list_main)){ if($list_main['customer_id'] == $row['id']){ ?>selected="selected"<?php }} ?>><?php echo $row['customer_name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="reference_no" name="reference_no" value="<?php if(!empty($list_main)){ echo $list_main['reference_no']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Requested By</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="requested_by" name="requested_by" value="<?php if(!empty($list_main)){ echo $list_main['requested_by']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Remarks</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="remarks" name="remarks" value="<?php if(!empty($list_main)){ echo $list_main['remarks']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12 col-sm-6 col-xs-12" style="margin-top: 5px">
                                        <input type="text" id="qr-item-selection" class="form-control" placeholder="Search Item">
                                    </div>
                                </div>
                            </div>                            

                            <div class="col-md-6">
                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="terms" name="due_date" class="form-control">
                                            <option value="0" <?php if(!empty($list_main)){ if($list_main['terms'] == '0'){ ?>selected="selected"<?php }} ?> >Select Type</option>
                                            <?php
                                                if(!empty($withdraw)){
                                                    foreach($withdraw as $row){
                                            ?>
                                            <option value="<?php echo $row['withdraw_type']; ?>" <?php if(!empty($list_main)){ if($list_main['terms'] == $row['withdraw_type']){ ?>selected="selected"<?php }} ?> ><?php echo $row['withdraw_type']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Product Code</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="product_code" name="product_code" value="<?php if(!empty($list_main)){ echo $list_main['product_code']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Product Foreman</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="project_foreman" name="project_foreman" value="<?php if(!empty($list_main)){ echo $list_main['project_foreman']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                
                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Total Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_amount" name="total_amount" value="<?php if(!empty($list_main)){ echo number_format(round($list_main['total_amount'],2),2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="panel panel-warning">   
                        <div class="panel-heading">ITEMS</div>
                        <!-- <center>
                            <div class="form-group" style="width:100%;">
                                <input type="text" id="e24" style="width:50%;" placeholder="Search Item"><input type="text" id="e25" style="width:50%;" placeholder="Search Item Code">
                            </div>
                        </center> -->                        
                        <table class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th style="text-align:center;width:10px;"></th>
                                    <th style="text-align:center;">ITEM NAME</th>
                                    <th style="text-align:center;">QTY</th>
                                    <th style="text-align:center;display:none;">PRICE</th>
                                    <th style="text-align:center;display:none;">AMOUNT</th>
                                </tr>               
                            </thead>
                        
                            <tbody class="item_contents">
                                <?php
                                    if(!empty($list_detail)){
                                        if(count($list_detail) > 0){
                                            foreach($list_detail as $row){
                                ?>
                                <tr>
                                    <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row['item_id'];?>" data-from="<?php echo $row['location_from'];?>" data-generated="<?php echo $row['date_generated'];?>" class="fa fa-close"></span></td>
                                    <td><?php echo $row['item_name'];?></td>
                                    <td class="edit_qty" style="text-align:center;"><?php echo $row['qty'];?></td>
                                    <td class="edit_price" style="text-align:right;display:none;"><?php echo number_format(round($row['price'],2),2);?></td>
                                    <td class="edit_total" style="text-align:right;display:none;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                                </tr>
                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </tbody>                            
                        </table>
                    </div>

					<div style="display:none" id="container_div1">
						<form action="" id="form5">
						<div class="form-group">	

								<input type="hidden" id="item_no" name="item_no" />
								<table style="width:500px" class="table" style="font-size:20px">
									<tbody>
										<tr>
											<td class="text-right" width="150px">Item Name : </td>
											<th id="item_name" colspan="3"></th>							
										</tr>
										<tr>
											<td class="text-right">Unit : </td>
											<th id="unit_measure" colspan="3"></th>
										</tr>
										<tr>
											<td class="text-right">Stocks : </td>
											<th id="current_qty" style="color:red;"></th>
										</tr>
										<tr>
											<td class="text-right"><input type="checkbox" id="for_update_price" style="display:none;" />&nbsp;Price : </td>
											<th id="" colspan="3">
												<div class="input-group">
													<span id="currency_amt" class="input-group-addon">PHP</span>
													<input type="text" id="price" class="form-control">	
												</div>							
											</th>
										</tr>
										<tr style="display:none;">
											<td class="text-right">Discount : </td>
											<th><input type="text" id="discount" class="form-control" value='0.00' /></th>
										</tr>					
										<tr>
											<td class="text-right">Quantity : </td>
											<td id="" colspan="3"><input type="text" class="form-control numbers_only" id="qty"></td>
										</tr>
										<tr style="display:none;">
											<td class="text-right">Net Total : </td>
											<td id="net_total" colspan="3" style="color:blue;"></td>
										</tr>
										<tr>
											<td class="text-right"> </td>
											<td id="" colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
										</tr>
									</tbody>
								</table>
						</div>
						</form>

                        <form action="" id="form6">
                        <div class="form-group">    

                                <input type="hidden" id="misc_item_no" name="misc_item_no" />
                                <input type="hidden" id="is_misc" name="is_misc" />
                                <table style="width:500px" class="table" style="font-size:20px">
                                    <tbody>
                                        <tr>
                                            <td class="text-right" width="150px">Item Name : </td>
                                            <th id="misc_item_name" colspan="3"><input type="text" class="form-control" id="misc_item"></th>                            
                                        </tr>
                                        <tr>
                                            <td class="text-right" width="150px">Misc Name : </td>
                                            <th id="misc_name" colspan="3"><input type="text" class="form-control" id="misc_desc"></th>                            
                                        </tr>
                                        <tr>
                                            <td class="text-right">Unit : </td>
                                            <th id="misc_unit_measure" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right"><input type="checkbox" id="for_update_price" style="display:none;" />&nbsp;Price : </td>
                                            <th id="" colspan="3">
                                                <div class="input-group">
                                                    <span id="currency_amt" class="input-group-addon">PHP</span>
                                                    <input type="text" id="misc_price" class="form-control"> 
                                                </div>                          
                                            </th>
                                        </tr>
                                        <tr style="display:none;">
                                            <td class="text-right">Discount : </td>
                                            <th><input type="text" id="misc_discount" class="form-control" value='0.00' /></th>
                                        </tr>                   
                                        <tr>
                                            <td class="text-right">Quantity : </td>
                                            <td id="" colspan="3"><input type="text" class="form-control numbers_only" id="misc_qty"></td>
                                        </tr>
                                        <tr style="display:none;">
                                            <td class="text-right">Net Total : </td>
                                            <td id="misc_net_total" colspan="3" style="color:blue;"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right"> </td>
                                            <td id="" colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        </form>
					</div>                    

                    <form id="form4" class="form-horizontal form-label-left">
                        <div class="row">
                            <div class="col-md-6">
                                &nbsp;
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div style="text-align:right;">
                                        <?php
                                            if($method == 'SAVE'){
                                        ?>
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <?php
                                            }elseif($method == 'MODIFY'){
                                        ?>
                                        <button type="button" id="update" class="btn btn-round btn-primary">Update</button>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content