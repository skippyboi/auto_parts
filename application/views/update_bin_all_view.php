<div class="row">
    <div class="col-md-12">
        <div class="x_panel" style="height:200px;">
            <div class="x_title">
            </div>
            <div class="x_content">
                <section class="content invoice">
                  	<div class="row">
                        <input type="hidden" id="item_id" value="<?php echo $id;?>" />
                        <input type="hidden" id="old_bin" value="<?php echo $bin;?>" />
                        <input type="hidden" id="mode" value="<?php echo $mode;?>" />
                        <div class="col-xs-12 invoice-header">
                          	<h1>
                                <i class="fa fa-globe"></i> Update Bin All Per Item
                            </h1>
                        </div>
                    </div>
                    
                    <div class="ln-solid"></div>

                    <div class="row">
                        <div class="row invoice-info">
                            <div class="col-sm-12 invoice-col">
                                <b>ITEM DESCRIPTION: <font style="color:red;"><?php echo $description;?></font></b>
                                <br>
                                <b>BIN LOCATION: <font style="color:red;"><?php echo $bin;?></font></b>
                                <br>
                                <b>MODE:</b> <font style="color:red;"><?php echo $mode;?></font>
                                <br>
                                <b>NEW BIN LOCATION:</b> <input type="text" id="new_bin" value="<?php echo $bin;?>" /><span class="btn btn-xs btn-primary btn-round" id="update_bin">Update Bin</span></font>
                                <br>
                                <b><span id="notification" style="color:red;font-weight:italic;"></span></b>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('#update_bin').on('click',function(){
        var bool = confirm('Are you sure to Update Bin of this Item?');

        if(!bool){
            return false;
        }

        $post = {
            item_id : $('#item_id').val(),
            old_bin : $('#old_bin').val(),
            mode : $('#mode').val(),
            new_bin : $('#new_bin').val()
        }

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/update_bin',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                $('#notification').html('SUCCESSFULLY UPDATED');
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