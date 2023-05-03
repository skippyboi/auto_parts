$(document).ready(function(){
    $.post(base_url+'customer_setup/get_customer',function(response){
        $('#customer_table').html(response).promise().done(function(){
            $('#customer_datatable').DataTable({keys:true});
        });
    })

    $('#b_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            business_name : $('#b_name').val(),
            address : $('#b_address').val(),
            contact_email : $('#b_contact_email').val(),
            contact_no : $('#b_contact_no').val(),
            contact_person : $('#b_contact_person').val(),
            vat : $('#b_vat option:selected').val(),
            branch_agent : $('#b_branch_agent').val(),
            tin_no : $('#b_tin').val(),
            remarks : $('#b_remarks').val()
        }

        $.post(base_url+'customer_setup/customer_save',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#b_save').addClass('disabled');
                $('#b_save').html('Successfully Saved');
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

        $.post(base_url+'/customer_setup/customer_delete',$post,function(response){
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

        window.location.href = base_url+"customer_setup?id="+id+"&mode="+mode;
    });

    $('#b_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            customer_id : $('#customer_id').val(),
            business_name : $('#b_name').val(),
            address : $('#b_address').val(),
            contact_email : $('#b_contact_email').val(),
            contact_no : $('#b_contact_no').val(),
            contact_person : $('#b_contact_person').val(),
            vat : $('#b_vat option:selected').val(),
            branch_agent : $('#b_branch_agent').val(),
            tin_no : $('#b_tin').val(),
            remarks : $('#b_remarks').val()
        }

        $.post(base_url+'customer_setup/customer_update',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                $('#b_update').addClass('disabled');
                $('#b_update').html('Successfully Updated');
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

    $('#export').on('click',function(){
        var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        document.location.href = base_url+'customer_setup/run_export';
    });
        
});