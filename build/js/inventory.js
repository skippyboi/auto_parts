$(document).ready(function(){
	$('.select2').select2();

	/*$.post(base_url+'inventory/inventory',function(response){
		$('.data_content').html(response).promise().done(function(){
			$('.inventory').DataTable({keys:true});
		});
	});*/

    $("#e24").select2({
            placeholder: "Search Items",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: base_url+'item_setup/get_item_enter_new',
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
                                text : item.item_description,
                                slug : item.item_description,
                                id : item.id,
                                item_desc :  item.item_description,
                                item_no :  item.id,
                                unit  :  item.unit_measure,
                                selling_price : item.selling_price,
                                cash_si_price : item.cash_si_price,
                                cash_dr_price : item.cash_dr_price,
                                bundled_price : item.bundled_price,
                                main_qty : item.main_qty,
                                warehouse_qty : item.warehouse_qty,
                                branch_qty : item.branch_qty,
                                bundled : item.bundled,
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
                    selling_price : object.selling_price,
                    cash_si_price : object.cash_si_price,
                    cash_dr_price : object.cash_dr_price,
                    bundled_price : object.bundled_price,
                    main_qty : object.main_qty,
                    warehouse_qty : object.warehouse_qty,
                    branch_qty : object.branch_qty,
                    bundled : object.bundled,
                    misc : object.misc, 
                };

                var branch_id = $('#branch option:selected').val();
                var with_qty = $('#with_qty').is(':checked');
                var mode = $('#branch option:selected').attr('data-code');

                $.fancybox.showLoading();
                $.post(base_url+'inventory/get_inventory_by_item',{item_no:data.item_no,branch_id:branch_id,with_qty:with_qty,mode:mode},function(response){
                    $.fancybox.hideLoading();
                    $('.data_content').html(response).promise().done(function(){ 
                        $('.inventory').DataTable({keys:true});
                    });
                });
                
            }
    });
    
    $("#e24").on('select2-opening',function(event){     
        $("#e24").select2("val","");    
    });

    $("#e25").select2({
            placeholder: "Search Items Code",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: base_url+'item_setup/get_item_code_enter',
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
                                text : item.item_description,
                                slug : item.item_description,
                                id : item.id,
                                item_desc :  item.item_description,
                                item_no :  item.id,
                                unit  :  item.unit_measure,
                                selling_price : item.selling_price,
                                cash_si_price : item.cash_si_price,
                                cash_dr_price : item.cash_dr_price,
                                bundled_price : item.bundled_price,
                                main_qty : item.main_qty,
                                warehouse_qty : item.warehouse_qty,
                                branch_qty : item.branch_qty,
                                bundled : item.bundled,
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
                    selling_price : object.selling_price,
                    cash_si_price : object.cash_si_price,
                    cash_dr_price : object.cash_dr_price,
                    bundled_price : object.bundled_price,
                    main_qty : object.main_qty,
                    warehouse_qty : object.warehouse_qty,
                    branch_qty : object.branch_qty,
                    bundled : object.bundled,
                    misc : object.misc, 
                };

                var branch_id = $('#branch option:selected').val();
                var with_qty = $('#with_qty').is(':checked');
                var mode = $('#branch option:selected').attr('data-code');

                $.fancybox.showLoading();
                $.post(base_url+'inventory/get_inventory_by_item',{item_no:data.item_no,branch_id:branch_id,with_qty:with_qty,mode:mode},function(response){
                    $.fancybox.hideLoading();
                    $('.data_content').html(response).promise().done(function(){ 
                        $('.inventory').DataTable({keys:true});
                    });
                });
            }
    });
    
    $("#e25").on('select2-opening',function(event){     
        $("#e25").select2("val","");    
    });

	$('#category2').on('change', function(){
        var category_id = $('#category2 option:selected').val();
        var branch_id = $('#branch option:selected').val();
        var with_qty = $('#with_qty').is(':checked');
        var mode = $('#branch option:selected').attr('data-code');

        $.fancybox.showLoading();
        $.post(base_url+'inventory/get_inventory_by_category',{category_id:category_id,branch_id:branch_id,with_qty:with_qty,mode:mode},function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response).promise().done(function(){ 
                $('.inventory').DataTable({keys:true});
            });
        });
    });

    $('#branch').on('change',function(){
        $('.data_content').empty();
    });

    $('#generate').on('click',function(){
        var bool = confirm('Are you sure you want to Generate this inventory for this year?');

        if(!bool){
            return false;
        }

        $post = {
            branch_id : $('#branch option:selected').val(),
            mode : $('#branch option:selected').attr('data-code')
        }

        $.fancybox.showLoading();
        $.post(base_url+'inventory/generate',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Generated');
                window.location.href = base_url+'inventory';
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
    });

	$('body').on('click','#stock_card',function(){
		var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var qty = $(this).attr('data-qty');
        var branch_id = $('#branch option:selected').val();
        var mode = $(this).attr('data-mode');

		$post = {
			id : id,
			name : name,
			qty : qty,
            branch_id : branch_id,
            mode : mode
		}

		$.fancybox.showLoading();
		$.post(base_url+'inventory/stock_card',$post,function(response){
			$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
		});
	});

	$('#forward').on('click',function(){
        var bool = confirm('Are you sure you want to Forward this inventory to this year?');

        if(!bool){
            return false;
        }

        $post = {
            branch_id : $('#branch option:selected').val(),
            mode : $('#mode option:selected').attr('data-code')
        }

		$.fancybox.showLoading();
		$.post(base_url+'inventory/forward',$post,function(response){
    		if($.trim(response) == '1'){
    			$.fancybox.hideLoading();
                window.location.href = base_url+'inventory';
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
	});

	$('#print').on('click',function(){
        var branch_id = $('#branch option:selected').val();
        var with_qty = $('#with_qty').is(':checked');
        var mode = $('#branch option:selected').attr('data-code');

		window.open(base_url+'inventory/print_inventory/'+branch_id+'/'+with_qty+'/'+mode,'_blank');
	});

    $('#print_category').on('click',function(){
        var category = $('#category2 option:selected').val();
        var branch_id = $('#branch option:selected').val();
        var with_qty = $('#with_qty').is(':checked');
        var mode = $('#branch option:selected').attr('data-code');

        window.open(base_url+'inventory/print_category_inventory/'+category+'/'+branch_id+'/'+with_qty+'/'+mode,'_blank');
    });

    $('#export').on('click',function(){
        $post = {
                    branch_id : $('#branch option:selected').val(),
                    with_qty : $('#with_qty').is(':checked'),
                    mode : $('#mode option:selected').val(),
                    category : $('#category2 option:selected').val()
                }

        if($post.category == '0'){
            alert('Please select category!');
            return false;
        }

        document.location.href = base_url+'inventory/run_export?branch_id='+$post.branch_id+'&with_qty='+$post.with_qty+'&mode='+$post.mode+'&category_id='+$post.category;

    });

    $('#search').on('click',function(){
        $('#search').val('');
    });

    $('#search').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var branch_id = $('#branch option:selected').val();
            var batch_no = $('#search').val();
            var with_qty = $('#with_qty').is(':checked');
            var mode = $('#branch option:selected').attr('data-code');

            $.fancybox.showLoading();
            $.post(base_url+'inventory/get_inventory_by_batch',{batch_no:batch_no,branch_id:branch_id,with_qty:with_qty,mode:mode},function(response){
                $.fancybox.hideLoading();
                $('.data_content').html(response).promise().done(function(){ 
                    $('.inventory').DataTable({keys:true});
                });
            });
        }

    });

    $('#print_batch').on('click',function(){
        var branch_id = $('#branch option:selected').val();
        var batch_no = $('#search').val();
        var with_qty = $('#with_qty').is(':checked');
        var mode = $('#branch option:selected').attr('data-code');

        if(batch_no == ''){
            alert('Search Batch No is Empty!');
            return false;
        }

        window.open(base_url+'inventory/print_batch_inventory/'+batch_no+'/'+branch_id+'/'+with_qty+'/'+mode,'_blank');
    });

    $('#qr-item-code').focus().val('');

    $('#qr-item-code').on({
        keydown: function() { typed_into = true; },
        change: function() {
            $(this).select();
            if (typed_into) {
                var temp = $('#qr-item-code').val();
                var tmp = temp.split('_');
                var item_id = tmp[0];

                $.fancybox.showLoading();
                $.post(base_url+'inventory/get_item',{item_id:item_id},function(response){
                    $.fancybox.hideLoading();
                    alert(item_id);
                    /*$('#inventory_inquiry_table').html(response);*/
                });

                $('#qr-item-code').focus().val('');
                
                //typed_into = false;
            }
        }
    });

    $('#qr-item-code').on('click',function(){
        $('#qr-item-code').select().val('');
    });
});