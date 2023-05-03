$(document).ready(function(){
	$('.select2').select2();

	$('#category').on('change',function(){
		var category_id = $('#category option:selected').val();

		$.getJSON(base_url+'item_setup/get_items_category',{category_id:category_id},function(json){
			$('#item option:gt(0)').remove();
			$('#item option:first').val('0');
			$('#item option:first').text('Select Item');
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value',json[i]['id']).text(json[i]['item_name']).appendTo($('#item'));
			}
		});
	});

	$('#Search').on('click',function(){
		var item_id = $('#item option:selected').val();	

		$.post(base_url+'item_setup/get_item_prices',{item_id:item_id},function(response){
	        $('.data_content').html(response).promise().done(function(){ 
	            $('#audit_list_table').DataTable({keys:true});
	        });
	    });
	});
})