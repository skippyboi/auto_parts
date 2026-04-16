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

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" id="supplier_id" value="<?php echo $id; ?>" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Supplier Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['supplier_name'];}?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_address" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['address'];}?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact Email</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_contact_email" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['contact_email'];}?>" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_contact_no" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['contact_no'];}?>" />
                                    </div>
                                </div>

                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Terms</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="b_terms" class="form-control">
                                            <option value="">Select Terms</option>
                                            <option value="COD" selected="selected">COD</option>
                                            <option value="In Days">In Days</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Term Days</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="b_term_days" class="form-control">
                                            <option value="">Select Terms</option>
                                            <option value="15">15 Days</option>
                                            <option value="30">30 Days</option>
                                            <option value="90">90 Days</option>
                                        </select>
                                    </div>
                                </div> -->

                            </div>

                            <div class="col-md-6">
                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trade Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_trade_name" class="form-control col-md-7 col-xs-12" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">TIN No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_tin_no" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Mode Delivery</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_mode_delivery" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Lead Time Delivery</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="b_lead_delivery" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div> -->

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

                                <div class="form-group">
                                    <div style="text-align:left;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="b_save" class="btn btn-round btn-primary">Save</button>
                                        <?php }elseif($mode == 'EDIT'){ ?>
                                        <button type="button" id="b_update" class="btn btn-round btn-primary">Update</button>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="ln_solid"></div>

                    <div id="supplier_table">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /page content