$(document).ready(function(){
    $('.select2').select2();

    $.post(base_url+'branch_setup/get_all_data',function(response){
        $('#project_table').html(response).promise().done(function(){
            $('#project_datatable').DataTable({keys:true});
        });
    });

    $('#project_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            branch_code : $('#project_code').val(),
            project_name : $('#project_name').val(),
            location : $('#location').val(),
            city : $('#city').val(),
            supplier_id : $('#supplier option:selected').val(),
            type : $('#type option:selected').val(),
            mode : $('#mode option:selected').val()
        }

        $.post(base_url+'branch_setup/save_project',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#project_save').addClass('disabled');
                $('#project_save').html('Successfully Saved');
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

    $('body').on('click','#modify_project',function(){
        var id = $(this).attr('data-id');
        var branch_code = $(this).attr('data-code');
        var project_name = $(this).attr('data-projectname');
        var location = $(this).attr('data-location');
        var city = $(this).attr('data-city');
        var supplier_id = $(this).attr('data-supplier');
        var type = $(this).attr('data-type');
        var mode = $(this).attr('data-mode');

        $('#project_id').val(id);
        $('#project_code').val(branch_code);
        $('#project_name').val(project_name);
        $('#location').val(location);
        $('#city').val(city);
        $('#supplier').select2('val',supplier_id)
        $('#type').select2('val',type);
        $('#mode').select2('val',mode);

        $('#project_save').attr('style','display:none;');
        $('#project_update').removeAttr('style');
    });

    $('#project_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#project_id').val(),
            project_code : $('#project_code').val(),
            project_name : $('#project_name').val(),
            location : $('#location').val(),
            city : $('#city').val(),
            supplier_id : $('#supplier option:selected').val(),
            type : $('#type option:selected').val(),
            mode : $('#mode option:selected').val()
        }

        $.post(base_url+'branch_setup/update_project',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#project_update').addClass('disabled');
                $('#project_update').html('Successfully Updated');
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

    $('body').on('click','#delete_project',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'branch_setup/delete_project',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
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