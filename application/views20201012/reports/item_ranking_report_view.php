<!-- page content -->
<div class="right_col" role="main" style="background:#FFFFFF;">
	<div class="page-title">
		<div class="title_left">
			<h3><?php echo $this->layout->pagename;?></h3>
		</div>

		<div class="title_right">
			<div class="text-md-5 text-sm-5 text-xs-12 form-group pull-right top_search">
				<div class="input-group">
					<a id="btn-print-item-ranking-report" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> PRINT </button></a>
					<a id="btn-export-item-ranking-report" class="pointer" ><button type="button" class="btn btn-round btn-primary col-right" style="width: 100px;"> EXPORT </button></a>
				</div>
			</div>
		</div>
	</div>

	<div class="clearfix"></div>
	
	<div class="row">
		
		<div class="col-md-8" style="margin: 10px 0;">
			<form id="frm-item-ranking-report">
				<table>
					<tr>
						<td style="padding-right: 10px;"><div class="control-label">Date From: </div></td>
						<td style="padding-right: 10px;"><input id="date_from" name="date_from" type="text" class="form-control date_from date-picker" value="<?php echo date('Y-m-01');?>" /></td>
						<td style="padding-right: 10px;"><div class="control-label">Date To: </div></td>
						<td style="padding-right: 10px;"><input id="date_to" name="date_to" type="text" class="form-control date_to date-picker" value="<?php echo date('Y-m-d');?>" /></td>
						<td style="padding-right: 10px;">
							<select id="branch" class="col-md-7 col-xs-12 select2" style="width:350px;height:20px;margin-left:-10px;">
	                            <option value="all">All Branches</option>
	                            <?php
	                                if(count($branch) > 0){
	                                    foreach($branch as $row){
	                            ?>
	                            <option value="<?php echo $row->id;?>"><?php echo $row->branch_name;?></option>
	                            <?php
	                                    }
	                                }
	                            ?>
	                        </select>
						</td>
						<td style="padding-right: 10px;">
							<select id="category" class="col-md-7 col-xs-12 select2" style="width:350px;height:20px;margin-left:-10px;">
	                            <option value="all">All Category</option>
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
						</td>
					</tr>
				</table>
			</form>
		</div>
		
    	<div class="text-md-12 text-sm-12 text-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
					<div id="item-ranking-report-container" class="data_content table-responsive" style="font-size: 11px;">
                        <!-- AJAX REQUEST -->
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->