$(document).ready(function(){
	$('#btn-view-ap-aging').on('click',function(){
		var branch_id = $('#branch option:selected').val();

		$.fancybox.showLoading();
		$.post(base_url+'reports/get_ap_aging',{branch_id:branch_id},function(response){
			$.fancybox.hideLoading();
			$('.data_content').html(response).promise().done(function() { 
				//$('.datatable').DataTable();
			});
		});
	});

	$('body').on('click', '#btn-print-ap-aging', function() {
		var branch_id = $('#branch option:selected').val(); 
		
		window.open(base_url+'reports/print_ap_aging?branch_id='+branch_id,'_blank');
	});

	$('#btn-export-ap-aging').on('click',function(){
		var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        var branch_id = $('#branch option:selected').val();
		
		document.location.href = base_url+'reports/run_export_ap_aging?branch_id='+branch_id;
	});
});