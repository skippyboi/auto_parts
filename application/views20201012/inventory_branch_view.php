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
        			<div>
                        <select id="category2" class="col-md-7 col-xs-12 select2" style="width:350px;height:20px;margin-left:-10px;">
                            <option value="0">Select Category</option>
                            <?php
                                if(!empty($category)){
                                    foreach($category as $row){
                            ?>
                            <option value="<?php echo $row['id'];?>"><?php echo $row['category_name'];?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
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