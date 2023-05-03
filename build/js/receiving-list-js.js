$(document).ready(function(){ 
	$('.datatable').DataTable({keys:true,"order":[[ 0, "desc" ],[1,'desc'],[2,'desc']]});

	$('.date_from,.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$('body').on('click','.modify',function(){ 
		var receiving_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_modify_receiving/'+receiving_id, 
			type: 'ajax', 
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('.numeric-price');
					is_numeric_with_decimal('.numeric-qty');
				}
			}
		});
	});
	
	$('body').on('click','.edit_receiving',function(){ 
		var receiving_id = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'receiving/popup_modify_direct_receiving/'+receiving_id, 
			type: 'ajax', 
			ajax: { 
				complete: function() { 
					is_numeric_with_decimal('.numeric-price');
					is_numeric_with_decimal('.numeric-qty');
				}
			}
		});
	});

	$('#filter').on('click',function(){
		var datefrom = $('.date_from').val();
		var dateto = $('.date_to').val();

		window.location.href = base_url+'home/receiving_list_new?datefrom='+datefrom+'&dateto='+dateto;
    });

    $('#export').on('click',function(){
    	var bool = confirm('Are you sure you want to export?');

        if(!bool){
            return false;
        }

        var datefrom = $('.date_from').val();
		var dateto = $('.date_to').val();

        document.location.href = base_url+'receiving/run_export?datefrom='+datefrom+'&dateto='+dateto;
    });

    $('body').on('click','.check_receiving',function(){
    	 var bool = confirm('Are you sure you want to Check?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	$.post(base_url+'receiving/check',{id:id},function(response){
    		if($.trim(response) == '1'){
    			var datefrom = $('.date_from').val();
				var dateto = $('.date_to').val();

				window.location.href = base_url+'home/receiving_list_new?datefrom='+datefrom+'&dateto='+dateto;
    		}
    	});
    });

    /*$('body').on('click','.edit_receiving',function(){
         var bool = confirm('Are you sure you want to Edit?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.post(base_url+'receiving/edit',{id:id},function(response){
            if($.trim(response) == '1'){
                var datefrom = $('.date_from').val();
                var dateto = $('.date_to').val();

                window.location.href = base_url+'home/receiving_list_new?datefrom='+datefrom+'&dateto='+dateto;
            }
        });
    });*/

    $('body').on('click','#item_details',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	console.log(id);

    	$.fancybox.showLoading();
    	$.post(base_url+'receiving/receiving_items_details',{id:id},function(response){
    		$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });
});