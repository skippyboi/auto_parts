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

        			<div class="row">
                        <div class="col-md-4">
                            <select id="branch" name="branch" class="col-md-7 col-xs-12 select2">
                                <option value="0">Select Branch</option>
                                <?php
                                    if(!empty($branch) > 0){
                                        foreach($branch as $row){
                                ?>
                                <option value="<?php echo $row->id;?>" data-code="<?php echo $row->branch_code;?>" <?php if($this->session->userdata('branch_id') == $row->id){ ?>selected="selected"<?php } ?>><?php echo $row->branch_name;?></option>
                                <?php
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select id="trans_type" name="trans_type" class="col-md-7 col-xs-12 select2">
                                <option value="">Select Trans Type</option>
                                <option value="RECEIVING" selected="selected">RECEIVING</option>
                                <option value="WITHDRAW">WITHDRAW</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <input type="text" class="form-group" style="width:100%;" placeholder="2F-R23" id="bin_location">
                        </div>
                    </div>



                    <div style="height:75px;"></div>
                
                    <div id="item_table" style="overflow-x:auto;">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->