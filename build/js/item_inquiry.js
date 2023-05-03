$(document).ready(function(){
	$('#keyword').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_code = $('#keyword').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_item_keyword',{item_code:item_code},function(response){
                $.fancybox.hideLoading();
                $('#item_table').html(response).promise().done(function(){
                    $('#item_datatable').DataTable({keys:true});
                });
            });
        }
    });

    $('#keyword').on('click',function(){
        $('#keyword').val('');
    });

    $('#search_item_desc').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_desc = $('#search_item_desc').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_item_desc',{item_desc:item_desc},function(response){
                $.fancybox.hideLoading();
                $('#item_table').html(response).promise().done(function(){
                    $('#item_datatable').DataTable({keys:true});
                });
            });
        }
    });

    $('#search_item_desc').on('click',function(){
        $('#search_item_desc').val('');
    });

    $('body').on('click','.view_stock_card',function(){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
        var qty = $(this).attr('data-qty');
        var branch_id = $('#branch option:selected').val();
        var mode = $(this).attr('data-mode');

        $post = {
            id : id,
            name : name,
            qty : qty,
            branch_id : branch_id,
            mode : mode
        }

        $.fancybox.showLoading();
        $.post(base_url+'inventory/stock_card',$post,function(response){
            $.fancybox(response,{
                fitToView : true,
                autoSize  : true,
            })
        });
    });
});