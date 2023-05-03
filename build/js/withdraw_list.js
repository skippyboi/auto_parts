$(document).ready(function(){
    $('.date_from').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $post = {
        datefrom : $('.date_from').val(),
        dateto : $('.date_to').val(),
        type : $('#type option:selected').val()
    }

    $.post(base_url+'withdraw/get_withdraw',$post,function(response){
        if(response > '1'){
            $('.data_content').html(response).promise().done(function(){
                $('#withdraw_list_table').DataTable({keys:true,"order":[[0,'desc'],[1,'desc'],[2,'desc']]});
            });
        }
    });

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val(),
            type : $('#type option:selected').val()
        }

        $.post(base_url+'withdraw/get_withdraw',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response).promise().done(function(){
                	$('#withdraw_list_table').DataTable({keys:true,"order":[[0,'desc'],[1,'desc'],[2,'desc']]});
                });
            }
        });
    });

    $('body').on('click','.approve',function(){
        var bool = confirm('Are you sure you want to Approve?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	$.post(base_url+'withdraw/approve',{id:id},function(response){
    		if($.trim(response) == '1'){
    			$post = {
		            datefrom : $('.date_from').val(),
		            dateto : $('.date_to').val()
		        }

		        $.post(base_url+'withdraw/get_withdraw',$post,function(response){
		            if(response > '1'){
		                $('.data_content').html(response).promise().done(function(){
		                	$('#withdraw_list_table').DataTable({keys:true,"order":[[0,'desc']]});
		                });
		            }
		        });
    		}
    	});
    });

    $('body').on('click','#item_details',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	console.log(id);

    	$.fancybox.showLoading();
    	$.post(base_url+'withdraw/withdraw_items_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });

    $('body').on('click','.print',function(){
        var bool = confirm('Are you sure you want to Print?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        window.open(base_url+'withdraw/print_withdraw'+'/'+id,'_blank');
    });

    $('body').on('click','.cancel',function(){
        var bool = confirm('Are you sure you want to Cancel?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'withdraw/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
    });

    $('body').on('click','.modify',function(){
        var bool = confirm('Are you sure you want to Modify?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'withdraw/withdraw_update_remarks',{id:id},function(response){
            $.fancybox(response,{
                width     : 800,
                fitToView : false,
                autoSize  : false,
            })
        });

       /* window.location.href = base_url+'withdraw/modify/'+id;*/
    });

    $('#print').on('click',function(){
        var datefrom = $('.date_from').val();
        var dateto = $('.date_to').val();
        var type = $('#type option:selected').val();

        window.open(base_url+'withdraw/print_withdraw_list?datefrom='+datefrom+'&dateto='+dateto+'&type='+type,'_blank');
    });

    $('#export').on('click',function(){
        var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        var datefrom = $('.date_from').val();
        var dateto = $('.date_to').val();
        var type = $('#type option:selected').val();

        document.location.href = base_url+'withdraw/run_export?datefrom='+datefrom+'&dateto='+dateto+'&type='+type;
    });

    $post = {
        datefrom : $('.date_from').val(),
        dateto : $('.date_to').val(),
    }

    $.post(base_url+'withdraw/get_return',$post,function(response){
        if(response > '1'){
            $('.data_content1').html(response).promise().done(function(){
                $('#returnlist_table').DataTable({keys:true,"order":[[1,'desc']]});
            });
        }
    });

    $('#filter_return').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post(base_url+'withdraw/get_return',$post,function(response){
            if(response > '1'){
                $('.data_content1').html(response).promise().done(function(){
                    $('#returnlist_table').DataTable({keys:true,"order":[[0,'desc']]});
                });
            }
        });
    });
});