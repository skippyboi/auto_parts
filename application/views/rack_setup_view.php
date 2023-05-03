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
                        <input type="hidden" id="rack_id" value="<?php echo $id; ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Floor</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="floor" name="floor" class="select2" style="width:400px;">
                                            <?php
                                                if(!empty($floor)){
                                                    foreach($floor as $row){
                                            ?>
                                            <option value="<?php echo $row->id; ?>" data-code="<?php echo $row->branch_code; ?>" data-floor="<?php echo $row->floor_name; ?>" <?php if($mode == 'EDIT'){ if($main['floor_id'] == $row->id){ ?>selected="selected"<?php }} ?>><?php echo $row->branch_code.'-'.$row->floor_name; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Rack No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="rack_no" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['rack_no'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bin</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="bin" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if($mode == 'EDIT'){ echo $main['bin'];}?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="rack_save" class="btn btn-round btn-success">Save</button>
                                        <?php }elseif($mode == 'EDIT'){ ?>
                                        <button type="button" id="rack_update" class="btn btn-round btn-success">Update</button>
                                        <?php } ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <select id="branch_code" class="form-group col-md-7 col-xs-12 select2" style="width:200px;">
                                    <option value="">Select Branch</option>
                                    <?php
                                        if(!empty($branch)){
                                            foreach($branch as $row){
                                    ?>
                                    <option value="<?php echo $row->branch_code;?>"><?php echo $row->branch_code;?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <select id="floor_no" class="form-group col-md-7 col-xs-12 select2" style="width:200px;">
                                    <option value="">Select Floor</option>
                                    <?php
                                        if(!empty($floor)){
                                            foreach($floor as $row){
                                    ?>
                                    <option value="<?php echo $row->floor_name;?>"><?php echo $row->floor_name;?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <select id="rack" class="form-group col-md-7 col-xs-12 select2" style="width:150px;">
                                    <option value="">Select Rack</option>    
                                </select>
                            </div>

                            <div class="form-group">
                                <button class="btn btn-sm btn-round btn-primary" id="filter_rack">Filter</button>
                            </div>
                        </div>
                    </div>

                    <div style="height:75px;"></div>

                    <div id="rack_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->