<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="text-md-5 text-sm-5 text-xs-12 form-group pull-right top_search">
				<div class="input-group">
					<select id="branch" class="form-control" style="width:250px;">
						<option value="">-Select Branch-</option>
						<?php 
							if(!empty($branches)){
								foreach($branches as $row){
						?>
						<option value="<?php echo $row->id; ?>" <?php if($row->id == $this->session->userdata('branch_id')){ ?>selected="selected"<?php } ?>><?php echo $row->branch_name;?></option>
						<?php
								}
							}
						?>
					</select>
					&nbsp;&nbsp;
					<a id="btn-view-ar-aging" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> VIEW </button></a>
					<a id="btn-export-ar-aging" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> EXPORT </button></a>
					<a id="btn-print-ar-aging" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> PRINT </button></a>
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>
	
	<div class="row">

    	<div class="text-md-12 text-sm-12 text-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="data_content table-responsive">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->