<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <section class="content invoice">
                <!-- title row -->
                  	<div class="row">
                        <div class="col-xs-12 invoice-header">
                          	<h1>
                                <i class="fa fa-globe"></i> Set Access Time
                                <small class="pull-right">&nbsp;</small>
                            </h1>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                            <b>Time From:</b> <input type="text" id="time_from" value="<?php echo $time[0]['time_from'];?>" />
                            <br>
                            <b>Time End:</b> <input type="text" id="time_end" value="<?php echo $time[0]['time_end'];?>" /><button type="button" id="update_access_time" class="btn btn-primary btn-xs btn-round" data-id="1">Update</button><span style="color:red;font-weight:bold;" id="update_notification"></span>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                         
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                         
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->                    
                </section>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('#update_access_time').on('click',function(){
        $.fancybox.showLoading();
        $.post(base_url+'users/update_access_time',{id:$(this).attr('data-id'),time_from:$('#time_from').val(),time_end:$('#time_end').val()},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                $('#update_notification').html('Successfully Updated');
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