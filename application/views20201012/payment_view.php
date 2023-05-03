<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	
	<div class="row">

    	<div class="col-md-6 col-sm-6 col-xs-6">
      		<div class="x_panel" style="height:550px;">
        		<div class="x_content">
        			<div class="x_title">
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

                    <form id="form3" class="form-horizontal form-label-left">
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" id="payment_id" value="<?php echo $payment_id; ?>" />
                                <input type="hidden" id="mode" value="<?php echo $mode;?>" />

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Payment Type</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <select id="payment_type" name="payment_type" class="select2" style="width:100%;">
                                            <option value="CASH" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'CASH'){ ?>selected="selected"<?php }} ?>>CASH</option>
                                            <option value="OFFSET" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'OFFSET'){ ?>selected="selected"<?php }} ?>>OFFSET</option>
                                            <option value="CREDIT CARD" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'CREDIT CARD'){ ?>selected="selected"<?php }} ?>>CREDIT CARD</option>
                                            <option value="CHECK" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'CHECK'){ ?>selected="selected"<?php }} ?>>CHECK</option>
                                            <option value="BANK-BANK" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'BANK-BANK'){ ?>selected="selected"<?php }} ?>>BANK-BANK</option>
                                            <option value="CASH-CHECK" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'CASH-CHECK'){ ?>selected="selected"<?php }} ?>>CASH &amp; CHECK</option>
                                            <option value="SALES RETURN" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'SALES RETURN'){ ?>selected="selected"<?php }} ?>>SALES RETURN</option>
                                            <option value="OTHERS" <?php if(!empty($list_main)){ if($list_main['payment_type'] == 'OTHERS'){ ?>selected="selected"<?php }} ?>>OTHERS</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Customer</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <select name="" id="customer" class="select2" style="width:100%;">
                                            <option value="0">Select</option>
                                            <?php foreach($customer as $row): ?>
                                                <option value="<?php echo $row['id']; ?>" <?php if(!empty($list_main)){ if($list_main['customer_id'] == $row['id']){ ?>selected="selected"<?php }} ?>><?php echo str_replace('`','',$row['customer_name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Multiple?</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="checkbox" id="check_multiple_trans" class="text-left" style="text-align:left;" value="" />

                                    </div>
                                </div> 

                                <div class="form-group">
                                    <input type="text" id="multiple_ref_no" style="width:100%;" placeholde="Select Ref No" />
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Date</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="date" class="form-control col-md-7 col-xs-12 date-picker" style="text-align:center;" value="<?php if(!empty($list_main)){ echo date('m/d/Y',strtotime($list_main['trans_date'])); } ?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Reference No</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="reference_no" name="reference_no" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo $list_main['reference_no']; } ?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Remarks</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="remarks" name="remarks" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list_main)){ echo $list_main['remarks']; } ?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="" style="color:red;font-weight:bold;">Total Due</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="total_due" name="total_due" value="<?php if(!empty($list_main)){ echo number_format($list_main['total_amount'],2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" readonly="readonly" />
                                    </div>
                                </div>

                                <!--<div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="" style="color:red;font-weight:bold;">Balance</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="total_amount" name="total_amount" data-total="<?php if(!empty($list_main)){ echo $list_main['total_amount']; }else{ echo '0.00'; } ?>" value="<?php if(!empty($list_main)){ echo number_format($list_main['total_amount'] - $list_main['payment_amount'],2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" readonly="readonly" />
                                    </div>
                                </div>-->

                                <center>
                                    <div class="form-group" style="width:500px;">
                                         <select id="payment_account" class="select2" style="width:300px;">
                                            <option value="0"> - Select Items - </option>
                                            <?php
                                                if(count($payment_accounts) > 0){
                                                    foreach($payment_accounts as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-amount="<?php echo $row['amount'];?>"><?php echo $row['payment_account']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </center>

                                <div class="form-group">
                                    <table class="table table-striped table-responsive">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:10px;"></th>
                                                <th style="text-align:center;">PAYMENT ACCOUNT</th>
                                                <th style="text-align:center;">AMOUNT</th>
                                            </tr>
                                        </thead>
                                        <tbody id="paccount_list">
                                            <?php
                                                if(!empty($list_payment_account_detail)){
                                                    foreach($list_payment_account_detail as $row){
                                            ?>
                                            <tr>
                                                <td style="text-align:center;"><span class="fa fa-close remove"></span></td>
                                                <td style="text-align:center;" data-id="<?php echo $row['payment_account_id'];?>"><?php echo $row['payment_account'];?></td>
                                                <td style="text-align:right;" class="editable_amount"><?php echo number_format($row['amount'],2);?></td>
                                            </tr>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>    
      			

                    <div style="display:none" id="container_div1">
                        <form action="" id="form5">
                        <div class="form-group">    

                                <input type="hidden" id="trans_id" name="trans_id" />
                                <table style="width:500px" class="table" style="font-size:20px">
                                    <tbody>
                                        <tr>
                                            <td class="text-right" width="150px">Trans Date : </td>
                                            <th id="trans_date" colspan="3"></th>                            
                                        </tr>
                                        <tr>
                                            <td class="text-right">Trans No : </td>
                                            <th id="trans_no" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Balance : </td>
                                            <th id="balance" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Branch : </td>
                                            <th id="branch" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Ref No : </td>
                                            <th id="ref_no" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Particulars : </td>
                                            <th id="particulars" colspan="3"></th>
                                        </tr>
                                        <tr>
                                            <td class="text-right">Sales Agent : </td>
                                            <th id="sales_agent" colspan="3"></th>
                                        </tr>                   
                                        <tr>
                                            <td class="text-right">Amount Paid : </td>
                                            <td id="" colspan="3"><input type="text" class="form-control numbers_only" id="amountpaid"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-right"> </td>
                                            <td id="pro" colspan="3"><input type="submit" class="btn btn-primary pull-right" value="Proceed"></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        </form>
                    </div>


                </div>
    		</div>
  		</div>

        <div class="col-md-6 col-sm-6 col-xs-6">
            <div class="x_content">
                <div class="x_title">
                    <h3 class="col-left">PAYMENT</h3>
                    <div class="form-group">
                        <label class="col-md-6 col-sm-6 col-xs-12" style="padding: 0px;margin-top:10px;">
                            
                        </label>
                    </div>
                    <div style="clear: both"></div>
                </div>

                <form id="form1" class="form-horizontal form-label-left">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group credit_type" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Credit Type</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="credit_type" name="credit_type" value="<?php if(!empty($list_main)){ echo $list_main['credit_type'];} ?>" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group card_type" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Card Type</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="card_type" name="card_type" value="<?php if(!empty($list_main)){ echo $list_main['card_type'];} ?>" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group trace_no" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Trace No</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="trace_no" name="trace_no" value="<?php if(!empty($list_main)){ echo $list_main['trace_no'];} ?>" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group bank_name" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Bank</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="bank_name" name="bank_name" value="" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group check_date" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Check No</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="check_no" name="check_no" value="" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group check_no" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Check Date</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="check_date" name="check_date" value="<?php echo date('m/d/Y');?>" class="form-control col-md-7 col-xs-12" placeholder="" />
                                </div>
                            </div>

                            <div class="form-group cash_amount">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Cash Amount</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="cash_amount" name="cash_amount" value="<?php if(!empty($list_main)){ echo number_format($list_main['cash_amount'],2);}else{ echo '0.00';} ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>

                            <div class="form-group check_amount" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Check Amount</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="check_amount" name="check_amount" value="<?php if(!empty($list_main)){ echo number_format($list_main['check_amount'],2);}else{ echo '0.00';} ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>

                            <div class="form-group bamount" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Amount</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="amount" name="amount" value="<?php if(!empty($list_main)){ echo number_format($list_main['amount'],2);}else{ echo '0.00';} ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>

                            <div class="form-group sales_return_amount" style="display:none;">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Sales Return Amount</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="sales_return_amount" name="sales_return_amount" value="<?php if(!empty($list_main)){ echo number_format($list_main['sales_return_amount'],2);}else{ echo '0.00';} ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Payment Amount</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="payment_amount" name="payment_amount" data-pamount="<?php if(!empty($list_main)){ echo $list_main['total_amount']; }?>" value="<?php if(!empty($list_main)){ echo number_format($list_main['payment_amount'],2); }else{ echo '0.00'; } ?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Change</label>
                                <div class="col-md-8 col-sm-6 col-xs-12">
                                    <input type="text" id="change" name="change" value="<?php if(!empty($list_main)){ echo number_format($list_main['change'],2); }else{ echo '0.00'; }?>" class="form-control col-md-7 col-xs-12" style="text-align:right;" placeholder="0.00" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            &nbsp;
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div style="text-align:right;">
                                    <button type="button" id="<?php if($mode == 'SAVE'){ ?>save<?php }else{ ?>update<?php } ?>" class="btn btn-round btn-success" <?php if($mode == 'SAVE'){ ?>disabled="disabled"<?php } ?>><?php if($mode == 'SAVE'){ ?>Save<?php }else{ ?>Update<?php }?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div>
                    <table class="bank_table table table-striped table-responsive">
                        <thead>
                            <tr>
                                <th style="text-align:center;width:10px;"></th>
                                <th style="text-align:center;">BANK</th>
                                <th style="text-align:center;">CHECK NO</th>
                                <th style="text-align:center;">CHECK DATE</th>
                                <th style="text-align:center;">CHECK AMOUNT</th>
                            </tr>               
                        </thead>
                    
                        <tbody class="bank_contents">
                            <?php
                                if(!empty($list_check_detail)){
                                    foreach($list_check_detail as $row){
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td><?php echo $row['bank'];?></td>
                                <td><?php echo $row['check_no'];?></td>
                                <td><?php echo date('m/d/Y',strtotime($row['check_date']));?></td>
                                <td style="text-align:right;"><?php echo number_format($row['check_amount'],2);?></td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>                            
                    </table>
                </div>
            </div>
        </div>
	</div>

    <div class="panel panel-warning" style="width:100%;height:600px;overflow-y:auto;">   
        <div class="panel-heading">SALES TRANSACTIONS <input type="text" id="myInput" style="float:right;" onkeyup="myFunction()" placeholder="Search for names.." value=""></div>
        <div>
            <table id="myTable" class="dr_table table table-striped table-responsive table-sieve table-bordered table-hover">
                <thead>
                    <tr>
                        <th style="text-align:center;width:10px;"></th>
                        <th style="text-align:center;">TRANS DATE</th>
                        <th style="text-align:center;">TRANS NO</th>
                        <th style="text-align:center;">BALANCE</th>
                        <th style="text-align:center;">BRANCH</th>
                        <th style="text-align:center;">REF NO</th>
                        <th style="text-align:center;">PARTICULARS</th>
                        <th style="text-align:center;">AMOUNT PAID</th>
						<th style="text-align:center;">SALES AGENT</th>
                    </tr>               
                </thead>
            
                <tbody class="item_contents">
                    <?php
                        if(!empty($list_detail)){
                            foreach($list_detail as $row){
                    ?>
                    <tr>
                        <td style="text-align:center;"><span id="remove" data-id="<?php echo $row['trans_id'];?>" data-customerid="<?php echo $row['customer_id'];?>" data-customername="<?php echo $row['customer_name'];?>" data-total="<?php echo $row['balance'];?>" data-type="SALES" class="fa fa-close pointer dr_trans"></span></td>
                        <td style="text-align:center;"><?php echo $row['trans_date'];?></td>
                        <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
                        <td style="text-align:right;"><?php echo number_format($row['balance'],2);?></td>
                        <td style="text-align:center;"><?php echo $row['branch'];?></td>
                        <td><?php echo $row['ref_no'];?></td>
                        <td><?php echo $row['remarks'];?></td>
                        <td style="text-align:right;"><?php echo number_format($row['price_paid'],2);?></td>
						<td><?php echo $row['sales_agent'];?></td>
                    </tr>
                    <?php
                            }
                        }

                        
                    ?>
                </tbody>                            
            </table>
        </div>
    </div>

    <div style="height:100px;"></div>
</div>
<!-- /page content -->
