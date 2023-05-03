<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="col-md-12 col-sm-5 col-xs-12 form-group top_search" style="width:100%;">
				<div class="input-group">
					<div class="col-md-12">
                        <input type="checkbox" id="with_qty" checked="checked" />&nbsp;With Inventory&nbsp;&nbsp;
                        <select id="branch" class="select2" style="width:150px;text-align:left;">
                            <?php
                                if(!empty($branch)){
                                    foreach($branch as $row){
                            ?>
                            <option value="<?php echo $row->id;?>" data-code="<?php echo $row->branch_code;?>" <?php if($this->session->userdata('branch_id') == $row->id){ ?>selected="selected"<?php } ?>><?php echo $row->branch_name;?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
                        <select id="mode" class="select2" style="width:150px;text-align:left;">
                            <?php
                                if(!empty($mode)){
                                    foreach($mode as $row){
                            ?>
                            <option value="<?php echo $row->branch_code;?>" <?php if($this->session->userdata('mode') == $row->branch_code){ ?>selected="selected"<?php } ?>><?php echo $row->branch_code;?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
                        <a id="generate" class="pointer"><button class="btn btn-primary btn-round btn-xs">Generate</button></a>
						<a id="print" class="pointer"><button class="btn btn-primary btn-round btn-xs">Print All</button></a>
                        <a id="print_category" class="pointer"><button class="btn btn-primary btn-round btn-xs">Print Category</button></a>
                        <a id="print_batch" class="pointer"><button class="btn btn-primary btn-round btn-xs">Print Batch</button></a>
                        <a id="export" class="pointer"><button class="btn btn-primary btn-round btn-xs">Export</button></a>
						<a id="forward" class="pointer"><button class="btn btn-primary btn-round btn-xs">Forward</button></a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>

	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-3">
                            <select id="category2" class="col-md-7 col-xs-12 select2" style="width:200px;height:20px;margin-left:-10px;">
                                <option value="0">Select Category</option>
                                <?php
                                    if(count($category) > 0){
                                        foreach($category as $row){
                                ?>
                                <option value="<?php echo $row['id'];?>"><?php echo $row['category_name'];?></option>
                                <?php
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <center>
                                <div class="form-group" style="width:100%; ">
                                    <input type="text" id="e24" style="width:100%;" placeholder="Search Item">
                                </div>
                            </center>
                        </div>

                        <div class="col-md-3">
                            <center>
                                <div class="form-group" style="width:100%; ">
                                    <input type="text" id="e25" style="width:100%;" placeholder="Search Item Code">
                                </div>
                            </center>
                        </div>

                        <div class="col-md-3">
                            <center>
                                <div class="form-group" style="width:100%; ">
                                    <input type="text" id="search" style="width:100%;" class="form-control number" placeholder="Search Batch No">
                                </div>
                            </center>
                        </div>
                    </div>

                    <div style="height:75px;"></div>
        		
                    <div class="data_content table-responsive">
                            
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->