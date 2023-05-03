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
                    <div class="row">
                        <div class="col-md-6">
                        </div>

                        <div class="col-md-6" style="text-align:right;">
                            <div class="form-group inline">
                                <a href="<?php echo site_url('index.php/withdraw');?>" style="cursor:pointer;"><button class="btn btn-primary btn-lg">Create Withdraw</button></a>
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date From</div>
                                <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Type</div>
                                <select id="type" name="type" class="form-control">
                                    <option value="">Select TYPE</option>
                                    <?php
                                        if(!empty($withdraw)){
                                            foreach($withdraw as $row){
                                    ?>
                                    <option value="<?php echo $row['withdraw_type']; ?>"><?php echo $row['withdraw_type']; ?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group inline">
                                <button type="button" id="filter" style="margin-top:50px;" class="btn btn-round btn-success">Search</button>
                                <button type="button" id="print" style="margin-top:50px;" class="btn btn-round btn-success">Print</button>
                                <button type="button" id="export" style="margin-top:50px;" class="btn btn-round btn-success">Export</button>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->