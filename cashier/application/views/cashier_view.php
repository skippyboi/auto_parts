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
        		<div class="x_content" style="height:auto;">
        			<div class="x_title">
                        <input type="hidden" id="order_id" name="order_id" />
        			</div>

        			<div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-group" style="width:100%;" placeholder="SEARCH QRCODE" id="qr-item-selection">

                            <div style="height:20px;"></div>

                            <div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
                                <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
                                    <li role="presentation" class="active">
                                        <a href="#tab_cash" role="tab" id="cash-tab" data-toggle="tab" aria-expanded="true">Cash</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab_credit" role="tab" id="credit-tab" data-toggle="tab" aria-expanded="true">Credit</a>
                                    </li>
                                </ul>

                                <div role="tabpanel" class="tab-pane fade active in" id="tab_cash" aria-labelledby="profile-tab">
                                    
                                </div>
                                    
                                <div role="tabpanel" class="tab-pane fade active" id="tab_credit" aria-labelledby="profile-tab">
                                    
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Customer</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span class="customer" style="font-size:15px;"></span>
                                </div>
                            </div>

                            <br>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Order No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span class="order_no" style="font-size:15px;"></span>
                                </div>
                            </div>

                            <br>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Order Date</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span class="order_date" style="font-size:15px;"></span>
                                </div>
                            </div>

                            <br>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Salesman</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span class="salesman" style="font-size:15px;"></span>
                                </div>
                            </div>

                            <br>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">OR No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="or_no" name="or_no" class="form-control col-md-7 col-xs-12">
                                </div>
                            </div>

                            <br/>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Payment Method</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="payment_method" name="payment_method" class="form-control col-md-7 col-xs-12">
                                        <option value="CASH" selected="selected">CASH</option>
                                        <option value="CREDIT">CREDIT</option>
                                    </select>
                                </div>
                            </div>

                            <br/>

                            <div class="form-group">
                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="" style="font-size:15px;">Check No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="check_no" name="check_no" class="form-control col-md-7 col-xs-12">
                                </div>
                            </div>

                            <div style="height:50px;"></div>

                            <div class="panel panel-warning">   
                                <div class="panel-heading">ITEMS</div>                     
                                <table class="table table-striped table-responsive">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:10px;"></th>
                                            <th class="text-center">ITEM NAME</th>
                                            <th class="text-center">QTY</th>
                                            <th class="text-center">PRICE</th>
                                            <th class="text-center">AMOUNT</th>
                                        </tr>               
                                    </thead>
                                
                                    <tbody class="item_contents">
                                        
                                    </tbody>                            
                                </table>
                            </div>

                            <div style="height:30px;"></div>

                            <div class="form-group text-right">
                                <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Total: <span class="total" style="font-size:xxx-large;">0.00</span></label>
                            </div>

                            <div class="form-group text-right">
                                <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Discount: <span class="discount pointer" style="font-size:xxx-large;">0.00</span></label>
                            </div>

                            <div class="form-group text-right">
                                <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Due: <span class="due pointer" style="font-size:xxx-large;">0.00</span></label>
                            </div>

                            <div class="form-group" style="width:100%;">
                                <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Amount Paid: <span class="amount_paid pointer" style="font-size:xxx-large;width:100%;">0.00</span></label>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Change: <span class="change" style="font-size:xxx-large;">0.00</span></label>
                            </div>

                            <div style="height:20px;"></div>

                            <?php if(empty($z_reading)){ ?>
                            <span class="btn btn-lg btn-primary save pull-right">SAVE</span>
                            <?php } ?>
                        </div>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->