$(document).ready(function(){    
	var checker = new Array();
	var datenow = $('#qrcode_date_generated').val();

	$('.select2').select2();

	$("#e24").select2({
     	 	placeholder: "Search Items",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_enter',
		        dataType: 'json',
		        type: "GET",
		        quietMillis: 50,
		        data: function (term) {
		            return {
		            	q : term
		            };
		        },
		        results: function (data){
		            return {
		                results: $.map(data, function (item) {		                	
		                    return {
		                        text : item.item_name,
		                        slug : item.item_name,
		                        id : item.id,
		                        item_desc :  item.item_name,
		                        item_no :  item.id,
		                        unit  :  item.unit_measure,
		                        po_price : item.po_price,
		                        current_qty : item.inv_qty,
		                        misc : item.misc_item                     
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#e24").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					po_price : object.po_price,
					current_qty : object.current_qty,
					qty : 0,
					misc : object.misc
				};

				var remove = '<span id="item_close" data-id='+data.item_no+' class="fa fa-close"></span>';
				
				var new_row = '<tr data-id='+data.item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+data.item_desc+'</td><td class="edit_qty" style="text-align:center;">'+data.qty+'</td><td style="text-align:center;">'+datenow+'</td></tr>';
				$('.item_contents').append(new_row);

				edittable();
		    }
	});
	
	$("#e24").on('select2-opening',function(event){		
		$("#e24").select2("val","");	
	});

	$("#e25").select2({
     	 	placeholder: "Search Item Code",
     	 	allowClear: true,	
		    minimumInputLength: 2,		    		    	   		    
		    ajax: {
		        url: base_url+'purchases/get_item_code_enter',
		        dataType: 'json',
		        type: "GET",
		        quietMillis: 50,
		        data: function (term) {
		            return {
		            	q : term
		            };
		        },
		        results: function (data){
		            return {
		                results: $.map(data, function (item) {		                	
		                    return {
		                        text : item.item_name,
		                        slug : item.item_name,
		                        id : item.id,
		                        item_desc :  item.item_name,
		                        item_no :  item.id,
		                        unit  :  item.unit_measure,
		                        po_price : item.po_price,
		                        current_qty : item.inv_qty,
		                        misc : item.misc_item                     
		                    }
		                })
		            };
		        }
		    },formatResult:function(object){
		    	  if (!object.id) { return object.text; }
		    	  var $item = "";
		    	  $item = $(
		    	  		'<span>'+ object.text +' <span class="label label-default">'+ object.unit+'</span></span>'
		    	  	 );   	  
				  return $item;
		    },formatSelection:function(object,container){
		    	$("#e25").select2("val","");
		    	var data = {
					item_desc : object.item_desc,
					item_no : object.item_no,
					unit : object.unit,
					po_price : object.po_price,
					current_qty : object.current_qty,
					qty : 0,
					misc : object.misc
				};

				var remove = '<span id="item_close" data-id='+data.item_no+' class="fa fa-close"></span>';

				var new_row = '<tr data-id='+data.item_no+'><td style="text-align:center;width:10px;">'+remove+'</td><td>'+data.item_name+'</td><td class="edit_qty" style="text-align:center;">'+data.qty+'</td><td style="text-align:center;">'+datenow+'</td></tr>';
				$('.item_contents').append(new_row);

				edittable();
		    }
	});
	
	$("#e25").on('select2-opening',function(event){		
		$("#e25").select2("val","");	
	});

	edittable();

	$('body').on('click','#item_close',function(){
		var item_id = $(this).attr('data-id');
		var idx = $.inArray(item_id, checker);
		var net_total = $(this).attr('data-nettotal');
		var total_amount = $('#total_amount').val();

		checker.splice(idx,1);
		$(this).closest('tr').get(0).remove();
	});

    $('#save').on('click',function(){
    	var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
      
        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				date_generated : $(val).find('td:eq(3)').text(),
				location_from : $('#location option:selected').val()
			}
			data.push(obj);
		});

        if(data.length > 0){
        	$('#save').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		title : $('#title').val(),
        		location : $('#location option:selected').val(),
        		remarks : $('#remarks').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'qrcodes/qrcode_save',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#save').addClass('disabled');
	                $('#save').html('Successfully Saved');
	                window.location.href = base_url+'qrcode/qrcode_list';
        		}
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
    });

	$('#update').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('.item_contents tr').each(function(i,val){
			var obj = {
				item_id : $(val).find('#item_close').attr('data-id'),
				qty : $(val).find('td:eq(2)').text(),
				desc : $(val).find('td:eq(1)').text(),
				price : $(val).find('td:eq(3)').text(),
				net_total : $(val).find('td:eq(4)').text(),
				date_generated : $(val).find('#item_close').attr('data-generated'),
				location_from : $(val).find('#item_close').attr('data-from')
			}
			data.push(obj);
		});

        if(data.length > 0){
        	$('#update').attr('style','display:none;');

        	$post = {
        		data : JSON.stringify(data),
        		reference_no : $('#reference_no').val(),
        		trans_date : $('#date').val(),
        		total_amount : $('#total_amount').val(),
        		terms : $('#terms option:selected').val(),
        		due_date : $('#due_date').val(),
        		withdraw_id : $('#withdraw_id').val(),
        		requested_by : $('#requested_by').val(),
        		customer_id : $('#customer option:selected').val(),
        		customer_name : $('#customer option:selected').text(),
        		product_code : $('#product_code').val(),
        		project_foreman : $('#project_foreman').val()
        	}

        	$.fancybox.showLoading();
        	$.post(base_url+'withdraw/withdraw_update',$post,function(response){
        		if($.trim(response) == '1'){
        			$.fancybox.hideLoading();
        			$('#update').addClass('disabled');
	                $('#update').html('Successfully Updated');
	                window.location.href = base_url+'withdraw/withdraw_list';
        		}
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
	});	
});

function edittable(){
	$('.edit_qty').editable(function(value,setting){
        var qty = value;
        
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
                
        }
    });
}