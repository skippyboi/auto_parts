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
                                    <input type="hidden" id="withdraw_type_id" value="<?php echo $id;?>" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Withdraw Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="withdraw_type" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['withdraw_type'];}?>" />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div style="text-align:left;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="save" class="btn btn-round btn-primary">Save</button>
                                        <?php }elseif($mode == 'EDIT'){ ?>
                                        <button type="button" id="update" class="btn btn-round btn-primary">Update</button>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="ln_solid"></div>

                    <div id="table">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /page content