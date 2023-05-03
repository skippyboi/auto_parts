$(document).ready(function(){
    $.post(base_url+'item_setup/get_upload_item',function(response){
        $('#item_table').html(response).promise().done();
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
				unit_measure : $(val).find('td:eq(3)').text(),
				model : $(val).find('td:eq(4)').text(),
				year : $(val).find('td:eq(5)').text(),
				brand : $(val).find('td:eq(6)').text(),
				oem_no : $(val).find('td:eq(7)').text(),
				position : $(val).find('td:eq(8)').text(),
				size : $(val).find('td:eq(9)').text(),
				cost_goods : remove_comma($(val).find('td:eq(10)').text()),
				supplier : $(val).find('td:eq(11)').text(),
				price : remove_comma($(val).find('td:eq(12)').text())
			}
			data.push(obj);
		});

        console.log(data);

        if(data.length > 0){
            $post = {
        		data : JSON.stringify(data)
        	}

            $.post(base_url+'item_setup/update_upload_item',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'item_setup/upload_item';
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