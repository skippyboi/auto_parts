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
                        <input type="hidden" id="payment_account_id" value="<?php echo $id; ?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Payment Accounts</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="payment_account" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if(!empty($list)){ echo $list['payment_account']; }?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account Title</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="account" class="select2" style="width:400px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($accounts) > 0){
                                                    foreach($accounts as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-code="<?php echo $row['account_code'];?>" <?php if(!empty($list)){ if($row['id'] == $list['account_id']){ ?>selected="selected"<?php }} ?>><?php echo $row['account_description']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="amount" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($list)){ echo number_format($list['amount'],2); }else{ echo '0.00'; } ?>" style="width:200px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <?php }else{ ?>
                                        <button type="button" id="update" class="btn btn-round btn-success">Update</button>
                                        <?php } ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="list_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->