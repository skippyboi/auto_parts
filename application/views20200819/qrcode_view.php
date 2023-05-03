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
        			<div class="x_title">
        			</div>

                    <form id="form3" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="qrcode_id" value="<?php echo $qrcode_id?>" />
                        <input type="hidden" id="qrcode_date_generated" value="<?php echo date('Y-m-d');?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Location</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="location" class="select2" style="width:380px;">
                                            <option value="0">Select</option>
                                            <?php foreach($setup_branches as $row): ?>
                                                <option value="<?php echo $row->id; ?>" <?php if(!empty($list_main)){ if($list_main->location_id == $row->id){ ?>selected="selected"<?php }} ?>><?php echo $row->branch_name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Title</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="title" name="title" value="<?php if(!empty($list_main)){ echo $list_main['title']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                            </div>                            

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Remarks</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="remarks" name="remarks" value="<?php if(!empty($list_main)){ echo $list_main['remarks']; } ?>" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="panel panel-warning">   
                        <div class="panel-heading">ITEMS</div>
                        <center>
                            <div class="form-group" style="width:100%;">
                                <input type="text" id="e24" style="width:50%;" placeholder="Search Item"><input type="text" id="e25" style="width:50%;" placeholder="Search Item Code">
                            </div>
                        </center>                      
                        <table class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th style="text-align:center;width:10px;"></th>
                                    <th style="text-align:center;">ITEM NAME</th>
                                    <th style="text-align:center;">QTY</th>
                                    <th style="text-align:center;">DATE GENERATED</th>
                                </tr>               
                            </thead>
                        
                            <tbody class="item_contents">
                                <?php
                                    if(!empty($list_detail)){
                                        if(count($list_detail) > 0){
                                            foreach($list_detail as $row){
                                ?>
                                <tr>
                                    <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row['item_id'];?>" data-from="<?php echo $row['location_from'];?>" data-generated="<?php echo $row['date_generated'];?>" class="fa fa-close"></span></td>
                                    <td><?php echo $row['item_name'];?></td>
                                    <td class="edit_qty" style="text-align:center;"><?php echo $row['qty'];?></td>
                                    <td style="text-align:right;"><?php echo number_format(round($row['price'],2),2);?></td>
                                </tr>
                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </tbody>                            
                        </table>
                    </div>          

                    <form id="form4" class="form-horizontal form-label-left">
                        <div class="row">
                            <div class="col-md-6">
                                &nbsp;
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div style="text-align:right;">
                                        <?php
                                            if($method == 'SAVE'){
                                        ?>
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <?php
                                            }elseif($method == 'MODIFY'){
                                        ?>
                                        <button type="button" id="update" class="btn btn-round btn-primary">Update</button>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content