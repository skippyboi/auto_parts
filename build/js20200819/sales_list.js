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
        dateto : $('.date_to').val()
    }

    $.post(base_url+'sales/get_sales',$post,function(response){
        if(response > '1'){
            $('.data_content').html(response).promise().done(function(){
                $('#sales_list_table').DataTable({keys:true,"order":[[2,'desc']]});
            });
        }
    });

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post(base_url+'sales/get_sales',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response).promise().done(function(){
                	$('#sales_list_table').DataTable({keys:true,"order":[[2,'desc']]});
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

    	$.post(base_url+'sales/approve',{id:id},function(response){
    		if($.trim(response) == '1'){
    			$post = {
		            datefrom : $('.date_from').val(),
		            dateto : $('.date_to').val()
		        }

		        $.post(base_url+'sales/get_sales',$post,function(response){
		            if(response > '1'){
		                $('.data_content').html(response).promise().done(function(){
		                	$('#sales_list_table').DataTable({keys:true,"order":[[2,'desc']]});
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
    	$.post(base_url+'sales/sales_items_details',{id:id},function(response){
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

        window.open(base_url+'sales/print_invoice'+'/'+id,'_blank');
    });

    $('body').on('click','.printd',function(){
        var bool = confirm('Are you sure you want to Print?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        window.open(base_url+'sales/print_invoice'+'/'+id+'/wo','_blank');
    });

    $('body').on('click','.cancel',function(){
        var bool = confirm('Are you sure you want to Cancel?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'sales/cancel',{id:id},function(response){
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

        window.location.href = base_url+'sales/modify/'+id;
    });

    $('body').on('click','.pickup',function(){
        var bool = confirm('Are you sure you want to set to Pick Up?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'sales/pickup',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
    });

     $('body').on('click','.deliver',function(){
        var bool = confirm('Are you sure you want to set to Delivery?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'sales/delivery',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
    });

    $('#export').on('click',function(){
        var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        var datefrom = $('.date_from').val();
        var dateto = $('.date_to').val();

        document.location.href = base_url+'sales/run_export?datefrom='+datefrom+'&dateto='+dateto;
    });

    $('body').on('click','.modifym',function(){
        var bool = confirm('Are you sure you want to Modify?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        window.location.href = base_url+'sales/modifym/'+id;
    });
});