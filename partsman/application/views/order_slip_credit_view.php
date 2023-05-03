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
                        <input type="hidden" id="trans_id" name="trans_id" value="<?php if(!empty($main)){ echo $main['id']; }?>" />
        			</div>

        			<div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-group" style="width:100%;" placeholder="SEARCH ITEM DESCRIPTION" id="search_item_desc">

                            <div style="height:20px;"></div>

                            <div id="item_list">

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="customer" name="customer" class="select2" style="width:100%;">
                                        <option value="0" selected="selected">-</option>
                                        <?php 
                                            if(!empty($customers)){
                                                foreach($customers as $row){
                                                    if(empty($main)){
                                        ?>
                                        <option value="<?php echo $row->id;?>"><?php echo $row->customer_name;?></option>
                                        <?php 
                                                    }
                                                    if(!empty($main)){
                                        ?>
                                        <option value="<?php echo $row->id;?>" <?php if($main['customer_id'] == $row->id){ ?>selected="selected"<?php } ?>><?php echo $row->customer_name;?></option>
                                        <?php
                                                    }
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div style="height:50px;"></div>

                            <div class="panel panel-warning">   
                                <div class="panel-heading">ITEMS</div>                     
                                <table class="table table-striped table-responsive">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:10px;"></th>
                                            <th class="text-center">ITEM NAME</th>
                                            <th class="text-center">QTY</th>
                                            <th class="text-center">PRICE</th>
                                            <th class="text-center">AMOUNT</th>
                                        </tr>               
                                    </thead>
                                
                                    <tbody class="item_contents">
                                        <?php
                                            if(!empty($details)){
                                                foreach($details as $row){
                                        ?>
                                        <tr>
                                            <td class="text-center"><span id="item_close" class="fa fa-close pointer" data-id="<?php echo $row['item_id'];?>" data-name="<?php echo $row['item_name'];?>" data-mode="<?php echo $branch_mode; ?>" data-bin="<?php echo $row['bin_location'];?>" class="fa fa-close"></span></td>
                                            <td><?php echo $row['item_name'];?></td>
                                            <td class="text-center qty pointer"><?php echo $row['qty'];?></td>
                                            <td class="text-right pric"><?php echo number_format(round($row['price'],2),2);?></td>
                                            <td class="text-right amount"><?php echo number_format(round($row['amount'],2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>                            
                                </table>
                            </div>

                            <div style="height:30px;"></div>

                            <div class="form-group text-right">
                            <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Total: <span class="total" style="font-size:xxx-large;"><?php if(!empty($main)){ echo number_format(round($main['total'],2),2); }else{ echo '0.00'; }?></span></label>
                            </div>

                            <div style="height:20px;"></div>

                            <?php 
                                if(empty($z_reading)){
                                    if($type == 'SAVE'){ 
                            ?>
                            <span class="btn btn-lg btn-primary save_print pull-right">SAVE & PRINT</span>
                            <?php 
                                    }
                                    if($type == 'EDIT'){
                            ?>
                            <span class="btn btn-lg btn-primary update_print pull-right">UPDATE & REPRINT</span>
                            <?php
                                    } 
                                } 
                            ?>
                        </div>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->