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
                                <a href="<?php echo site_url('index.php/returns');?>" style="cursor:pointer;"><button class="btn btn-primary btn-lg">Create Returns</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-2">
                            <select id="type" name="type" style="width:100%;margin-top:20px;height:40px;">
                                <option value=""> Type </option>
                                <option value="RECEIVING">SUPPLIER</option>
                                <option value="SALES">CUSTOMER</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <div class="control-label" style="text-align:left;">Date From</div>
                            <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                        </div>

                        <div class="col-md-3">
                            <div class="control-label" style="text-align:left;">Date To</div>
                            <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                        </div>

                        <div class="col-md-2">
                            <button type="button" id="filter" style="margin-top:20px;" class="btn btn-round btn-success">Search</button>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="return_list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th style="text-align:center;">STATUS</th>
                                    <th style="text-align:center;">TRANS DATE</th>
                                    <th style="text-align:center;">TRANS NO</th>
                                    <th style="text-align:center;">REF NO</th>
                                    <th style="text-align:center;">SUPPLIER/CUSTOMER</th>
                                    <th style="text-align:center;">AMOUNT</th>
                                    <th style="text-align:center;">ACTION</th>
                                </tr>
                            </thead>
                        </table> 
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->