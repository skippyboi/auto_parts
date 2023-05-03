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
                        <div class="row">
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

                             <div class="col-md-3" style="display:none;">
                                <center>
                                    <div class="form-group" style="width:100%; ">
                                        <input type="text" id="reference_no" style="width:100%;" placeholder="Search Reference No">
                                    </div>
                                </center>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="search_item_desc" class="form-control" placeholder="Search Item">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <input type="text" id="qr-item-selection" class="form-control" placeholder="Search QR Code">
                                </div>
                            </div>
                            <!-- <div class="col-md-4">
                               <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Category</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="category" class="col-md-7 col-xs-12 select2" style="width:350px;height:20px;margin-left:-10px;">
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
                                </div>

                                
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Name</label>
                                    <div class="col-md-4 col-sm-6 col-xs-12">
                                        <select id="item" class="col-md-7 col-xs-12 select2" style="width:350px;height:20px;margin-left:-10px;">
                                            <option value="">Select Item</option>
                                            
                                        </select>
                                    </div>
                                </div>
                                
                            </div> -->
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="product_inquiry_table" style="overflow-x:auto;">
                        <div class="data_content table-responsive">
                            
                        </div>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->