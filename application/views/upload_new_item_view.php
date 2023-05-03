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
                        <?php if ( !is_null($this->session->flashdata('upload_item_msg')) ) { ?>
                            <div style="font-weight: bold; font-style: italic; color: green;">
                                <?php echo $this->session->flashdata('upload_item_msg'); ?>
                            </div>
                        <?php } ?>
                        <?php if ( !is_null($this->session->flashdata('upload_item_err_msg')) ) { ?>
                            <div style="font-weight: bold; font-style: italic; color: #ff0000;">
                                <?php echo $this->session->flashdata('upload_item_err_msg'); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <form id="frm-upload-deduction-xls" action="<?php echo base_url(); ?>index.php/item_setup/do_upload_new_item" method="post" class="form-horizontal form-label-left" enctype="multipart/form-data">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td style="width: 100px;"><strong>Item: </strong></td>
                                    <td>
                                        <input type="file" name="item" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                            <button type="submit" class="btn btn-round btn-success"> Upload </button>&nbsp;
                        </div>
                    </form>

                    <div>
                        <a href="<?php echo base_url().'uploads/item/new_item_upload.xls';?>"><button type="button" id="download" class="btn btn-round btn-primary"> Download Format </button></a>&nbsp;
                    </div>

                    <div class="clearfix"></div>

                    <div class="form-group">
                        <div id="item_table" style="overflow-y:auto;">
                            
                        </div>
                    </div>

                    <div>
                        <button type="button" id="save" class="btn btn-round btn-primary"> Save </button>&nbsp;
                    </div>
                    
      			</div>
    		</div>
  		</div>
	</div>
</div>
<!-- /page content -->
