$(document).ready(function(){
	$('.select2').select2();

	$('.date_from').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$('#category').on('change',function(){
		var category_id = $('#category option:selected').val();

		$.getJSON(base_url+'item_setup/get_items_category',{category_id:category_id}, function(json){
			$('#item option:gt(0)').remove();
			$('#item option:first').val('0');
			$('#item option:first').text('Select Item');
			for(var i = 0; i < json.length; i++){
				$('<option/>').attr('value', json[i]['id']).text(json[i]['item_name']).appendTo($('#item'));
			}
		});
	});


	$('#Search').on('click', function(){
		var item_id = $('#item option:selected').val();
		var datefrom = $('.date_from').val();
		var dateto = $('.date_to').val();
		// $post ={
		//  item_id : $('#item option:selected').val(),
		//  datefrom : $('.datefrom').val(),
		
		//  dateto : $('.dateto').val()
		// }
		$.post(base_url+'item_setup/get_sale_detail',{item_id:item_id, datefrom:datefrom, dateto:dateto},function(response){
			$('.data_content').html(response).promise().done(function(){
				$('#monitoring_list_table').DataTable({keys:true});
			});
		})
	});
});