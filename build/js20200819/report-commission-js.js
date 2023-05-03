$(document).ready(function(){
	$('#date_from, #date_to').datepicker({
		'dateFormat': 'yy-mm-dd', 
		'onSelect': function(dateText) {
			view_commission_report_table();
		}
	});

	$('#sales_agent').on('change',function(){
		view_commission_report_table();
	});

	$('.select2').select2();
	
	view_commission_report_table();
	click_print_commission_report_btn();

	$('#btn-export-commission-report').on('click',function(){
		var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }
		
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var sales_agent = $('#sales_agent option:selected').val();

		document.location.href = base_url+'reports/run_export_commission?datefrom='+date_from+'&dateto='+date_to+'&sales_agent='+sales_agent;
	});
});

function click_print_commission_report_btn() { 
	$('body').on('click', '#btn-print-commission-report', function() { 
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var sales_agent = $('#sales_agent option:selected').val();
		
		window.open(base_url+'reports/print_commission_report/'+date_from+'/'+date_to+'/'+sales_agent);
	});
}

function view_commission_report_table() {
	$post = {
		date_from : $('#date_from').val(),
		date_to : $('#date_to').val(),
		sales_agent : $('#sales_agent option:selected').val()
	}

	$.post(base_url+'reports/get_commission_report', $post, function(res) { 
		$('#commission-report-container').html(res).promise().done(function() { 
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