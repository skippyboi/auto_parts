$(document).ready(function(){
    $.post(base_url+'qrcodes/get_qrcode_list',function(response){
        if(response > '1'){
            $('.data_content').html(response).promise().done(function(){
            	$('#qrcode_list_table').DataTable({keys:true,"order":[[0,'desc']]});
            });
        }
    });

    $('body').on('click','.print',function(){
        var bool = confirm('Are you sure you want to Print?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        window.open(base_url+'qrcodes/print_qrcode'+'/'+id,'_blank');
    });

    $('body').on('click','.cancel',function(){
        var bool = confirm('Are you sure you want to Cancel?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'qrcodes/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
    });
});