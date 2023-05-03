$(document).ready(function(){
    $('.select2').select2();

    $.post(base_url+'payment/get_all_payment_accounts',function(response){
        $('#list_table').html(response).promise().done(function(){
            $('#list_datatable').DataTable({keys:true});
        });
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            payment_account : $('#payment_account').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code'),
            amount : $('#amount').val()
        }

        $.post(base_url+'payment/save_payment_account',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = base_url+'payment/payment_accounts';            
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

    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"payment/payment_accounts?id="+id+"&mode="+mode;
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#payment_account_id').val(),
            payment_account : $('#payment_account').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code'),
            amount : $('#amount').val()
        }

        $.post(base_url+'payment/update_payment_account',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                window.location.href = base_url+'payment/payment_accounts';             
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

    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'payment/delete_payment_account',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                window.location.href = base_url+'payment/payment_accounts';             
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