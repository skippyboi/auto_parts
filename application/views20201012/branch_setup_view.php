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
                        <input type="hidden" id="project_id" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Code</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="project_code" class="form-control col-md-7 col-xs-12" style="width:100px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Branch</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="project_name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="location" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">City</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="city" class="form-control col-md-7 col-xs-12" style="width:200px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Supplier</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="supplier" class="col-md-7 col-xs-12 select2" style="width:200px;height:20px;margin-left:-10px;">
                                            <option value="0">Select Supplier</option>
                                            <?php
                                                if(!empty($supplier)){
                                                    foreach($supplier as $row){
                                            ?>
                                            <option value="<?php echo $row->id;?>"><?php echo $row->supplier_name;?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="type" class="col-md-7 col-xs-12 select2" style="width:200px;height:20px;margin-left:-10px;">
                                            <option value="">Select Type</option>
                                            <option value="ST">STORE</option>
                                            <option value="WH">WAREHOUSE</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Mode</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="mode" class="col-md-7 col-xs-12 select2" style="width:200px;height:20px;margin-left:-10px;">
                                            <option value="">Select Mode</option>
                                            <?php
                                                if(!empty($mode)){
                                                    foreach($mode as $row){
                                            ?>
                                            <option value="<?php echo $row->id;?>"><?php echo $row->branch_name;?></option>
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
                                        <button type="button" id="project_save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="project_update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="project_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->