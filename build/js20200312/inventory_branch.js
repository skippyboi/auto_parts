$(document).ready(function(){
	$('.select2').select2();

	$('#category2').on('change',function(){
		$.fancybox.showLoading();
		$.post(base_url+'inventory_branch/inventory',{category_id:$('#category2 option:selected').val()},function(response){
			$.fancybox.hideLoading();
			$('.data_content').html(response).promise().done(function(){
				$('.inventory').DataTable({keys:true});
			});
		});
	});
});