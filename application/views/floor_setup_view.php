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
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="floor_id" value="<?php echo $id; ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Location</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="branch" name="branch" class="select2" style="width:400px;">
                                            <?php
                                                if(!empty($branch)){
                                                    foreach($branch as $row){
                                            ?>
                                            <option value="<?php echo $row->branch_code; ?>" <?php if($mode == 'EDIT'){ if($main['branch_code'] == $row->branch_code){ ?>selected="selected"<?php }} ?>><?php echo $row->branch_code.' ('.$row->branch_name.')'; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Floor Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="floor_name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['floor_name'];}?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="floor_save" class="btn btn-round btn-success">Save</button>
                                        <?php }elseif($mode == 'EDIT'){ ?>
                                        <button type="button" id="floor_update" class="btn btn-round btn-success">Update</button>
                                        <?php } ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="floor_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->