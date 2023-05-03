$(document).ready(function(){
    $.post(base_url+'withdraw/get_withdraw_type',function(response){
        $('#table').html(response).promise().done(function(){
            $('#datatable').DataTable({keys:true});
        });
    })

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            withdraw_type : $('#withdraw_type').val()
        }

        $.post(base_url+'withdraw/type_save',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                location.reload('true');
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
        var bool = confirm('Are you sure to Proceed to Delete?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'/withdraw/type_delete',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Deleted');
                location.reload('true');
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
        });;
    });

    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"withdraw_type_setup?id="+id+"&mode="+mode;
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            withdraw_type_id : $('#withdraw_type_id').val(),
            withdraw_type : $('#withdraw_type').val(),
        }

        $.post(base_url+'withdraw/type_update',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                location.reload('true');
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