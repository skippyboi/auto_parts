$(document).ready(function(){
	$('#date_from, #date_to').datepicker({
		'dateFormat': 'yy-mm-dd', 
		'onSelect': function(dateText) {
			view_purchase_summary_table();
		}
	});
	
	view_purchase_summary_table();
	click_print_purchase_summary_btn();

	$('#btn-export-purchase-summary').on('click',function(){
		var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();

		document.location.href = base_url+'reports/run_export_purchase_summary?date_from='+date_from+'&date_to='+date_to;
	});
});

function click_print_purchase_summary_btn() { 
	$('body').on('click', '#btn-print-purchase-summary', function() { 
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		
		window.open(base_url+'reports/print_purchase_summary/'+date_from+'/'+date_to);
	});
}

function view_purchase_summary_table() { 
	$.post(base_url+'reports/get_purchase_summary', $('#frm-purchase-summary').serialize(), function(res) { 
		$('#purchase-summary-container').html(res).promise().done(function() { 
			$('.datatable').DataTable();
		});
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