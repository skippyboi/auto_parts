$(document).ready(function(){ 
	$('.datatable').DataTable({keys:true,"order":[[ 0, "desc" ],[1,'desc'],[2,'desc']]});

	$('.date_from,.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	filter();

	$('#filter').on('click',function(){
		filter();
    });

    $('#close_cashier').on('click',function(){
		var bool = confirm('Close All Transactions Today?');

        if(!bool){
            return false;
        }

		$.fancybox.showLoading();
		$.post(base_url+'home/close_transactions',function(response){
			$.fancybox.hideLoading();
			if(response > '0'){
				alert('Transactions Closed!');
				location.reload();
			}
		});
	});

	$('#print').on('click',function(){
		var datefrom = $('.date_from').val();
		var dateto = $('.date_to').val();

		var bool = confirm('Print '+datefrom+'-'+dateto+'?');

        if(!bool){
            return false;
        }

		window.open(base_url+'home/print_z_reading?datefrom='+datefrom+'&dateto='+dateto,'_blank');
	});
});
function filter(){
	var datefrom = $('.date_from').val();
	var dateto = $('.date_to').val();

	$post = {
		datefrom : datefrom,
		dateto : dateto
	}

	$.fancybox.showLoading();
	$.post(base_url+'home/get_z_reading',$post,function(response){
		$.fancybox.hideLoading();
		if(response > '1'){
			$('.data_content').html(response).promise().done(function(){
				$('#z_reading_table').DataTable({keys:true,"order":[[2,'desc']]});
				$('#z_reading2_table').DataTable({keys:true,"order":[[2,'desc']]});
			});
		}
	});
}