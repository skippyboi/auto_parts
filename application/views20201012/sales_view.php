<!--page content -->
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
                        <input type="hidden" id="sales_id" value="<?php echo $sales_id?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="customer" class="select2" style="width:380px;">
                                            <option value="0">Select</option>
                                            <?php foreach($customer as $row): ?>
                                                <option value="<?php echo $row['id']; ?>" <?php if(!empty($list_main)){ if($list_main['customer_id'] == $row['id']){ ?>selected="selected"<?php }} ?>><?php echo $row['customer_name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="address" name="address" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo $list_main['address']; } ?>" readonly="readonly" style="width:400px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="contact_no" name="contact_no" class="form-control col-md-7 col-xs-12" readonly="readonly">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Particulars</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="remarks" name="remarks" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo $list_main['remarks']; } ?>" style="width:400px;" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer PO No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="po_no" name="po_no" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo $list_main['customer_po_no']; } ?>" style="width:400px;" />
                                    </div>
                                </div>

                                <?php if($this->uri->segment(2) == 'quotation'){ ?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Lead Time</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="lead_time" name="lead_time" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo date('m/d/Y',strtotime($list_main['lead_time'])); }else{ echo '';} ?>" style="width:400px;" />
                                    </div>
                                </div>
                                <?php  } ?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">* Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="type" class="form-control col-md-7 col-xs-12">
                                            <option value="REGULAR" <?php if(!empty($list_main)){ if($list_main['type'] == 'REGULAR'){ ?>selected="selected"<?php } }else{ ?>selected="selected"<?php } ?>>REGULAR PRICE</option>
                                            <option value="SI" <?php if(!empty($list_main)){ if($list_main['type'] == 'SI'){ ?>selected="selected"<?php } } ?>>CASH SI PRICE</option>
                                            <option value="DR" <?php if(!empty($list_main)){ if($list_main['type'] == 'DR'){ ?>selected="selected"<?php } } ?>>CASH DR PRICE</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Branch</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="trans_branch" class="form-control col-md-7 col-xs-12">
                                            <option value="0">- Select Transaction Branch -</option>
                                            <?php
                                                if(!empty($setup_branches)){
                                                    foreach($setup_branches as $row){
                                            ?>
                                            <option value="<?php echo $row->id;?>" <?php if(!empty($list_main)){ if($list_main['trans_branch_id'] == $row->id){ ?>selected="selected"<?php } }else{ if($this->session->userdata('branch_id') == $row->id){ ?>selected="selected"<?php } } ?>><?php echo $row->branch_name.' ('.$row->branch_code.')';?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <?php
                                    if($this->uri->segment(2) != 'quotation'){
                                ?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Sales Agent</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="sales_agent" class="form-control col-md-7 col-xs-12">
                                            <option value="0">- Select Sales Agent -</option>
                                            <?php
                                                if(!empty($setup_user)){
                                                    foreach($setup_user as $row){
                                            ?>
                                            <option value="<?php echo $row->id;?>" <?php if(!empty($list_main)){ if($list_main['sales_agent_id'] == $row->id){ ?>selected="selected"<?php } }else{ if($this->session->userdata('userid') == $row->id){ ?>selected="selected"<?php } } ?>><?php echo $row->lastname.', '.$row->firstname;?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <?php
                                    }
                                ?>

                                <div class="form-group">
                                    <div class="col-md-12 col-sm-6 col-xs-12" style="margin-top: 5px">
                                        <input type="text" id="qr-item-selection" class="form-control" placeholder="Search Item">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="date" class="form-control col-md-7 col-xs-12 date-picker" style="text-align:center;" value="<?php if(!empty($list_main)){ echo date('m/d/Y',strtotime($list_main['sales_order_date'])); }else{ echo date('m/d/Y'); } ?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Terms</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="terms" name="due_date" class="form-control">
                                            <option value="0" <?php if(!empty($list_main)){ if($list_main['terms'] == '0'){ ?>selected="selected"<?php }} ?> >C.O.D.</option>
                                            <option value="3" <?php if(!empty($list_main)){ if($list_main['terms'] == '3'){ ?>selected="selected"<?php }} ?> >3 Days</option>
                                            <option value="5" <?php if(!empty($list_main)){ if($list_main['terms'] == '5'){ ?>selected="selected"<?php }} ?> >5 Days</option>
                                            <option value="7" <?php if(!empty($list_main)){ if($list_main['terms'] == '7'){ ?>selected="selected"<?php }} ?> >7 Days</option>
                                            <option value="15" <?php if(!empty($list_main)){ if($list_main['terms'] == '15'){ ?>selected="selected"<?php }} ?> >15 Days</option>
                                            <option value="30" <?php if(!empty($list_main)){ if($list_main['terms'] == '30'){ ?>selected="selected"<?php }} ?> >30 Days</option>
                                            <option value="60" <?php if(!empty($list_main)){ if($list_main['terms'] == '60'){ ?>selected="selected"<?php }} ?> >60 Days</option>
                                            <option value="90" <?php if(!empty($list_main)){ if($list_main['terms'] == '90'){ ?>selected="selected"<?php }} ?> >90 Days</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Due Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="due_date" name="due_date" value="<?php if(!empty($list_main)){ echo date('m/d/Y',strtotime($list_main['due_date'])); } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">SI No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="reference_no" name="reference_no" value="<?php if(!empty($list_main)){ echo $list_main['reference_no']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Commission</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="commission" name="commission" value="<?php if(!empty($list_main)){ echo number_format(round($list_main['commission'],2),2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Total Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_amount" name="total_amount" value="<?php if(!empty($list_main)){ echo number_format(round($list_main['total_amount'],2),2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" readonly="readonly" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Amount Net of Vat</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_vat_sales" name="total_vat_sales" value="<?php if(!empty($list_main)){ echo number_format(round($list_main['total_vat_sales'],2),2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Total Vat</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_vat" name="total_vat" value="<?php if(!empty($list_main)){ echo number_format(round($list_main['total_vat'],2),2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="panel panel-warning">   
                        <div class="panel-heading">
                            ITEMS
                            &nbsp;
                            <select name="" id="category" class="select2" style="width:380px;">
                                <option value="0">Select Category</option>
                                <?php foreach($setup_category as $row): ?>
                                    <option value="<?php echo $row->id; ?>"><?php echo $row->category_name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                       <!--  <center>
                            <div class="form-group" style="width:100%; ">
                                <input type="text" id="e24" style="width:50%;" placeholder="Search Item"><input type="text" id="e25" style="width:50%;" placeholder="Search Item Code">
                            </div>
                        </center> -->                        
                        <table class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th style="text-align:center;width:10px;"></th>
                                    <th style="text-align:center;">ITEM NAME</th>
                                    <th style="text-align:center;">QTY</th>
                                    <th style="text-align:center;">PRICE</th>
                                    <th style="text-align:center;">DISCOUNT</th>
                                    <th style="text-align:center;">AMOUNT</th>
                                    <th style="display:none;">DISCOUNT AMOUNT</th>
                                    <th style="display:none;">DISCOUNT PERCENTAGE</th>
                                    <th style="display:none;">DISCOUNT TOTAL</th>
                                    <th style="display:none;">VAT SALES</th>
                                    <th style="display:none;">VAT</th>
                                    <th style="display:none;"></th>
                                    <th style="display:none;"></th>
                                </tr>               
                            </thead>
                        
                            <tbody class="item_contents">
                                <?php
                                    if(!empty($list_detail)){
                                        if(count($list_detail) > 0){
                                            foreach($list_detail as $row){
                                ?>
                                <tr>
                                    <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row['item_id'];?>" data-nettotal="<?php echo $row['total_price'];?>" data-from="0" data-generated="<?php echo $row['date_generated'];?>" data-vatsales="<?php echo $row['vat_sales'];?>" data-vat="<?php echo $row['vat'];?>" data-misc="<?php echo $row['misc_item'];?>" class="fa fa-close"></span></td>
                                    <td><?php echo $row['item_name'];?></td>
                                    <td style="text-align:center;"><?php echo $row['qty'];?></td>
                                    <td style="text-align:right;"><?php echo number_format(round($row['unit_price'],2),2);?></td>
                                    <td style="text-align:right;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
                                    <td style="text-align:right;"><?php echo number_format(round($row['total_price'],2),2);?></td>
                                    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_amount'],2),2);?></td>
                                    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_percentage'],2),2);?></td>
                                    <td style="text-align:right;display:none;"><?php echo number_format(round($row['discount_amount'] * $row['qty'],2),2);?></td>
                                    <td style="text-align:right;display:none;"><?php echo number_format(round($row['vat_sales'],2),2);?></td>
                                    <td style="text-align:right;display:none;"><?php echo number_format(round($row['vat'],2),2);?></td>
                                    <td style="display:none;" data-refid="0"><?php echo $row['is_bundled'];?></td>
                                    <td style="display:none;" data-miscid="0"><?php echo $row['misc_item']; ?></td>
                                </tr>
                                <?php
                                                if(!empty($list_bundled)){
                                                    if(count($list_bundled) > 0){
                                                        foreach($list_bundled as $rw){
                                                            if($rw['item_id'] == $row['item_id']){
                                ?>
                                <tr style="color:blue;bgcolor:gray;">
                                    <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $rw['item_id_bundled'];?>" data-nettotal="0" data-from="0" data-generated="0" data-vatsales="0" data-vat="0" class="fa fa-close"></span></td>
                                    <td><?php echo $rw['item_name_bundled'];?></td>
                                    <td style="text-align:center;"><?php echo $row['qty'];?></td>
                                    <td style="text-align:right;">0.00</td>
                                    <td style="text-align:right;">0.00</td>
                                    <td style="text-align:right;">0.00</td>
                                    <td style="text-align:right;display:none;">0.00</td>
                                    <td style="text-align:right;display:none;">0</td>
                                    <td style="text-align:right;display:none;">0.00</td>
                                    <td style="text-align:right;display:none;">0.00</td>
                                    <td style="text-align:right;display:none;">0.00</td>
                                    <td style="display:none;" data-refid="<?php echo $rw['item_id'];?>">OTHERS</td>
                                </tr>
                                <?php
                                                            }
                                                        }
                                                    }
                                                }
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
                                <input type="hidden" id="is_bundled" name="is_bundled" />
                                <input type="hidden" id="current_qty" name="current_qty" />
								<table style="width:500px" class="table" style="font-size:20px">
									<tbody>
                                        <tr hidden id="confirm">
                                            <td class="text-right" width="150px">Username:<br/><br/><br/>
                                            Password: </td>
                                            <th colspan = "3"><input type="text" placeholder = "username" id="username" class="form-control"><br/><input type="password" id="password" placeholder="password" class="form-control"><br/>
                                            </th>
                                            <td id="" colspan="3"><input id="proceed" type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
                                        </tr>
										<tr>
											<td class="text-right" width="150px">Item Name : </td>
											<th id="item_name" colspan="3"></th>							
										</tr>
										<tr>
											<td class="text-right">Unit : </td>
											<th id="unit_measure" colspan="3"></th>
										</tr>
                                        <tr>
                                            <td class="text-right">&nbsp;Prices : </td>
                                            <th id="" colspan="3">
                                                <div class="input-group">
                                                    <span id="currency_amt" class="input-group-addon">PHP</span>
                                                        <input type="text" class="form-control" id="prices">
                                                        <input type="text" id="hideprice" hidden>
                                                        <span id="notice" style="color:red;"></span>
                                                </div>
                                                <select name="" id="mtype" class="form-control col-md-7 col-xs-12">
                                                    <option value="REGULAR" selected="selected">REGULAR PRICE</option>
                                                    <option value="SI">CASH SI PRICE</option>
                                                    <option value="DR">CASH DR PRICE</option>
                                                </select>                                         
                                            </th>
                                        </tr>
										<tr>
											<td class="text-right">Discount : </td>
											<th><input type="text" id="discount" class="form-control" value='0.00' <?php if($this->session->userdata('user_type') == 'USER'){ ?>disabled="disabled"<?php } ?> /></th>
										</tr>
                                        <tr>
                                            <td class="text-right">Stocks : </td>
                                            <th id="stocks" colspan="3"></th>
                                        </tr>					
										<tr>
											<td class="text-right">Quantity : </td>
											<td id="" colspan="3"><input type="text" class="form-control numbers_only" id="qty"></td>
										</tr>
										<tr>
											<td class="text-right">Net Total : </td>
											<td id="net_total" colspan="3" style="color:blue;"></td>
										</tr>
                                        <tr>
                                            <td class="text-right">Amount Net of Vat</td>
                                            <td id="vat_sales" colspan="3" style="color:green;"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Vat</td>
                                            <td id="vat" colspan="3" style="color:brown;"></td>
                                        </tr>
										<tr>
											<td class="text-right"> </td>
                                            <td id="pro" colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
										</tr>
									</tbody>
								</table>
						</div>
						</form>

						<form action="" id="form6">
						<div class="form-group">	

								<input type="hidden" id="misc_item_no" name="item_no" />
                                <input type="hidden" id="misc_is_bundled" name="is_bundled" />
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
											<th id="misc_unit_measure" colspan="3"><input type="text" class="form-control" id="misc_unit"></th>
										</tr>
                                        <tr>
                                            <td class="text-right">&nbsp;Prices : </td>
                                            <th id="" colspan="3">
                                                <div class="input-group">
                                                    <span id="misc_currency_amt" class="input-group-addon">PHP</span>
                                                    <input type = "text" class="form-control numbers_only" id = "misc_prices">
                                                </div>                          
                                            </th>
                                        </tr>
										<tr>
											<td class="text-right">Discount : </td>
											<th><input type="text" id="misc_discount" class="form-control" value='0.00' <?php if($this->session->userdata('user_type') == 'USER'){ ?>readonly="readonly"<?php } ?> /></th>
										</tr>					
										<tr>
											<td class="text-right">Quantity : </td>
											<td id="" colspan="3"><input type="text" class="form-control numbers_only" id="misc_qty"></td>
										</tr>
										<tr>
											<td class="text-right">Net Total : </td>
											<td id="misc_net_total" colspan="3" style="color:blue;"></td>
										</tr>
                                        <tr>
                                            <td class="text-right">Vat Sales</td>
                                            <td id="misc_vat_sales" colspan="3" style="color:green;"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Vat(12%)</td>
                                            <td id="misc_vat" colspan="3" style="color:brown;"></td>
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
                                            }elseif($method == 'MODIFYM'){
                                        ?>
                                        <button type="button" id="updatem" class="btn btn-round btn-primary">Update</button>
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