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

	$('body').on('click','.details_cash',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('View '+trans_no+'?');

        if(!bool){
            return false;
        }

		$.fancybox.showLoading();
		$.post(base_url+'order/get_details',{id:id},function(response){
			$.fancybox(response,{
				width:1200,
				fitToview:false,
				autosize:false
			});
		});
	});

	$('body').on('click','.details_credit',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('View '+trans_no+'?');

        if(!bool){
            return false;
        }

		$.fancybox.showLoading();
		$.post(base_url+'order/get_details',{id:id},function(response){
			$.fancybox(response,{
				width:1200,
				fitToview:false,
				autosize:false
			});
		});
	});

	$('body').on('click','.delete_cash',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Delete '+trans_no+'?');

        if(!bool){
            return false;
        }

        $.fancybox.showLoading();
        $.post(base_url+'order/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
	});

	$('body').on('click','.delete_credit',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Delete '+trans_no+'?');

        if(!bool){
            return false;
        }

        $.fancybox.showLoading();
        $.post(base_url+'order/cancel',{id:id},function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                location.reload();
            }
        });
	});

	$('body').on('click','.print_cash',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Print '+trans_no+'?');

        if(!bool){
            return false;
        }

		window.open(base_url+'order/print_cash_receipt?id='+id,'_blank');
	});

	$('body').on('click','.print_credit',function(){
		var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Print '+trans_no+'?');

        if(!bool){
            return false;
        }

		window.open(base_url+'order/print_credit_receipt?id='+id,'_blank');
	});

	$('body').on('click','.edit_cash',function(){
        var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var bool = confirm('Edit '+trans_no+'?');

        if(!bool){
            return false;
        }

        window.location.href = base_url+'order/edit_cash?id='+id;
    });

	$('body').on('click','.edit_credit',function(){
        var id = $(this).attr('data-id');
		var trans_no = $(this).attr('data-transno');
		var customer_id = $(this).attr('data-customer');
		var bool = confirm('Edit '+trans_no+'?');

        if(!bool){
            return false;
        }

        window.location.href = base_url+'order/edit_credit?id='+id+'&customer_id='+customer_id;
    });
});

function filter(){
	cash_tab();

	$('#credit-tab').on('click',function(){
		$('#tab_cash').empty();
		credit_tab();
	});

	$('#cash-tab').on('click',function(){
		$('#tab_credit').empty();
		cash_tab();
	});
}

function cash_tab(){
	var datefrom = $('.date_from').val();
	var dateto = $('.date_to').val();

	$post = {
		datefrom : datefrom,
		dateto : dateto
	}

	$.fancybox.showLoading();
	$.post(base_url+'order/get_cash_tab',$post,function(response){
		$.fancybox.hideLoading();
		if(response > '1'){
			$('#tab_cash').html(response).promise().done(function(){
				$('#cash_table').DataTable({keys:true,"order":[[2,'desc']]});
			});
		}
	});
}

function credit_tab(){
	var datefrom = $('.date_from').val();
	var dateto = $('.date_to').val();

	$post = {
		datefrom : datefrom,
		dateto : dateto
	}

	$.fancybox.showLoading();
	$.post(base_url+'order/get_credit_tab',$post,function(response){
		$.fancybox.hideLoading();
		if(response > '1'){
			$('#tab_credit').html(response).promise().done(function(){
				$('#credit_table').DataTable({keys:true,"order":[[2,'desc']]});
			});
		}
	});
}
