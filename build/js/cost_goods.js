$(document).ready(function(){
    $('#category').select2();

    $.post(base_url+'item_setup/get_cost_goods',function(response){
        $('#item_table').html(response).promise().done();
    });

    $('#export').on('click',function(){
        $post = {
            category : $('#category option:selected').val(),
        }

        if($post.category == '0'){
            alert('Please select category!');
            return false;
        }

        document.location.href = base_url+'item_setup/run_export_cost_goods?category_id='+$post.category;
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('td:eq(0)').text(),
				item_code : $(val).find('td:eq(1)').text(),
				item_description : $(val).find('td:eq(2)').text(),
				cost_goods : remove_comma($(val).find('td:eq(4)').text()),
				supplier : $(val).find('td:eq(5)').text(), 
				price : remove_comma($(val).find('td:eq(3)').text())
			}
			data.push(obj);
		});

        console.log(data);

        if(data.length > 0){
            $post = {
        		data : JSON.stringify(data)
        	}

            $.post(base_url+'item_setup/save_cost_goods',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Updated');
	                window.location.href = base_url+'item_setup/cost_goods';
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
        }
    });
});