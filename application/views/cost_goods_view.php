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

                    <div class="form-group">
                        <?php if ( !is_null($this->session->flashdata('upload_cost_goods_msg')) ) { ?>
                            <div style="font-weight: bold; font-style: italic; color: green;">
                                <?php echo $this->session->flashdata('upload_cost_goods_msg'); ?>
                            </div>
                        <?php } ?>
                        <?php if ( !is_null($this->session->flashdata('upload_cost_goods_err_msg')) ) { ?>
                            <div style="font-weight: bold; font-style: italic; color: #ff0000;">
                                <?php echo $this->session->flashdata('upload_cost_goods_err_msg'); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div style="font-weight:bold;color:red;">Note: After exporting the data. Pls. save the file as XLS/XLSX.</div>

                            <div style="height:10px;"></div>

                            <div class="form-group">
                                <label class="col-md-3 col-sm-3 col-xs-12" for="">Category</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="category" name="category" class="col-md-7 col-xs-12 select2" style="width:300px;height:20px;margin-left:-10px;">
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

                                <div>
                                    <button type="button" id="export" class="btn btn-round btn-success"> Download </button>&nbsp;
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="frm-upload-deduction-xls" action="<?php echo base_url(); ?>index.php/item_setup/do_upload_cost_goods" method="post" class="form-horizontal form-label-left" enctype="multipart/form-data">
                        <table class="table">
                            <tbody>
                                <tr>
                                </tr>
                                <tr>
                                    <td style="width: 100px;"><strong>File: </strong></td>
                                    <td>
                                        <input type="file" name="item" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                            <button type="submit" id="save" class="btn btn-round btn-success"> Upload </button>&nbsp;
                        </div>
                    </form>

                    <div class="clearfix"></div>

                    <div>
                        <button type="button" id="update" style="width:100%;" class="btn btn-round btn-primary"> Update </button>&nbsp;
                    </div>

                    <div class="form-group">
                        <div id="item_table" style="overflow-y:auto;">
                            
                        </div>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->
