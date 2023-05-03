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
});