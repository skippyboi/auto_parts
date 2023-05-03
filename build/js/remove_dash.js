$(document).ready(function(){
	$('#category').select2();
	$('#limit').select2();

	$('#remove').on('click',function(){
		var bool = confirm('Are you sure to Remove Dash?');

        if(!bool){
            return false;
        }

        $post = {
    		category_id : $('#category option:selected').val(),
    		category_name : $('#category option:selected').text(),
    	}

    	$.fancybox.showLoading();
    	$.post(base_url+'home/update_remove_dash',$post,function(response){
    		if($.trim(response) == '1'){
    			$.fancybox.hideLoading();
    			$('#remove').addClass('disabled');
                $('#remove').html('Successfully Removed');
                alert($post.category_name+' Done!');
                window.location.href = base_url+'home/remove_dash';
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