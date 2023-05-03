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
                        <div class="row">
                            <div class="col-md-6">
                                
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="items" class="select2" style="width:500px;">
                                            <option value="0">Select</option>
                                            <?php
                                                if(count($items) > 0){
                                                    foreach($items as $row){
                                            ?>
                                            <option value="<?php echo $row->id;?>"><?php echo $row->item_description; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>                            

                            <div class="col-md-6">
                                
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
                                </tr>               
                            </thead>
                        
                            <tbody class="item_contents">
                                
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
                                        <button type="button" id="m_save" class="btn btn-round btn-success">Save</button>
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