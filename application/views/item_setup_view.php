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
                        <input type="hidden" id="item_id" name="item_id" value="<?php echo $id; ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Category</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="category" name="category" class="col-md-7 col-xs-12 select2" style="width:200px;height:20px;margin-left:-10px;">
                                            <option value="0">Select Category</option>
                                            <?php
                                                if(!empty($category)){
                                                    foreach($category as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" <?php if($mode == 'EDIT'){ if($main['category_id'] == $row['id']){ ?>selected="selected"<?php }} ?>><?php echo $row['category_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Code</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="item_code" name="item_code" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['item_code'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Model</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="model" name="model" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['model'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Year</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="year" name="year" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['year'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Brand</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="brand" name="brand" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['brand'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OEM No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="oem_no" name="oem_no" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['oem_no'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Position</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="position" name="position" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['position'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Size</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="size" name="size" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['size'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="item_name" name="item_name" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo htmlspecialchars($main['item_name'],ENT_QUOTES,'UTF-8');}?>">
                                    </div>
                                </div>

                                <div class="form-group div_item_desc" <?php if($mode == 'SAVE'){ ?>style="display:none;"<?php } ?>>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Description</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea type="text" id="item_description" name="item_description" class="form-control col-md-7 col-xs-12"><?php if($mode == 'EDIT'){ echo htmlspecialchars($main['item_description'],ENT_QUOTES,'UTF-8');}?></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Unit Measure</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="unit_measure" name="unit_measure" class="form-control col-md-7 col-xs-12" style="text-align:center;" value="<?php if($mode == 'EDIT'){ echo $main['unit_measure'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="price" name="price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($main['unit_price'],2);}else{ echo '0.00';} ?>" placeholder="0.00">
                                    </div>
                                </div>

                                <?php 
                                    if($this->session->userdata('user_type') == '1'){
                                ?>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Cost of Goods</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cost_goods" name="cost_goods" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ if($main['cost_goods'] == null){ echo '0.00';}else { echo number_format($main['cost_goods'],2); } }else{ echo '0.00';} ?>" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Supplier</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="supplier" name="supplier" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['supplier'];}?>">
                                    </div>
                                </div>
                                <?php 
                                    }
                                ?>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Batch No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="batch_no" name="batch_no" class="form-control col-md-7 col-xs-12" style="text-align:center;" value="<?php if($mode == 'EDIT'){ echo $main['batch_no'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Re-Order Level</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="reorder_level" name="reorder_level" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo $main['reorder_level'];}else{ echo '0';}?>" placeholder="0">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Expiry</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="item_expiry" name="item_expiry" class="form-control col-md-7 col-xs-12 datepicker" style="text-align:center;" value="<?php if($mode == 'EDIT'){ if(!empty($main['item_expiry'])){ echo date('m/d/Y',strtotime($main['item_expiry'])); } }else{ echo '';}?>" />
                                    </div>
                                </div>

                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Capture Image</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="file" id="capture_img1" name="capture_img1" accept="image/*;capture=camera">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="file" id="capture_img2" name="capture_img2" accept="image/*;capture=camera">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="file" id="capture_img3" name="capture_img3" accept="image/*;capture=camera">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="file" id="capture_img4" name="capture_img4" accept="image/*;capture=camera">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Image URL</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="image_url" name="image_url" class="form-control col-md-7 col-xs-12" value="<?php if($mode == 'EDIT'){ echo $main['image_url'];}else{ echo '0';}?>" placeholder="0">
                                    </div>
                                </div> -->

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if($mode == 'SAVE'){ ?>
                                        <button type="button" id="item_save" class="btn btn-round btn-sm btn-success">Save</button>
                                        <?php }elseif($mode == 'EDIT'){ ?>
                                        <button type="button" id="item_update" class="btn btn-round btn-sm btn-success">Update</button>
                                        <?php } ?>
                                    </label>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><input type="checkbox" id="misc" name="misc" <?php if($mode == 'EDIT') { if($main['misc_item'] == 'YES'){?>checked="checked" <?php }}?> />&nbsp;Misc Item</label>                              
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><input type="checkbox" id="bundled" name="bundled" <?php if($mode == 'EDIT'){ if($main['bundled'] == 'YES'){?>checked="checked"<?php }}?> />&nbsp;Bundled Item</label>
                                </div>

                                <div class="panel panel-default bundleditem" <?php if($mode == 'EDIT'){ if($main['bundled'] == 'NO'){ ?>style="display:none;"<?php }}else{ ?>style="display:none;"<?php } ?>>
                                    <div class="panel-heading">ITEMS</div>
                                    <center>
                                        <div class="form-group" style="width:500px;">
                                            <input type="text" id="e25" style="width:100%;" placeholder="Search Item">
                                        </div>
                                    </center>   
                                    <table class="table table-striped table-responsive">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:10px;"></th>
                                                <th style="text-align:center;">ITEM NAME</th>
                                            </tr>               
                                        </thead>
                                        <tbody class="item_contents">
                                            <?php
                                                if($mode == 'EDIT'){
                                                    if($bundled_list > 0){
                                                        foreach($bundled_list as $row){
                                            ?>
                                            <tr>
                                                <td style="text-align:center;width:10px;"><span id="item_close" data-id="<?php echo $row['item_id_bundled'];?>" class="fa fa-close"></span></td>
                                                <td><?php echo $row['item_name_bundled'];?></td>
                                            </tr>
                                            <?php
                                                        }
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-md-6">
                            	<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">PO Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="po_price" name="po_price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($price_list['po_price'],2);}else{ echo '0.00';} ?>" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Regular SI Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="selling_price" name="selling_price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($price_list['selling_price'],2); }else{ echo '0.00';} ?>" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Cash SI Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cash_si_price" name="cash_si_price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($price_list['cash_si_price'],2); }else{ echo '0.00';}?>" placeholder="0.00">
                                    </div>
                                </div>
								
                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Cash DR Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cash_dr_price" name="cash_dr_price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($price_list['cash_dr_price'],2);}else{ echo '0.00';}?>" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bundled Price</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="bundled_price" name="bundled_price" class="form-control col-md-7 col-xs-12" style="text-align:right;" value="<?php if($mode == 'EDIT'){ echo number_format($price_list['bundled_price'],2);}else{ echo '0.00';}?>" placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <?php if($mode == 'EDIT'){ ?>
                        <div class="ln_solid"></div>

                        <?php
                            /*$d['item_id'] = $id;
                            $d['item_code'] = $main['item_code'];
                            $d['item_description'] = $main['item_description'];
                            $this->load->view('item_add_photo_view',$d);*/
                        ?>

                        <form id="form2" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="itemcode" value="<?php echo $main['item_code'];?>" />
                            <input type="hidden" name="itemid" value="<?php echo $id;?>" />
                            <div class="row"> 
                                <div class="col-md-6">       
                                    <div class="form-group">
                                        <label class="control-label col-md-5 col-sm-3 col-xs-12" for="">Image URL</label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <input type="text" id="image_url" name="image_url" class="form-control col-md-7 col-xs-12" style="width:200px;" placeholder="http://website.com/pic.jpg">
                                        </div>
                                    </div>

                                    <div style="clear:both;"></div>

                                    <div class="form-group">
                                        <label class="control-label col-md-5 col-sm-3 col-xs-12" for="">Capture Image</label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <input type="file" id="img" name="img" accept="image/*;capture=camera" />
                                            <span id="chk-error"></span>
                                        </div>
                                    </div>

                                    <div style="clear:both;"></div>

                                    <div class="form-group">
                                        <div id="progress">
                                            <div id="file-progress-bar" class="progress-bar"></div>             
                                        </div>
                                    </div>

                                </div>    
                            </div>

                            <div class="row">
                               <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="submit" id="upload_img"  value="Upload Image" class="btn btn-xs btn-success" />
                                    </div>
                                </div>
                            </div>
                        
                            <div class="row">
                                <div class="col-sm-9">            
                                    <div class="form-group">
                                        <div id="uploaded_file"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    <?php } ?>
	
                    <div class="ln_solid"></div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <select id="category2" class="form-group col-md-7 col-xs-12 select2" style="width:200px;">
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
                            
                            <div class="form-group">
                                <select id="brnd" class="form-group col-md-7 col-xs-12 select2" style="width:150px;">
                                    <option value="">Select Brand</option>
                                    <?php
                                        if(!empty($brand)){
                                            foreach($brand as $row){
                                    ?>
                                    <option value="<?php echo $row['brand']; ?>"><?php echo $row['brand'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <input type="text" class="form-group" placeholder="SEARCH ITEM CODE" id="keyword">
                            </div>

                            <div class="form-group">
                                <input type="text" class="form-group" style="width:100%;" placeholder="SEARCH ITEM DESCRIPTION" id="search_item_desc">
                            </div>

                            <div class="form-group">
                                <button class="btn btn-sm btn-round btn-primary" id="filter_item">Filter</button>
                                <button class="btn btn-sm btn-round btn-primary" id="export_item">Export</button>
                                <?php if($this->session->userdata('allow_login') == 'UNLIMITED'){ ?>
                                <button class="btn btn-sm btn-round btn-primary" id="export_customize">Export Customize</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    

                    <div style="height:75px;"></div>
                
                    <div id="item_table" style="overflow-x:auto;">
                        <table id="item_datatable" class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th style="text-align:center;">Category</th>
                                    <th style="text-align:center;">Item Code</th>
                                    <th style="text-align:center;">Item Description</th>
                                    <th style="text-align:center;">Item Name</th>
                                    <th style="text-align:center;">Unit Measure</th>
                                    <th style="text-align:center;">Model</th>
                                    <th style="text-align:center;">Year</th>
                                    <th style="text-align:center;">Brand</th>
                                    <th style="text-align:center;">OEM No</th>
                                    <th style="text-align:center;">Position</th>
                                    <th style="text-align:center;">Size</th>
                                    <th style="text-align:center;">Price</th>
                                    <th style="text-align:center;">Images</th>
                                    <th style="text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->
