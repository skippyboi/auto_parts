	
<div class="right_col" role="main" style="background:#FFFFFF;">

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_content" style="min-height:1000px;">
            <div class="x_title">
                <h3 class="col-left"><?php echo $this->layout->pagename;?></h3>
               

                <div style="clear: both"></div>

                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Customer</div>
                            <select id="customer" name="customer" class="form-control" style="width:250px;">
                                <option value="">-Select Customer-</option>
                                <?php
                                    if(!empty($customers)){
                                        foreach($customers as $row){
                                ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->customer_name;?></option>
                                <?php
                                        }
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="form-group inline">
                            <label class="control-label col-md-12 col-sm-12 col-xs-12" style="font-size:xx-large;" for="">Balance: <span class="balance" style="font-size:xxx-large;">0.00</span></label>
                        </div>

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>
                    </div>

                    <div class="col-md-2" style="text-align:right;">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">&nbsp;</div>
                        </div>

                        <div class="form-group inline">
                            <button type="button" id="print" class="btn btn-round btn-success">Print</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="data_content" style="width:50%;">
                <div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
                    <table id="customer_ledger_table" class="table table-striped table-bordered datatable table-responsive">
                        <thead>
                            <tr>
                                <th class="text-center">Transaction Date</th>
                                <th class="text-center">Transaction No</th>
                                <th class="text-center">Debit</th>
                                <th class="text-center">Credit</td>
                                <th class="text-center">Balance</t>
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