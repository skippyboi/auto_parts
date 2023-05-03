	
<div class="right_col" role="main" style="background:#FFFFFF;">

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_content" style="min-height:1000px;">
            <div class="x_title">
                <h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
                <div class="form-group">
                    <label class="col-md-10 col-sm-3 col-xs-12 col-right text-right" style="padding: 0px;">
                        <button type="button" id="close_cashier" class="btn btn-round btn-success">Close Cashier</button>
                    </label>
                </div>

                <div style="clear: both"></div>

                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>
                    </div>

                    <div class="col-md-2" style="text-align:right;">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Date From</div>
                            <input type="text" class="form-control date_from date-picker" style="width:250px;" value="<?php if(!empty($datefrom)){ echo date('m/d/Y',strtotime($datefrom)); }else{ echo date('m/d/Y'); } ?>">
                        </div>

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Date To</div>
                            <input type="text" class="form-control date_to date-picker" style="width:250px;" value="<?php if(!empty($dateto)){ echo date('m/d/Y',strtotime($dateto)); }else{ echo date('m/d/Y'); } ?>">
                        </div>

                        <div class="form-group inline">
                            <button type="button" id="filter" class="btn btn-round btn-success">Search</button>
                            <button type="button" id="print" class="btn btn-round btn-success">Print</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="data_content">
                <div class="row">
                    <div class="col-md-6">
                        <table id="z_reading_table" class="table table-striped table-bordered datatable table-responsive">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Total Sales</t>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table id="z_reading2_table" class="table table-striped table-bordered datatable table-responsive">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th class="text-center">Salesman</th>
                                    <th class="text-center">Total Sales</t>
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
</div>