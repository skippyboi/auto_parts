<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	
	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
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


                    <form id="form3" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="customer_balance" value="" />
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for=""><span class="required">*</span> Type</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <select id="type" name="type" class="select2" style="width:100%;">
                                            <option value="0">Type</option>
                                            <option value="RECEIVING">SUPPLIER</option>
                                            <option value="SALES">CUSTOMER</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for=""><span class="required">*</span> Reference No</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <select id="reference_no" name="reference_no" class="select2" style="width:100%;">
                                            <option value="0">Reference No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Remarks</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="remarks" name="remarks" value="<?php if(!empty($list_main)){ echo $list_main['remarks']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-3 col-xs-12 text-left" for="">Date Purchased</label>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                        <input type="text" id="date_purchased" name="date_purchased" value="<?php if(!empty($list_main)){ if(!empty($list_main['date_purchased'])){ echo date('m/d/Y',strtotime($list_main['date_purchased'])); }else{ echo ''; } } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="panel panel-warning">   
                        <div class="panel-heading">ITEMS</div>                       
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
                                    <th style="text-align:center;">RETURN QTY</th>
                                    <th style="text-align:center;">REASON</th>
                                </tr>               
                            </thead>
                        
                            <tbody class="item_contents">
                                
                            </tbody>                            
                        </table>
                    </div>                    

                    <form id="form4" class="form-horizontal form-label-left">
                        <div class="row">
                            <div class="col-md-6">
                                &nbsp;
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div style="text-align:right;">
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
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
<!-- /page content -->