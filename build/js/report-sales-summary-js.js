$(document).ready(function(){
	$('#date_from, #date_to').datepicker({
		'dateFormat': 'yy-mm-dd', 
		'onSelect': function(dateText) {
			view_sales_summary_table();
		}
	});

	$('.select2').select2();
	
	view_sales_summary_table();
	click_print_sales_summary_btn();

	$('#sales_agent').on('change',function(){
		view_sales_summary_table();
	});

	$('#customer').on('change',function(){
		view_sales_summary_table();
	});

	view_customer_ledger_table();
	click_print_customer_ledger_btn();

	$('#customer').on('change',function(){
		view_customer_ledger_table();
	});

	$('body').on('click','.details',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	console.log(id);

    	$.fancybox.showLoading();
    	$.post(base_url+'sales/sales_items_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });

    $('#btn-export-sales-summary').on('click',function(){
    	var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

    	var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var sales_agent = $('#sales_agent option:selected').val();
		var customer = $('#customer option:selected').val();
		var remarks = $('#remarks').val();

		document.location.href = base_url+'reports/run_export_sales_summary?datefrom='+date_from+'&dateto='+date_to+'&sales_agent='+sales_agent+'&customer='+customer+'&remarks='+remarks;
    });

    $('#btn-export-customer-ledger').on('click',function(){
    	var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

    	var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var customer = $('#customer option:selected').val();

		document.location.href = base_url+'reports/run_export_customer_ledger?datefrom='+date_from+'&dateto='+date_to+'&customer='+customer;
    });
});

function click_print_sales_summary_btn() { 
	$('body').on('click', '#btn-print-sales-summary', function() { 
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var sales_agent = $('#sales_agent option:selected').val();
		var customer = $('#customer option:selected').val();
		var remarks = $('#remarks').val();
		
		window.open(base_url+'reports/print_sales_summary/'+date_from+'/'+date_to+'/'+sales_agent+'/'+customer+'/'+remarks);
	});
}

function view_sales_summary_table() {
	$post = {
		date_from : $('#date_from').val(),
		date_to : $('#date_to').val(),
		sales_agent : $('#sales_agent option:selected').val(),
		customer : $('#customer option:selected').val(),
		remarks : $('#remarks').val()
	}

	$.post(base_url+'reports/get_sales_summary', $post, function(res) { 
		$('#sales-summary-container').html(res).promise().done(function() { 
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


function view_customer_ledger_table() {
	$post = {
		date_from : $('#date_from').val(),
		date_to : $('#date_to').val(),
		customer : $('#customer option:selected').val()
	}

	$.post(base_url+'reports/get_customer_ledger', $post, function(res) { 
		$('#customer-ledger-container').html(res);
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

function click_print_customer_ledger_btn() { 
	$('body').on('click', '#btn-print-customer-ledger', function() { 
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		var customer = $('#customer option:selected').val();
		
		window.open(base_url+'reports/print_customer_ledger/'+date_from+'/'+date_to+'/'+customer);
	});
}