$(document).ready(function(){
    var checker = new Array();

     $('#item_expiry').datepicker({dateFormat: 'mm/dd/yy'});

    /*$('#item_expiry').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });*/

	$('.select2').select2();

    var checker = new Array();
	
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

                var idx = $.inArray(data.item_no, checker);
                if(idx == -1){
                    checker.push(data.item_no);

                    var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+data.item_no+'" data-name="'+data.item_desc+'"></span>';

                    var new_row = '<tr><td style="text-align:center;width:10px;">'+action+'</td><td>'+data.item_desc+'</td></tr>';
                    $('.item_contents').append(new_row);
                }else{
                    checker.splice(idx,1);
                    alert('Item Already Exist!');
                }
                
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

                var idx = $.inArray(data.item_no, checker);
                if(idx == -1){
                    checker.push(data.item_no);

                    var action = '<span id="item_close" class="fa fa-close pointer" data-id="'+data.item_no+'" data-name="'+data.item_desc+'"></span>';

                    var new_row = '<tr><td style="text-align:center;width:10px;">'+action+'</td><td>'+data.item_desc+'</td></tr>';
                    $('.item_contents').append(new_row);
                }else{
                    checker.splice(idx,1);
                    alert('Item Already Exist!');
                }
            }
    });
    
    $("#e25").on('select2-opening',function(event){     
        $("#e25").select2("val","");    
    });

    $('body').on('click','#item_close',function(){
        var item_id = $(this).attr('data-id');
        var price = $(this).attr('data-price');
        var idx = $.inArray(item_id, checker);
        

        checker.splice(idx,1);
        $(this).closest('tr').get(0).remove();
    });

    $('#filter_item').on('click', function(){
        var category_id = $('#category2 option:selected').val();

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/get_item_by_category',{category_id:category_id},function(response){
            $.fancybox.hideLoading();
            $('#item_table').html(response).promise().done(function(){ 
                $('#item_datatable').DataTable({keys:true});
            });
        });

        /*$('#item_datatable').DataTable({ 
            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.
     
            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": base_url+"item_setup/get_item_by_category/"+category_id,
                "type": "POST"
            },
     
            //Set column definition initialisation properties.
            "columnDefs": [
            { 
                "targets": [ 0 ], //first column / numbering column
                "orderable": false, //set not orderable
            },
            ],
     
        });*/
    });
    
    $('#keyword').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_code = $('#keyword').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_item_by_keyword',{item_code:item_code},function(response){
                $.fancybox.hideLoading();
                $('#item_table').html(response).promise().done(function(){
                    $('#item_datatable').DataTable({keys:true});
                });
            });
        }
    });

    $('#keyword').on('click',function(){
        $('#keyword').val('');
    });

    /*$.post(base_url+'item_setup/get_all_data',function(response){
        $('#item_table').html(response).promise().done(function(){ 
            $('#item_datatable').DataTable({keys:true});
        });
    });*/

    $('#bundled').on('click',function(){
        var bundled = $('#bundled').is(':checked');

        if(bundled == true){
            $('.bundleditem').removeAttr('style');
            $('#bundled_price').attr('disabled','disabled');
        }else{
            $('.bundleditem').attr('style','display:none');
            $('#bundled_price').removeAttr('style');
        }
    });

    $('#item_save').on('click',function(){
        var data = new Array();

        $('.item_contents tr').each(function(i,val){
            var obj = {
                item_id : $(val).find('#item_close').attr('data-id'),
                desc : $(val).find('td:eq(1)').text(),
                price : $(val).find('td:eq(2)').text()
            }
            data.push(obj);
        });

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            data : JSON.stringify(data),
            item_code : $('#item_code').val(),
            item_name : $('#item_name').val(),
            item_description : $('#item_description').val(),
            unit_measure : $('#unit_measure').val(),
            price : $('#price').val(),
            cost_goods : $('#cost_goods').val(),
            supplier : $('#supplier').val(),
            po_price : $('#po_price').val(),
            selling_price : $('#selling_price').val(),
            cash_si_price : $('#cash_si_price').val(),
            cash_dr_price : $('#cash_dr_price').val(),
            bundled_price : $('#bundled_price').val(), 
			reorder_level : $('#reorder_level').val(),
            is_bundled : $('#bundled').is(':checked'),
            item_expiry : $('#item_expiry').val(),
            is_misc : $('#misc').is(':checked'),
            category_id : $('#category option:selected').val(),
            category_name : $('#category option:selected').text(),
            model : $('#model').val(),
            year : $('#year').val(),
            brand : $('#brand').val(),
            position : $('#position').val(),
            oem_no : $('#oem_no').val(),
            size : $('#size').val(),
            batch_no : $('#batch_no').val()
        }

        $.post(base_url+'item_setup/save_item', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#item_save').addClass('disabled');
                $('#item_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup';             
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

    $('body').on('click','#delete_item',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'item_setup/delete_item',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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

    $('body').on('click','#modify_item',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"item_setup?id="+id+"&mode="+mode;
    });

    $('#item_update').on('click',function(){
        var data = new Array();

        $('.item_contents tr').each(function(i,val){
            var obj = {
                item_id : $(val).find('#item_close').attr('data-id'),
                desc : $(val).find('td:eq(1)').text(),
                price : $(val).find('td:eq(2)').text()
            }
            data.push(obj);
        });

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#item_id').val(),
            data : JSON.stringify(data),
            item_code : $('#item_code').val(),
            item_name : $('#item_name').val(),
            item_description : $('#item_description').val(),
            unit_measure : $('#unit_measure').val(),
            price : $('#price').val(),
            cost_goods : $('#cost_goods').val(),
            supplier : $('#supplier').val(),
            po_price : $('#po_price').val(),
            selling_price : $('#selling_price').val(),
            cash_si_price : $('#cash_si_price').val(),
            cash_dr_price : $('#cash_dr_price').val(),
            bundled_price : $('#bundled_price').val(), 
            reorder_level : $('#reorder_level').val(),
            is_bundled : $('#bundled').is(':checked'),
            item_expiry : $('#item_expiry').val(),
            category_id : $('#category option:selected').val(),
            category_name : $('#category option:selected').text(),
            model : $('#model').val(),
            year : $('#year').val(),
            brand : $('#brand').val(),
            position : $('#position').val(),
            oem_no : $('#oem_no').val(),
            size : $('#size').val(),
            batch_no : $('#batch_no').val()
        }

        $.post(base_url+'item_setup/update_item',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#item_update').addClass('disabled');
                $('#item_update').html('Successfully Updated');
                window.location.href = base_url+'item_setup';             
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

    $('#export_item').on('click',function(){
        $post = {
            category : $('#category2 option:selected').val(),
        }

        if($post.category == '0'){
            alert('Please select category!');
            return false;
        }

        document.location.href = base_url+'item_setup/run_export_item?category_id='+$post.category;
    });

    $('#export_customize').on('click',function(){
        $post = {
            category : $('#category2 option:selected').val(),
            brand : $('#brnd option:selected')
        }

        if($post.category == '0'){
            alert('Please select category!');
            return false;
        }

        document.location.href = base_url+'item_setup/run_export_customize?category_id='+$post.category+'&brand='+$post.brand;
    });

    //category setup
    $.post(base_url+'item_setup/get_category_data',function(response){
        $('#category_table').html(response).promise().done(function(){ 
            $('#category_datatable').DataTable({keys:true});
        });
    });

    $('#category_save').on('click',function(){ 
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            category_name : $('#category_name').val()
        }

        $.post(base_url+'item_setup/save_category', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#category_save').addClass('disabled');
                $('#category_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup/category_setup';             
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

    $('body').on('click','#delete_category',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'item_setup/delete_category',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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

    $('body').on('click','#modify_category',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"item_setup/category_setup?id="+id+"&mode="+mode;
    });

    $('#category_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#category_id').val(),
            category_name : $('#category_name').val()
        }

        $.post(base_url+'item_setup/update_category',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#category_update').addClass('disabled');
                $('#category_update').html('Successfully Updated');
                window.location.href = base_url+'item_setup/category_setup';             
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

     $('#brnd').on('change',function(){
        // var bool = confirm('Do you want to export?');

        // if(!bool){
        //     return false;
        // }

        // $post = {
        //             brand : $('#brnd option:selected').val()
        //         }

        // document.location.href = base_url+'item_setup/run_export?brand='+$post.brand;

    });

    $('#m_save').on('click',function(){
        var data = new Array();

        $('.item_contents tr').each(function(i,val){
            var obj = {
                item_id : $(val).find('#item_close').attr('data-id'),
                desc : $(val).find('td:eq(1)').text(),
            }
            data.push(obj);
        });

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var item = $('#items option:selected').val();

        if(item == ''){
            alert('No Item Selected!');
            return false;
        }

        $post = {
            data : JSON.stringify(data),
            item_id : $('#item_name').attr('data-id')
        }

        $.post(base_url+'item_setup/merge_save', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#m_save').addClass('disabled');
                $('#m_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup/merge_item';             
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

    $('#search_item_desc').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var item_desc = $('#search_item_desc').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_item_by_desc',{item_desc:item_desc},function(response){
                $.fancybox.hideLoading();
                $('#item_table').html(response).promise().done(function(){
                    $('#item_datatable').DataTable();
                });
            });
        }
    });

    $('#search_item_desc').on('click',function(){
        $('#search_item_desc').val('');
    });

    $("#items").select2({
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
                $("#items").select2("val","");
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

                $('#item_name').val(data.item_desc);
                $('#item_name').attr('data-id',data.item_no);
            }
    });
    
    $("#items").on('select2-opening',function(event){     
        $("#items").select2("val","");    
    });

    $('body').on('click','#add_photo',function(){
        var bool = confirm('Are you sure you want to Add Photos?');

        if(!bool){
            return false;
        }

        var item_id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/item_add_photo',{item_id:item_id},function(response){
            $.fancybox(response,{
                width     : 400,
                fitToView : true,
                autoSize  : true,
            })
        });


    });

    $('body').on('click','#view_image',function(){
        var item_id = $(this).attr('data-id');
        var image_location = $(this).attr('data-location');
        var image_filename = $(this).attr('data-filename');

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/item_view_photo',{item_id:item_id},function(response){
            $.fancybox(response,{
                width     : 400,
                fitToView : true,
                autoSize  : true,
            })
        });
    });

    $('#form2').on('submit',function(e){
        e.preventDefault();
        $("#chk-error").html('');

        $.ajax({
            xhr: function() {
                var xhr = new window.XMLHttpRequest();         
                xhr.upload.addEventListener("progress", function(element) {
                    if (element.lengthComputable) {
                        var percentComplete = ((element.loaded / element.total) * 100);
                        $("#file-progress-bar").width(parseInt(percentComplete) + '%');
                        $("#file-progress-bar").html(parseInt(percentComplete)+'%');
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: 'index.php/item_setup/add_photo',
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData:false,
            global:true,
            dataType:'json',

            beforeSend: function(){
                $("#file-progress-bar").width('0%');
            },

            ajaxSuccess: function(json){
                alert(json);
                if(json == 'success'){
                    $('#form2')[0].reset();
                    $('#uploaded_file').html('<p style="color:#28A74B;">File has uploaded successfully!</p>');
                }else if(json == 'failed'){
                    $('#uploaded_file').html('<p style="color:#EA4335;">Please select a valid file to upload.</p>');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    });

    $("#img").on('change',function(){
        $('#file-progress-bar').html('');
        $('#uploaded_file').html('');
        var allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.ms-office', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        var file = this.files[0];
        var fileType = file.type;
        if(!allowedTypes.includes(fileType)) {
            $("#chk-error").html('<small class="text-danger">Please choose a valid file (JPEG/JPG/PNG/GIF/PDF/DOC/DOCX)</small>');
            $("#img").val('');
            return false;
        } else {
          $("#chk-error").html('');
        }
    });

    //level setup
    $.post(base_url+'item_setup/get_level_data',function(response){
        $('#level_table').html(response).promise().done(function(){ 
            $('#level_datatable').DataTable({keys:true});
        });
    });

    $('#level_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            level_name : $('#level_name').val()
        }

        $.post(base_url+'item_setup/save_level', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#level_save').addClass('disabled');
                $('#level_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup/level_setup';             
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

    $('body').on('click','#delete_level',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'item_setup/delete_level',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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

    $('body').on('click','#modify_level',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"item_setup/level_setup?id="+id+"&mode="+mode;
    });

    $('#level_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#level_id').val(),
            level_name : $('#level_name').val()
        }

        $.post(base_url+'item_setup/update_level',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#level_update').addClass('disabled');
                $('#level_update').html('Successfully Updated');
                window.location.href = base_url+'item_setup/level_setup';             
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

    //floor setup
    $.post(base_url+'item_setup/get_floor_data',function(response){
        $('#floor_table').html(response).promise().done(function(){ 
            $('#floor_datatable').DataTable({keys:true});
        });
    });

    $('#floor_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            branch_code : $('#branch option:selected').val(),
            floor_name : $('#floor_name').val()
        }

        $.post(base_url+'item_setup/save_floor', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#floor_save').addClass('disabled');
                $('#floor_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup/floor_setup';             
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

    $('body').on('click','#delete_floor',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'item_setup/delete_floor',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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

    $('body').on('click','#modify_floor',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"item_setup/floor_setup?id="+id+"&mode="+mode;
    });

    $('#floor_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#floor_id').val(),
            branch_code : $('#branch option:selected').val(),
            floor_name : $('#floor_name').val()
        }

        $.post(base_url+'item_setup/update_floor',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#floor_update').addClass('disabled');
                $('#floor_update').html('Successfully Updated');
                window.location.href = base_url+'item_setup/floor_setup';             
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

    //rack setup
    /*$.post(base_url+'item_setup/get_rack_data',function(response){
        $('#rack_table').html(response).promise().done(function(){ 
            $('#rack_datatable').DataTable({keys:true});
        });
    });*/

    $('#rack_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            floor_id : $('#floor option:selected').val(),
            branch_code : $('#floor option:selected').attr('data-code'),
            floor_no : $('#floor option:selected').attr('data-floor'),
            rack_no : $('#rack_no').val(),
            bin : $('#bin').val()
        }

        $.post(base_url+'item_setup/save_rack', $post, function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#rack_save').addClass('disabled');
                $('#rack_save').html('Successfully Saved');
                window.location.href = base_url+'item_setup/rack_setup';             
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

    $('body').on('click','#delete_rack',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post(base_url+'item_setup/delete_rack',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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

    $('body').on('click','#modify_rack',function(){
        var id = $(this).attr('data-id');
        var mode = 'EDIT';

        window.location.href = base_url+"item_setup/rack_setup?id="+id+"&mode="+mode;
    });

    $('#rack_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#rack_id').val(),
            floor_id : $('#floor option:selected').val(),
            branch_code : $('#floor option:selected').attr('data-code'),
            floor_no : $('#floor option:selected').attr('data-floor'),
            rack_no : $('#rack_no').val(),
            bin : $('#bin').val()
        }

        $.post(base_url+'item_setup/update_rack',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#rack_update').addClass('disabled');
                $('#rack_update').html('Successfully Updated');
                window.location.href = base_url+'item_setup/rack_setup';             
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

    $('#branch_code').on('change',function(){
        $.getJSON(base_url+'receiving/get_location',{mode:$('#branch_code option:selected').val()},function(json){
            $('#floor_no').find('option').remove().end();
            $("#floor_no").prepend("<option value='' selected='selected'>Select Floor</option>");
            for(var i = 0; i < json.length; i++){
                $('<option/>').attr('value',json[i]['floor_name']).text(json[i]['floor_name']).appendTo($('#floor_no'));
            }
        });
    });

    $('#floor_no').on('change',function(){
        $.getJSON(base_url+'receiving/get_rack',{branch_code:$('#branch_code option:selected').val(),floor_no:$('#floor_no option:selected').val()},function(json){
            $('#rack').find('option').remove().end();
            $("#rack").prepend("<option value='' selected='selected'>Select Rack</option>");
            for(var i = 0; i < json.length; i++){
                $('<option/>').attr('value',json[i]['rack_no']).text(json[i]['rack_no']).appendTo($('#rack'));
            }
        });
    });

    $('#filter_rack').on('click',function(){
        $.post(base_url+'item_setup/get_rack_data',{branch_code: $('#branch_code option:selected').val(),floor_no:$('#floor_no option:selected').val(),rack_no:$('#rack option:selected').val()},function(response){
            $('#rack_table').html(response).promise().done(function(){ 
                $('#rack_datatable').DataTable({keys:true});
            });
        });
    });

    $('body').on('click','.price_row',function(){
        $(this).select();
    });

    $('body').on('keypress','.price_row',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var price = $(this).val();
            var item_id = $(this).attr('data-id');

            var bool = confirm('Are you sure to Proceed?');

            if(!bool){
                return false;
            }

            $post = {
                item_id : item_id,
                price : price
            }

            $.post(base_url+'item_setup/update_item_price',$post,function(response){
                if($.trim(response) == '1'){
                    alert('Successfully Update');
                    $('#search_item_desc').focus().select();             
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