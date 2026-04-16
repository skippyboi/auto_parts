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

    $('body').on('click','.details',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('View '+trans_no+'?');

        if(!bool){
            return false;
        }

		$.fancybox.showLoading();
		$.post(base_url+'cashier/get_details',{id:id},function(response){
			$.fancybox(response,{
				width:1200,
				fitToview:false,
				autosize:false
			});
		});
	});

	$('body').on('click','.delete',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Delete '+trans_no+'?');

        if(!bool){
            return false;
        }

        $.fancybox.showLoading();
        $.post(base_url+'cashier/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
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
	$.post(base_url+'cashier/get_cashier_po',$post,function(response){
		$.fancybox.hideLoading();
		if(response > '1'){
			$('.data_content').html(response).promise().done(function(){
				$('#cashier_table').DataTable({keys:true,"order":[[2,'desc']]});
			});
		}
	});

	$.post(base_url+'cashier/get_total_purchased',$post,function(response){
		$('.total_purchased').text(comma(round2Fixed(response)));
	});

	$.post(base_url+'cashier/get_total_punpaid',$post,function(response){
		$('.total_punpaid').text(comma(round2Fixed(response)));
	});

	$.post(base_url+'cashier/get_total_disbursed',$post,function(response){
		$('.total_disbursed').text(comma(round2Fixed(response)));
	});
}