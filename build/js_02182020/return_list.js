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

    $('#division').select2();
    $('#type').select2();
    $('#return_list_table').DataTable({keys:true});

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val(),
            type : $('#type option:selected').val()
        }

        $.post(base_url+'returns/get_returns',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response).promise().done(function(){
                	$('#return_list_table').DataTable({keys:true});
                });
            }
        });
    });

    $('body').on('click','#item_details',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	$post = {
            id : $(this).attr('data-id'),
            ref_id : $(this).attr('data-refid'),
            ref_type : $(this).attr('data-reftype'),
            ref_no : $(this).attr('data-refno')
        }

    	$.fancybox.showLoading();
    	$.post(base_url+'returns/return_items_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });

    $('body').on('click','.print',function(){
        var bool = confirm('Are you sure you want to Print Return?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');
        var ref_id = $(this).attr('data-refid');
        var ref_type = $(this).attr('data-reftype');
        var ref_no = $(this).attr('data-refno');
        var ref_date = $(this).attr('data-refdate');

        window.open(base_url+'returns/print_return'+'/'+id+'/'+ref_id+'/'+ref_type+'/'+ref_no+'/'+ref_date,'_blank');
    });

    $('body').on('click','#cancel',function(){
        var bool = confirm('Are you sure you want to Cancel Return?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id'),
            ref_id : $(this).attr('data-refid'),
            ref_type : $(this).attr('data-reftype')
        }

        $.fancybox.showLoading();
        $.post(base_url+'returns/cancel_return',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                window.location.href = base_url+'returns/return_list';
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
    })
});