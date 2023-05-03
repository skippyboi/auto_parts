function myFunction() {
    // Declare variables
    var input, filter, table, tr, td5, td6, i, txtValue5, txtvalue6;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
        td5 = tr[i].getElementsByTagName("td")[5];
        td6 = tr[i].getElementsByTagName("td")[6];
        td2 = tr[i].getElementsByTagName("td")[2];
        if (td5 || td6 || td2) {
            txtValue5 = td5.textContent || td5.innerText;
            txtValue6 = td6.textContent || td6.innerText;
            txtValue2 = td2.textContent || td2.innerText;
            if (txtValue5.toUpperCase().indexOf(filter) > -1 || txtValue6.toUpperCase().indexOf(filter) > -1 || txtValue2.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

$(document).ready(function(){
	$('#check_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$('#date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

	$('.select2').select2();

    /*$('.dr_table').dataTable({
        paging: false
    });*/
    var checker = new Array();

    var payment_id = $('#payment_id').val();
    if(payment_id != ''){
        payment_type_select();
    }

    $('body').on('change','#payment_account',function(){
        var item_no = $('#payment_account option:selected').val();
        var item_desc = $('#payment_account option:selected').text();
        var amount = $('#payment_account option:selected').attr('data-amount');
        var payment_amount = $('#payment_amount').val();

        payment_amount = remove_comma(payment_amount);

        if(parseFloat(payment_amount) == 0){
          alert('Payment Amount is zero! Pls input Amount Paid before adding Payment Accounts!');
          $('#payment_account').select2('val','0');
          return false;
        }

        var bool = confirm('Are you sure  to add this Item '+item_desc+' ?');

        if(!bool){
            return false;
        }

        var newrow = '<tr><td style="text-align:center;"><span class="fa fa-close remove"></span></td><td style="text-align:center;" data-id="'+item_no+'" data-transid="" data-transtype="ACCOUNTS" data-type="">'+item_desc+'</td><td style="text-align:right;" data-totaldue="0.00" class="editable_amount">0.00</td></tr>';
        $('#paccount_list').append(newrow);

        edittable();
    });

    $("#multiple_ref_no").select2({
            placeholder: "Search Sales Invoice",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: base_url+'payment/get_sales_enter',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term,
                        customer_id : $('#customer option:selected').val(),
                        is_multiple : $('#check_multiple_trans').is(':checked')
                    };
                },
                results: function (data){
                    return {
                        results: $.map(data, function (item) {                          
                            return {
                                text : item.sales_order_no,
                                slug : item.sales_order_no,
                                id : item.id,
                                trans_no :  item.sales_order_no,
                                trans_date : item.sales_order_date,
                                ref_no  :  item.reference_no,
                                customer_name : item.customer_name,
                                customer_id : item.customer_id,
                                total_amount : item.total_amount,
                                balance : item.balance,
                                remarks : item.remarks,
                                sales_agent : item.sales_agent,
                                branch : item.branch     
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-default">'+ object.trans_date+'</span> <span>'+object.ref_no+'</span> <span class="label label-danger"> Bal. PHP '+comma(round2Fixed(object.balance))+'</span> <span class="label label-primary"> '+object.sales_agent+'</span> <span class="label label-warning">'+object.customer_name+'</span> </span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#multiple_ref_no").select2("val","");
                var data = {
                    trans_no : object.trans_no,
                    trans_id : object.id,
                    trans_date : object.trans_date,
                    ref_no : object.ref_no,
                    customer_id : object.customer_id,
                    customer_name : object.customer_name,
                    total_amount : object.total_amount,
                    balance : object.balance,
                    remarks : object.remarks,
                    sales_agent : object.sales_agent,
                    branch : object.branch,
                    remarks : object.remarks
                };


                $('#trans_id').val(data.trans_id);
                $('#trans_id').attr('data-customerid',data.customer_id);
                $('#trans_id').attr('data-customername',data.customer_name);
                $('#trans_id').attr('data-total',data.total_amount);
                $('#trans_date').html(data.trans_date);
                $('#trans_no').html(data.trans_no);
                $('#balance').html(comma(round2Fixed(data.balance)));
                $('#branch').html(data.branch);
                $('#ref_no').html(data.ref_no);
                $('#particulars').html(data.remarks);
                $('#sales_agent').html(data.sales_agent);

                $.fancybox({
                    href: '#form5',
                    afterShow: function(){
                        $('#amountpaid').val(comma(round2Fixed(data.balance)));
                        $('#amountpaid').focus().select();
                    }
                });
            }
    });
    
    $("#multiple_ref_no").on('select2-opening',function(event){     
        $("#multiple_ref_no").select2("val","");    
    });

    $('#form5').on('submit',function(e){
        var trans_id = $('#trans_id').val();
        var customer_id = $('#trans_id').attr('data-customerid');
        var customer_name = $('#trans_id').attr('data-customername');
        var total_amount = $('#trans_id').attr('data-total');
        var trans_date = $('#trans_date').text();
        var trans_no = $('#trans_no').text();
        var balance = remove_comma($('#balance').text());
        var branch = $('#branch').text();
        var ref_no = $('#ref_no').text();
        var particulars = $('#particulars').text();
        var sales_agent = $('#sales_agent').text();
        var amountpaid = remove_comma($('#amountpaid').val());
        var data = new Array();
        var payment_type = $('#payment_type option:selected').val();

        e.preventDefault();

        var idx = $.inArray(trans_id, checker);

        if(idx == -1){
            checker.push(trans_id);

            var remove = '<span id="remove" data-id='+trans_id+' data-customerid='+customer_id+' data-customername='+customer_name+' data-total='+total_amount+' data-type="SALES" class="fa fa-close pointer dr_trans"></span>';
            var new_row = '<tr><td class="text-center">'+remove+'</td><td class="text-center">'+trans_date+'</td><td class="text-center">'+trans_no+'</td><td class="text-right">'+comma(round2Fixed(balance))+'</td><td class="text-center">'+branch+'</td><td>'+ref_no+'</td><td>'+particulars+'</td><td class="text-right">'+comma(round2Fixed(amountpaid))+'</td><td>'+sales_agent+'</td></tr>';
            $('.item_contents').append(new_row);

            $('.item_contents tr').each(function(i,val){
                var obj = {
                    balance : $(val).find('td:eq(3)').text(),
                    amountpaid : $(val).find('td:eq(7)').text()
                }
                data.push(obj);
            });

            

            if($(data).toArray().length == 1){
                $('#total_due').val(comma(round2Fixed(balance)));
                $('#payment_amount').val(comma(round2Fixed(amountpaid)));

                if(payment_type == 'CASH'){
                    $('#cash_amount').val(comma(round2Fixed(amountpaid)));
                }else if(payment_type == 'CHECK'){
                    $('#check_amount').val(comma(round2Fixed(amountpaid)));
                }else if(payment_type == 'SALES RETURN'){
                    $('#sales_return_amount').val(comma(round2Fixed(amountpaid)));
                }else{
                    $('#amount').val(comma(round2Fixed(amountpaid)));
                }
            }else if($(data).toArray().length >= 2){
                var total_due = remove_comma($('#total_due').val());
                var total_payment_amount = remove_comma($('#payment_amount').val());

                var total_due = parseFloat(total_due) + parseFloat(balance);
                var total_payment_amount = parseFloat(total_payment_amount) + parseFloat(amountpaid);

                $('#total_due').val(comma(round2Fixed(total_due)));
                $('#payment_amount').val(comma(round2Fixed(total_payment_amount)));

                if(payment_type == 'CASH'){
                    $('#cash_amount').val(comma(round2Fixed(total_payment_amount)));
                }else if(payment_type == 'CHECK'){
                    $('#check_amount').val(comma(round2Fixed(total_payment_amount)));
                }else if(payment_type == 'SALES RETURN'){
                    $('#sales_return_amount').val(comma(round2Fixed(total_payment_amount)));
                }else{
                    $('#amount').val(comma(round2Fixed(total_payment_amount)));
                }
            }

            $.fancybox.close();
            $("#multiple_ref_no").attr('autofocus','true');
        }else{
            alert('Duplicate Sales Invoice!');
            return false;
        }
    });

    $('body').on('click','#remove',function(){
        var trans_id = $(this).attr('data-id');
        var idx = $.inArray(trans_id, checker);
        var balance = remove_comma($(this).closest('tr').find('td:eq(3)').text());
        var amount_paid = remove_comma($(this).closest('tr').find('td:eq(7)').text());
        var total_due = remove_comma($('#total_due').val());
        var payment_amount = remove_comma($('#payment_amount').val());

        checker.splice(idx,1);
        $(this).closest('tr').get(0).remove();
        
        var total_due = parseFloat(total_due) - parseFloat(balance);
        var payment_amount = parseFloat(payment_amount) - parseFloat(amount_paid);
        
        $('#total_due').val(comma(round2Fixed(total_due)));
        $('#payment_amount').val(comma(round2Fixed(payment_amount)));
    });

    $('#check_multiple_trans').on('click',function(){
        var customer_id = $('#customer option:selected').val();
        var mode = $('#mode').val();

        $post = {
          customer_id : customer_id
        }

       /* if(mode == 'SAVE'){
            $('#multiple_ref_no')
            $.getJSON(base_url+'payment/get_sales_other',$post,function(json){
                for(var i = 0; i < json.length; i++){
                      var id = json[i]['id'];
                      var balance = json[i]['balance'];
                      var total_amount = json[i]['total_amount'];
                      var sales_date = json[i]['sales_order_date'];
                      var sales_no = json[i]['sales_order_no'];
                      var branch = json[i]['branch'];
                      var ref_no = json[i]['ref_no'];
                      var remarks = json[i]['remarks'];
                      var customer_id = json[i]['customer_id'];
                      var customer_name = json[i]['customer_name'];
    				  var sales_agent = json[i]['sales_agent'];
                      var new_row = '<tr><td style="text-align:center;"><input type="checkbox" class="dr_trans pointer" data-customerid="'+customer_id+'" data-customername="'+customer_name+'" data-id="'+id+'" data-balance="'+balance+'" data-total="'+total_amount+'" data-type="SALES" /></td><td style="text-align:center;">'+sales_date+'</td><td style="text-align:center;">'+sales_no+'</td><td style="text-align:right;">'+comma(round2Fixed(balance))+'</td></td><td style="text-align:center;">'+branch+'</td><td>'+ref_no+'</td><td>'+remarks+'</td><td style="text-align:right;"><input type="text" class="amount_paid pointer" value="0" style="text-align:right;width:80px;" disabled="disabled" /><td>'+sales_agent+'</td></tr>';
                      $('.item_contents').append(new_row);
                }
            });
        }*/
    });

	$('#customer').on('change',function(){
       var customer_id = $(this).val();
       var mode = $('#mode').val();

       	$post = {
   			customer_id : customer_id,
   		}

        /*if(mode == 'SAVE'){
       		$.getJSON(base_url+'payment/get_sales',$post,function(json){
       			$('.item_contents').empty();
       			for(var i = 0; i < json.length; i++){
    	          	var id = json[i]['id'];
    	          	var balance = json[i]['balance'];
    	          	var total_amount = json[i]['total_amount'];
    	          	var sales_date = json[i]['sales_order_date'];
    	          	var sales_no = json[i]['sales_order_no'];
    	          	var branch = json[i]['branch'];
    	          	var ref_no = json[i]['ref_no'];
    	          	var remarks = json[i]['remarks'];
                    var customer_id = json[i]['customer_id'];
                    var customer_name = json[i]['customer_name'];
    				var sales_agent = json[i]['sales_agent'];
    	          	var new_row = '<tr><td style="text-align:center;"><input type="checkbox" class="dr_trans pointer" data-customerid="'+customer_id+'" data-customername="'+customer_name+'" data-id="'+id+'" data-balance="'+balance+'" data-total="'+total_amount+'" data-type="SALES" /></td><td style="text-align:center;">'+sales_date+'</td><td style="text-align:center;">'+sales_no+'</td><td style="text-align:right;">'+comma(round2Fixed(balance))+'</td></td><td style="text-align:center;">'+branch+'</td><td>'+ref_no+'</td><td>'+remarks+'</td><td style="text-align:right;"><input type="text" class="amount_paid pointer" value="0" style="text-align:right;width:80px;" disabled="disabled" /><td>'+sales_agent+'</td></tr>';
    	          	$('.item_contents').append(new_row);
       			}
       		});
        }*/
    });

    $('#payment_type').on('change',function(){
    	payment_type_select();
  	});

  	$('#check_amount,#bank_name').on('keyup',function(e){
    	var code = e.keyCode || e.which;

    	if(code == '13'){
      		var bank_name = $('#bank_name').val();
      		var check_no = $('#check_no').val();
      		var check_date = $('#check_date').val();
      		var check_amount = $('#check_amount').val();

      		var remove = '<span id="bank_close" class="fa fa-close pointer"></span>';
      		var new_row = '<tr><td style="text-align:center;">'+remove+'</td><td>'+bank_name+'</td><td>'+check_no+'</td><td>'+check_date+'</td><td style="text-align:right;">'+check_amount+'</td></tr>';
      		$('.bank_contents').append(new_row);

            $('#bank_name').val('');
            $('#check_no').val('');
    	}
  	});

  	$('body').on('click','#bank_close',function(){
    	$(this).closest('tr').fadeOut(400).remove();
  	});

    $('body').on('click','.remove',function(){        
        var amount = remove_comma($(this).closest('tr').find('.editable_amount').text());
        var payment_type = $('#payment_type option:selected').val();
        var cash_amount = remove_comma($('#cash_amount').val());
        var check_amount = remove_comma($('#check_amount').val());
        var sales_return_amount = remove_comma($('#sales_return_amount').val());
        var amnt = remove_comma($('#amount').val());
        var amt = 0.00;

        if(payment_type == 'CHECK'){
            amt = parseFloat(check_amount) + parseFloat(amount);
            $('#check_amount').val(comma(round2Fixed(amt)));
        }else if(payment_type == 'CASH'){
            amt = parseFloat(cash_amount) + parseFloat(amount);
            $('#cash_amount').val(comma(round2Fixed(amt)));
        }else if(payment_type == 'SALES RETURN'){
            amt = parseFloat(sales_return_amount) + parseFloat(amount);
            $('#sales_return_amount').val(comma(round2Fixed(amt)));
        }else{
            amt = parseFloat(amnt) + parseFloat(amount);
            $('#amount').val(comma(round2Fixed(amt)));
        }

        $(this).closest('tr').get(0).remove();
    });

  	/*$('body').on('click','.dr_trans',function(){
		var total_amount = 0;
    	var trans_id = $(this).closest('tr').find('.dr_trans').attr('data-id');
    	var balance = $(this).closest('tr').find('td:eq(3)').text();
    	var amount_paid = $(this).closest('tr').find('.amount_paid').val();
    	var payment_amount = $('#payment_amount').val();
        var payment_amount1 = $('#payment_amount').attr('data-pamount');
    	var p_amount = 0;
        var pamount = 0;
    	var total_due = 0;
    	var t_due = $('#total_due').val();
    	var dt_total_amount = $('#total_amount').attr('data-total');
    	var dt_total = 0;
        var mode = $('#mode').val();

        amount_paid = remove_comma(amount_paid);
        t_due = remove_comma(t_due);
        balance = remove_comma(balance);

    	if($(this).is(':checked') == true){
      		$(this).closest('tr').find('.amount_paid').prop('disabled',false);

      		if(parseFloat(amount_paid) == 0){
        		total_amount = 0;

        		total_amount = $('#total_due').val();

                total_amount = remove_comma(total_amount);

                $(this).closest('tr').find('.amount_paid').val(comma(round2Fixed(balance)));

        		total_amount = parseFloat(total_amount) + parseFloat(balance);
        		t_due = parseFloat(t_due) + parseFloat(balance);

        		$('#total_due').val(comma(round2Fixed(total_amount)));
      		}else{
		        total_amount = 0;

		        total_amount = $('#total_due').val();

                total_amount = remove_comma(total_amount);

		        total_amount = parseFloat(total_amount) - parseFloat(balance);

		        $('#total_due').val(comma(round2Fixed(total_amount)));
		    }
		    
    	}else{
      		$(this).closest('tr').find('.amount_paid').prop('disabled',true);
      		$(this).closest('tr').find('.amount_paid').val('0');

            payment_amount = remove_comma(payment_amount);
 
            if(mode == 'EDIT'){
                balance = parseFloat(balance) + parseFloat(amount_paid);
                total_due = parseFloat(t_due) - parseFloat(amount_paid);



                $(this).closest('tr').find('td:eq(3)').text(comma(round2Fixed(balance)));
                $(this).closest('tr').find('.dr_trans').attr('data-balance',balance);

                $('#total_due').val(comma(round2Fixed(total_due)));
            }else{
                total_due = parseFloat(t_due) - parseFloat(amount_paid);

                $('#total_due').val(comma(round2Fixed(total_due)));
            }

    	}    
	});*/

	$('body').on('keypress','.amount_paid',function(e){
    	var code = e.keyCode || e.which;
    	var balance = 0;

    	if(code == '13'){
      		var amount_paid = $(this).closest('tr').find('.amount_paid').val();
      		var balance = $(this).closest('tr').find('.dr_trans').attr('data-balance');
      		var total_amount = $('#total_amount').val();
      		var total_due = $('#total_due').val();  
      		var payment_amount = $('#payment_amount').val();
            var payment_amount1 = $('#payment_amount').attr('data-pamount');
      		var payment_type = $('#payment_type option:selected').val();
      		var data = Array();

            /*var bool = confirm('Is this the Amount Paid '+comma(round2Fixed(amount_paid))+' ?');

            if(!bool){
                return false;
            }

      		for(var h=0; h < payment_amount.length; h++){
        		payment_amount = payment_amount.replace(',','');
        		total_due = total_due.replace(',','');
      		}
      		amount_paid = amount_paid.replace(',','');
      		for(var i=0; i < total_amount.length; i++){
        		total_amount = total_amount.replace(',','');
        		total_due = total_due.replace(',','');
      		}

            payment_amount1 = payment_amount1.replace(',','');

      		if(parseFloat(amount_paid) > parseFloat(balance)){
        		alert("Amount Paid should be equal to Balance or lesser than the Balance!");
      		}else{
            	payment_amount = parseFloat(payment_amount) + parseFloat(amount_paid);
                payment_amount1 = parseFloat(payment_amount1) + parseFloat(amount_paid);
            	balance = parseFloat(total_amount) -  parseFloat(amount_paid);

            	$('#payment_amount').val(comma(round2Fixed(payment_amount)));
                $('#payment_amount').attr('data-pamount',round2Fixed(payment_amount1));
            	$('#total_amount').val(comma(round2Fixed(balance)));
                $(this).closest('tr').find('.amount_paid').attr('disabled','disabled');        
      		}*/
    	}
  	});

    /*$('body').on('keypress','.amount',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var payment_amount = $('#payment_amount').val();
            var amount_paid = $(this).closest('tr').find('.amount').val();

            amount_paid = remove_comma(amount_paid);
            payment_amount = remove_comma(payment_amount);       

            if(parseFloat(payment_amount) == 0){
              alert('Payment Amount is zero!');
            }else if(parseFloat(payment_amount) < parseFloat(amount_paid)){
              alert('Payment Amount is less than the inputed Amount! Please input again!');
            }else{
              payment_amount = parseFloat(payment_amount) - parseFloat(amount_paid);
              $('#payment_amount').val(comma(round2Fixed(payment_amount)));
            }
        }
    });*/

  	$('#payment_amount').on('click',function(){
    	$(this).select();
  	});

    $('#payment_amount').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var payment_amount = $('#payment_amount').val();
            var total_due = $('#total_due').val();
            var change = 0;
            var payment_type = $('#payment_type option:selected').val();

            payment_amount = remove_comma(payment_amount);
            total_due = remove_comma(total_due);

            if(parseFloat(total_due) != 0){
                change = parseFloat(payment_amount) - parseFloat(total_due);

                if(payment_type != 'SALES RETURN'){
                    $('#change').val(comma(round2Fixed(change)));
                }
            }

            $('#payment_amount').val(comma(round2Fixed(payment_amount)));
        
            $('#save').removeAttr('disabled');
        }
    });

  	$('body').on('click','.amount_paid',function(){
  		$(this).closest('tr').find('.amount_paid').select().focus();
  	});

    $('body').on('click','.amount',function(){
      $(this).closest('tr').find('.amount').select().focus();
    });

  	$('#save').on('click',function(){
  		var bool = confirm('Are you sure to Proceed?');

    	if(!bool){
        	return false;
    	}

    	var payment_amount = $('#payment_amount').val();

        payment_amount = remove_comma(payment_amount);

    	if(payment_amount == '' || parseFloat(payment_amount) == 0){
    		alert('Please input Payment Amount!');
    		return false;
    	}

    	var payment_type = $('#payment_type option:selected').val();
    	var cash_amount = $('#cash_amount').val();
    	var check_amount = $('#check_amount').val();
    	var amt = 0;

    	cash_amount = cash_amount.replace(',','');
    	check_amount = check_amount.replace(',','');
    	amt = parseFloat(cash_amount) + parseFloat(check_amount);

    	/*switch(payment_type){
      		case 'CHECK':
        		if(parseFloat(amt) != parseFloat(payment_amount)){
          			alert('Total Check Amount and Payment Amount are not equal!');
          			return false;
        		}
        	break;
      		case 'CASH-CHECK':
        		if(parseFloat(amt) != parseFloat(payment_amount)){
          			alert('Total Cash & Check Amount and Payment Amount are not equal!');
          			return false;
        		}
        	break;
    	}*/

    	var data = new Array();
    	var details = new Array();
        var payment_accounts = new Array();
    	var customer_id = $('#customer option:selected').val();
    	var customer_name = $('#customer option:selected').text();
    
    	$('.item_contents tr').each(function(i,val){
      		var obj = {
                customer_id : $(val).closest('tr').find('.dr_trans').attr('data-customerid'),
                customer_name : $(val).closest('tr').find('.dr_trans').attr('data-customername'),
        		trans_id : $(val).closest('tr').find('.dr_trans').attr('data-id'),
        		type : $(val).closest('tr').find('.dr_trans').attr('data-type'),
        		total : $(val).closest('tr').find('.dr_trans').attr('data-total'),
        		balance : $(val).closest('tr').find('td:eq(3)').text(),
        		trans_date : $(val).closest('tr').find('td:eq(1)').text(),
        		trans_no : $(val).closest('tr').find('td:eq(2)').text(),
        		amount_paid : $(val).closest('tr').find('td:eq(7)').text()
      		}
      		data.push(obj);
    	});

    	$('.bank_contents tr').each(function(i,val){
      		var obj = {
        		bank_name : $(val).closest('tr').find('td:eq(1)').text(),
        		check_no : $(val).closest('tr').find('td:eq(2)').text(),
        		check_date : $(val).closest('tr').find('td:eq(3)').text(),
        		check_amount : $(val).closest('tr').find('td:eq(4)').text()
      		}
      		details.push(obj);
    	});

        $('#paccount_list tr').each(function(i,val){
            var obj = {
              payment_account_id : $(val).closest('tr').find('td:eq(1)').attr('data-id'),
              payment_account : $(val).closest('tr').find('td:eq(1)').text(),
              amount : $(val).closest('tr').find('td:eq(2)').text()
            }
            payment_accounts.push(obj);
        });

    	$('#save').attr('style','display:none;');

        $post = {
            data : JSON.stringify(data),
            details : JSON.stringify(details),
            payment_accounts : JSON.stringify(payment_accounts),
            customer_id : $('#customer option:selected').val(),
            customer_name : $('#customer option:selected').text(),
            remarks : $('#remarks').val(),
            trans_date : $('#date').val(),  
            total_amount : $('#total_due').val(),
            dr_count : data.length,
            payment_amount : payment_amount,
            pamount : payment_amount,
            payment_type : $('#payment_type option:selected').val(),
            change : $('#change').val(),
            total : $('#total_due').val(),
            cash_amount : $('#cash_amount').val(),
            check_amount : $('#check_amount').val(),
            amount : $('#amount').val(),
            reference_no : $('#reference_no').val(),
            credit_type : $('#credit_type').val(),
            card_type : $('#card_type').val(),
            trace_no : $('#trace_no').val(),
            sales_return_amount : $('#sales_return_amount').val()
        }

        $.fancybox.showLoading();
        $.post(base_url+'payment/payment_save',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = base_url+'payment/payment_list';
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

    $('#update').on('click',function(){
      var bool = confirm('Are you sure to Proceed?');

      if(!bool){
          return false;
      }

      var payment_amount = $('#payment_amount').val();

      payment_amount = remove_comma(payment_amount);

      if(payment_amount == '' || parseFloat(payment_amount) == 0){
        alert('Please input Payment Amount!');
        return false;
      }

      var payment_type = $('#payment_type option:selected').val();
      var cash_amount = $('#cash_amount').val();
      var check_amount = $('#check_amount').val();
      var amt = 0;

      cash_amount = remove_comma(cash_amount);
      check_amount = remove_comma(check_amount);
      amt = parseFloat(cash_amount) + parseFloat(check_amount);

      /*switch(payment_type){
          case 'CHECK':
            if(parseFloat(amt) != parseFloat(payment_amount)){
                alert('Total Check Amount and Payment Amount are not equal!');
                return false;
            }
          break;
          case 'CASH-CHECK':
            if(parseFloat(amt) != parseFloat(payment_amount)){
                alert('Total Cash & Check Amount and Payment Amount are not equal!');
                return false;
            }
          break;
      }*/

      var data = new Array();
      var details = new Array();
      var payment_accounts = new Array();
      var customer_id = $('#customer option:selected').val();
      var customer_name = $('#customer option:selected').text();
    
      $('.item_contents tr').each(function(i,val){
          var obj = {
            customer_id : $(val).closest('tr').find('.dr_trans').attr('data-customerid'),
            customer_name : $(val).closest('tr').find('.dr_trans').attr('data-customername'),
            trans_id : $(val).closest('tr').find('.dr_trans').attr('data-id'),
            type : $(val).closest('tr').find('.dr_trans').attr('data-type'),
            total : $(val).closest('tr').find('.dr_trans').attr('data-total'),
            balance : $(val).closest('tr').find('.dr_trans').attr('data-balance'),
            trans_date : $(val).closest('tr').find('td:eq(1)').text(),
            trans_no : $(val).closest('tr').find('td:eq(2)').text(),
            amount_paid : $(val).closest('tr').find('td:eq(7)').text()
          }
          data.push(obj);
      });

      $('.bank_contents tr').each(function(i,val){
          var obj = {
            bank_name : $(val).closest('tr').find('td:eq(1)').text(),
            check_no : $(val).closest('tr').find('td:eq(2)').text(),
            check_date : $(val).closest('tr').find('td:eq(3)').text(),
            check_amount : $(val).closest('tr').find('td:eq(4)').text()
          }
          details.push(obj);
      });

      $('#paccount_list tr').each(function(i,val){
        var obj = {
          payment_account_id : $(val).closest('tr').find('td:eq(1)').attr('data-id'),
          payment_account : $(val).closest('tr').find('td:eq(1)').text(),
          amount : $(val).closest('tr').find('td:eq(2)').text()
        }
        payment_accounts.push(obj);
      });

      if(data.length > 0){
        $('#update').attr('style','display:none;');

        $post = {
            payment_id : $('#payment_id').val(),
            data : JSON.stringify(data),
            details : JSON.stringify(details),
            payment_accounts : JSON.stringify(payment_accounts),
            customer_id : $('#customer option:selected').val(),
            customer_name : $('#customer option:selected').text(),
            remarks : $('#remarks').val(),
            trans_date : $('#date').val(),  
            total_amount : $('#total_due').val(),
            dr_count : data.length,
            payment_amount : payment_amount,
            pamount : payment_amount,
            payment_type : $('#payment_type option:selected').val(),
            change : $('#change').val(),
            total : $('#total_due').val(),
            cash_amount : $('#cash_amount').val(),
            check_amount : $('#check_amount').val(),
            amount : $('#amount').val(),
            reference_no : $('#reference_no').val(),
            credit_type : $('#credit_type').val(),
            card_type : $('#card_type').val(),
            trace_no : $('#trace_no').val(),
            sales_return_amount : $('#sales_return_amount').val()
        }

        console.log($post);

        $.fancybox.showLoading();
        $.post(base_url+'payment/payment_modify',$post,function(response){
          if($.trim(response) == '1'){
            $.fancybox.hideLoading();
            $('#update').addClass('disabled');
                  $('#update').html('Successfully Updated');
                  window.location.href = base_url+'payment/payment_list';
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
    $('.editable_amount').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();
        }
    });
}

function payment_type_select(){
    var payment_type = $('#payment_type option:selected').val();
    var cash_amount = remove_comma($('#cash_amount').val());
    var check_amount = remove_comma($('#check_amount').val());
    var mode = $('#mode').val();

    if(payment_type == 'CHECK'){
        $('.bank_name').removeAttr('style');
        $('.check_no').removeAttr('style');
        $('.check_date').removeAttr('style');
        $('.check_amount').removeAttr('style');
        if(mode != 'EDIT'){
            $('#check_amount').val(comma(round2Fixed(cash_amount)));
            $('#cash_amount').val('0');
        }
        $('.cash_amount').attr('style','display:none;');
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').attr('style','display:none;');
    }else if(payment_type == 'CASH'){
        $('.bank_name').attr('style','display:none;');
        $('.check_no').attr('style','display:none;');
        $('.check_date').attr('style','display:none;');
        $('.check_amount').attr('style','display:none;');
        $('.cash_amount').removeAttr('style');
        if(mode != 'EDIT'){
            $('#cash_amount').val(comma(round2Fixed(check_amount)));
            $('#check_amount').val('0');
        }
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').attr('style','display:none;');
    }else if(payment_type == 'CASH-CHECK'){
        $('.bank_name').removeAttr('style');
        $('.check_no').removeAttr('style');
        $('.check_date').removeAttr('style');
        $('.check_amount').removeAttr('style');
        $('.cash_amount').removeAttr('style');
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').attr('style','display:none;');
    }else if(payment_type == 'CREDIT CARD'){
        $('.credit_type').removeAttr('style');
        $('.card_type').removeAttr('style');
        $('.trace_no').removeAttr('style');
        $('.bank_name').attr('style','display:none;');
        $('.check_no').attr('style','display:none;');
        $('.check_date').attr('style','display:none;');
        $('.check_amount').attr('style','display:none;');
        $('.cash_amount').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').removeAttr('style');
    }else if(payment_type == 'BANK-BANK'){
        $('.bank_name').removeAttr('style');
        $('.check_no').attr('style','display:none;');
        $('.check_date').attr('style','display:none;');
        $('.check_amount').attr('style','display:none;');
        $('.cash_amount').attr('style','display:none;');
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').removeAttr('style');
    }else if(payment_type == 'SALES RETURN'){
        $('.bank_name').attr('style','display:none;');
        $('.check_no').attr('style','display:none;');
        $('.check_date').attr('style','display:none;');
        $('.check_amount').attr('style','display:none;');
        $('.cash_amount').attr('style','display:none;');
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').removeAttr('style');
        $('.bamount').attr('style','display:none;');
    }else{
        $('.bank_name').attr('style','display:none;');
        $('.check_no').attr('style','display:none;');
        $('.check_date').attr('style','display:none;');
        $('.check_amount').attr('style','display:none;');
        $('.cash_amount').attr('style','display:none;');
        $('.credit_type').attr('style','display:none;');
        $('.card_type').attr('style','display:none;');
        $('.trace_no').attr('style','display:none;');
        $('.sales_return_amount').attr('style','display:none;');
        $('.bamount').removeAttr('style');
    }
}

var get_total = function(){

    var total_amount  = 0;
    $('#paccount_list tr').each(function(i,val){
        var amount  = remove_comma($(val).find('.editable_amount').text());
        total_amount  = +total_amount + +amount;
    });

    var payment_type = $('#payment_type option:selected').val();
    var total_due = remove_comma($('#total_due').val());
    var temp = 0;

    if(payment_type == 'CASH'){
        temp = parseFloat(total_due) - parseFloat(total_amount);
        $('#cash_amount').val(comma(round2Fixed(temp)));
    }else if(payment_type == 'CHECK'){
        temp = parseFloat(total_due) - parseFloat(total_amount);
        $('#check_amount').val(comma(round2Fixed(temp)));
    }else if(payment_type == 'SALES RETURN'){
        temp = parseFloat(total_due) - parseFloat(total_amount);
        $('#sales_return_amount').val(comma(round2Fixed(temp)));
    }else{
        temp = parseFloat(total_due) - parseFloat(total_amount);
        $('#amount').val(comma(round2Fixed(temp)));
    }

}