$(document).ready(function(){
	$('#date_from, #date_to').datepicker({
		'dateFormat': 'yy-mm-dd', 
		'onSelect': function(dateText) {
			view_data();
		}
	});

	$('.select2').select2();

	view_data();

	$('#branch,#category').on('change',function(){
		view_data();
	});
	
	$('#btn-export-item-ranking-report').on('click',function(){
		var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }
		
		var branch_id = $('#branch option:selected').val();
		var category_id = $('#category option:selected').val();
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();

		document.location.href = base_url+'reports/run_export_item_ranking?branch_id='+branch_id+'&category_id='+category_id+'&date_from='+date_from+'&date_to='+date_to;
	});

	$('body').on('click', '#btn-print-item-ranking-report', function() { 
		var branch_id = $('#branch option:selected').val();
		var category_id = $('#category option:selected').val();
		var date_from = $('#date_from').val();
		var date_to = $('#date_to').val();
		
		window.open(base_url+'reports/print_item_ranking_report/'+branch_id+'/'+category_id+'/'+date_from+'/'+date_to);
	});
});

function view_data(){
	$post = {
		branch_id : $('#branch option:selected').val(),
		category_id : $('#category option:selected').val(),
		date_from : $('#date_from').val(),
		date_to : $('#date_to').val()
	}

	$.fancybox.showLoading();
	$.post(base_url+'reports/get_item_ranking_report', $post, function(res) { 
		$.fancybox.hideLoading();
		$('#item-ranking-report-container').html(res).promise().done(function() { 
			$('.datatable').DataTable({"paging": false});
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
