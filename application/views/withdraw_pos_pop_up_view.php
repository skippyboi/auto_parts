<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <section class="content invoice">
                  	<div class="row">
                        <div class="col-xs-12 invoice-header">
                          	<h1>
                                <i class="fa fa-globe"></i> RETURN
                                <small class="pull-right">LOCATION: <spam style="font-weight:bold;color:blue;"><?php echo $branch->branch_name;?></spam></small>
                            </h1>
                        </div>
                    </div>
                    <div class="row invoice-info">
                        <div class="col-sm-12 invoice-col">
                            <input type="hidden" id="desc" value="<?php echo $item_description;?>" />
                            <input type="hidden" id="itemid" value="<?php echo $item_id; ?>" />
                            <input type="hidden" id="bin_location" value="<?php echo $bin_location;?>" />
                            <input type="hidden" id="smode" value="<?php echo $session_mode;?>" />
                            <input type="hidden" id="branchid" value="<?php echo $branch_id;?>" />
                            <input type="hidden" id="transid" value="<?php echo $trans_id;?>" />
                            <input type="hidden" id="transno" value="<?php echo $trans_no;?>" />
                            <b>ITEM DESCRIPTION: <span style="color:blue;font-style:italic;"><?php echo $item_description;?></span></b>
                            <br>
                            <b>QTY: </b><input type="text" id="qty" value="<?php echo $qty;?>" style="width:100px;" />
                            <br>
                            <b>BIN LOCATION: <span style="color:blue;font-style:italic;"><?php echo $bin_location;?></span></b>
                            <br>
                            <b>RETURN BY: </b><input type="text" id="return_by" value="" style="width:200px;" />
                            <br>
                            <span id="return_item" class="btn btn-sm btn-primary fa fa-upload" style="margin-top:10px;">&nbsp;Return Item</span>
                            <span id="return_notification" style="font-style:italic;color:red;"></span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('#return_item').on('click',function(){
        var desc = $('#desc').val();

        var bool = confirm("Are you sure to Return Item ("+desc+")?");

        if(!bool){
            return false;
        }

        var return_by = $('#return_by').val();

        if(return_by == ''){
            alert('Return By is Empty!');
            return false;
        }

        $post = {
            item_id : $('#itemid').val(),
            qty : $('#qty').val(),
            bin_location : $('#bin_location').val(),
            mode : $('#smode').val(),
            return_by : $('#return_by').val(),
            branch_id : $('#branchid').val(),
            trans_id : $('#transid').val(),
            trans_no : $('#transno').val()
        }

        $.fancybox.showLoading();
        $.post(base_url+'withdraw/return_item',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                $('#return_notification').html('Successfully Returned');
                setTimeout(function(){
                    location.reload();
                },2000);
            }
        }).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });
    });
});
</script>