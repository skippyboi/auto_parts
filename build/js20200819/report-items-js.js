$(document).ready(function(){
	$('#btn-view-item-reorder-level').on('click',function(){
		$.fancybox.showLoading();
		$.post(base_url+'reports/get_item_reorder_level',function(response){
			$.fancybox.hideLoading();
			$('.data_content').html(response).promise().done(function() { 
				$('.datatable').DataTable();
			});
		});
	});

	$('#btn-export-item-reorder-level').on('click',function(){
		var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }
		
		document.location.href = base_url+'reports/run_export_item_reorder_level';
	});
});