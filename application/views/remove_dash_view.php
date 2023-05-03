<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="col-md-12 col-sm-5 col-xs-12 form-group top_search">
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
                    <div class="row">
                        <div class="col-md-3">
                            <select id="category" class="col-md-7 col-xs-12 select2" style="width:300px;height:20px;margin-left:-10px;">
                                <option value="0">Select Category</option>
                                <?php
                                    if(count($category) > 0){
                                        foreach($category as $row){
                                ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->category_name;?></option>
                                <?php
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <center>
                                <div class="form-group" style="width:100%;text-align:left;">
                                    <a id="remove" class="pointer"><button class="btn btn-primary btn-round btn-xs">Remove</button></a>
                                </div>
                            </center>
                        </div>

                        <div class="col-md-3">
                            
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