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

    $('#payment_list_table').DataTable({keys:true});

    $post = {
        datefrom : $('.date_from').val(),
        dateto : $('.date_to').val()
    }

    $.post(base_url+'payment/get_payment',$post,function(response){
        if(response > '1'){
            $('.data_content').html(response).promise().done(function(){
                $('#payment_list_table').DataTable({keys:true,"order":[[2,'desc']]});
            });
        }
    });

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post(base_url+'payment/get_payment',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response).promise().done(function(){
                	$('#payment_list_table').DataTable({keys:true,"order":[[2,'desc']]});
                });
            }
        });
    });

    $('body').on('click','#payment_details',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	console.log(id);

    	$.fancybox.showLoading();
    	$.post(base_url+'payment/payment_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });

    $('body').on('click','#modify',function(){
        var bool = confirm('Are you sure you want to Modify?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"payment?id="+id+"&mode="+mode;
    });

    $('body').on('click','#print',function(){
        var bool = confirm('Are you sure you want to Print?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        window.open(base_url+'payment/print_payment'+'/'+id,'_blank');
    });

    $('#export').on('click',function(){
        var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        var datefrom = $('.date_from').val();
        var dateto = $('.date_to').val();

        document.location.href = base_url+'payment/run_export?datefrom='+datefrom+'&dateto='+dateto;
    });

    $('body').on('click','#cancel',function(){
        var bool = confirm('Are you sure you want to Cancel?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'payment/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
    });
});