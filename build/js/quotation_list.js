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

    $.post(base_url+'sales/get_quotation',$post,function(response){
        if(response > '1'){
            $('.data_content').html(response).promise().done(function(){
                $('#sales_list_table').DataTable({keys:true,"order":[[0,'desc']]});
            });
        }
    });

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post(base_url+'sales/get_quotation',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response).promise().done(function(){
                	$('#sales_list_table').DataTable({keys:true,"order":[[0,'desc']]});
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
    	$.post(base_url+'sales/quotation_items_details',{id:id},function(response){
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

        window.open(base_url+'sales/print_quotation'+'/'+id,'_blank');
    });

    $('body').on('click','.cancel',function(){
        var bool = confirm('Are you sure you want to Cancel?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'sales/quotation_cancel',{id:id},function(response){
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

        /*window.location.href = base_url+'sales/modify/'+id;*/
    });

    $('body').on('click','.pickup',function(){
        var bool = confirm('Are you sure you want to PICKUP');

        if(!bool)
        {
            return false;
        }

        var id = $(this).attr('data-id');
    });

    $('body').on('click','.deliver',function(){
        var bool = confirm('Are you sure you want to DELIVER');

        if(!bool)
        {
            return false;
        }

        var id = $(this).attr('data-id');
    });
});