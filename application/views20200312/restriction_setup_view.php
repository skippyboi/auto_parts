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
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="area_id" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Module</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="module" name="module" class="select2" style="width:400px;">
                                            <option value="USERSETUP">USER SETUP</option>
                                            <option value="BRANCHSETUP">BRANCH SETUP</option>
                                            <option value="CATEGORYSETUP">CATEGORY SETUP</option>
                                            <option value="ITEMSETUP">ITEM SETUP</option>
                                            <option value="SUPPLIERSETUP">SUPPLIER SETUP</option>
                                            <option value="CUSTOMERSETUP">CUSTOMER SETUP</option>
                                            <option value="MERGESETUP">MERGE ITEM SETUP</option>
                                            <option value="PURCHASE">PURCHASE</option>
                                            <option value="RECEIVING">RECEIVING</option>
                                            <option value="TRANSFER">TRANSFER</option>
                                            <option value="SALES">SALES</option>
                                            <option value="QUOTATION">QUOTATION</option>
                                            <option value="RETURN">RETURN</option>
                                            <option value="WITHDRAW">WITHDRAW</option>
                                            <option value="PAYMENT">PAYMENT</option>
                                            <option value="INVENTORY">INVENTORY</option>
                                            <option value="REPORT">REPORT</option>
                                            <option value="PURCHASEHISTORY">PURCHASE ITEM HISTORY</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Users</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="users" name="users" class="select2" style="width:400px;">
                                            <?php
                                                if(count($users) > 0){
                                                    foreach($users as $row){
                                            ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->firstname.' '.$row->lastname.' ('.$row->username.')'; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    &nbsp;
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="restriction_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->