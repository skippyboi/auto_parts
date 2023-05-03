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

	var checker = new Array();

	$('.select2').select2();

	/*$.getJSON(base_url+'payment/get_customers',function(json){
    $('#customer option:gt(0)').remove();
    for(var i = 0; i < json.length; i++){
      $('<option/>').attr('value',json[i]['id']).text(json[i]['customer_name']).appendTo($('#customer'));
    }
  });*/

  $('#example').dataTable({
    paging: false
});

	$('#customer').on('change',function(){
       var customer_id = $('#customer option:selected').val();

       $post = {
   			customer_id : customer_id,
   		}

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
          var new_row = '<tr><td style="text-align:center;"><input type="checkbox" class="dr_trans pointer" data-id="'+id+'" data-balance="'+balance+'" data-total="'+total_amount+'" data-type="SALES" /></td><td style="text-align:center;">'+sales_date+'</td><td style="text-align:center;">'+sales_no+'</td><td style="text-align:right;">'+comma(round2Fixed(balance))+'</td><td style="text-align:right;"><input type="text" class="amount_paid" value="0" style="text-align:right;width:80px;" /></td><td style="text-align:center;">'+branch+'</td><td>'+ref_no+'</td><td>'+remarks+'</td></tr>';
          $('.item_contents').append(new_row);
   			}
   		});
    });
  
  $('#payment_type').on('change',function(){
    var payment_type = $('#payment_type option:selected').val();

    if(payment_type == 'CHECK'){
      $('.bank_name').removeAttr('style');
      $('.check_no').removeAttr('style');
      $('.check_date').removeAttr('style');
      $('.check_amount').removeAttr('style');
      $('.cash_amount').attr('style','display:none;');
    }else if(payment_type == 'CASH-CHECK'){
      $('.bank_name').removeAttr('style');
      $('.check_no').removeAttr('style');
      $('.check_date').removeAttr('style');
      $('.check_amount').removeAttr('style');
      $('.cash_amount').removeAttr('style');
    }else{
      $('.bank_name').attr('style','display:none;');
      $('.check_no').attr('style','display:none;');
      $('.check_date').attr('style','display:none;');
      $('.check_amount').attr('style','display:none;');
      $('.cash_amount').attr('style','display:none;');
    }
  });

  $('#check_amount').on('keyup',function(e){
    var code = e.keyCode || e.which;

    if(code == '13'){
      var bank_name = $('#bank_name').val();
      var check_no = $('#check_no').val();
      var check_date = $('#check_date').val();
      var check_amount = $('#check_amount').val();

      var remove = '<span id="bank_close" class="fa fa-close pointer"></span>';
      var new_row = '<tr><td style="text-align:center;">'+remove+'</td><td>'+bank_name+'</td><td>'+check_no+'</td><td>'+check_date+'</td><td style="text-align:right;">'+check_amount+'</td></tr>';
      $('.bank_contents').append(new_row);
    }
  });

  $('body').on('click','#bank_close',function(){
    $(this).closest('tr').fadeOut(400).remove();
  });

	$('body').on('click','.dr_trans',function(){
		var total_amount = 0;
    var trans_id = $(this).closest('tr').find('.dr_trans').attr('data-id');
    var balance = $(this).closest('tr').find('td:eq(3)').text();
    var amount_paid = $(this).closest('tr').find('.amount_paid').val();
    var payment_amount = $('#payment_amount').val();
    var p_amount = 0;
    var total_due = 0;
    var t_due = $('#total_due').val();
    var dt_total_amount = $('#total_amount').attr('data-total');
    var dt_total = 0;

    for(var b = 0; b < amount_paid.length; b++){
      amount_paid = amount_paid.replace(',','');
    }

    for(var c = 0; c < t_due.length; c++){
      t_due = t_due.replace(',','');
    }

    for(var i=0; i < balance.length; i++){
      balance = balance.replace(',','');
    }

    if($(this).is(':checked')){
      $(this).closest('tr').find('.amount_paid').prop('disabled',false);
     // $(this).closest('tr').find('.amount_paid').select().focus();

      if(parseFloat(amount_paid) == 0){
        total_amount = 0;

        total_amount = $('#total_amount').val();

        for(var j=0; j < total_amount.length; j++){
          total_amount = total_amount.replace(',','');
        }

        total_amount = parseFloat(total_amount) + parseFloat(balance);

        $('#total_due').val(comma(round2Fixed(total_amount)));
        $('#total_amount').val(comma(round2Fixed(total_amount)));
        $('#total_amount').attr('data-total',total_amount);
      }/*else{
        total_amount = 0;

        total_amount = $('#total_amount').val();

        for(var j=0; j < total_amount.length; j++){
          total_amount = total_amount.replace(',','');
        }

        total_amount = parseFloat(total_amount) - parseFloat(balance);

        $('#total_due').val(comma(round2Fixed(total_amount)));
        $('#total_amount').val(comma(round2Fixed(total_amount)));
        $('#total_amount').attr('data-total',total_amount);
      }*/
    }else{
      $(this).closest('tr').find('.amount_paid').prop('disabled',true);
      $(this).closest('tr').find('.amount_paid').val('0');

      for(var a = 0; a < payment_amount.length; a++){
        payment_amount = payment_amount.replace(',','');
      }

      p_amount = parseFloat(payment_amount) - parseFloat(amount_paid);
      total_due = parseFloat(t_due) - parseFloat(balance);
      dt_total = parseFloat(dt_total_amount) - parseFloat(balance);

      $('#payment_amount').val(comma(round2Fixed(p_amount)));
      $('#total_amount').val(comma(round2Fixed(dt_total)));
      $('#total_amount').attr('data-total',dt_total);
      $('#total_due').val(comma(round2Fixed(total_due)));
    }    
	});

  $('body').on('keypress','.amount_paid',function(e){
    var code = e.keyCode || e.which;
    var balance = 0;

    if(code == '13'){
      var amount_paid = $(this).closest('tr').find('.amount_paid').val();
      var balance = $(this).closest('tr').find('.dr_trans').attr('data-balance');
      var total_amount = $('#total_amount').val();
      var total_due = $('#total_due').val();  
      var payment_amount = $('#payment_amount').val();
      var payment_type = $('#payment_type option:selected').val();
      var data = Array();

      for(var h=0; h < payment_amount.length; h++){
        payment_amount = payment_amount.replace(',','');
        total_due = total_due.replace(',','');
      }
      amount_paid = amount_paid.replace(',','');
      for(var i=0; i < total_amount.length; i++){
        total_amount = total_amount.replace(',','');
        total_due = total_due.replace(',','');
      }

      if(parseFloat(amount_paid) > parseFloat(balance)){
        alert("Amount Paid should be equal to Balance or lesser than the Balance!");
      }else{
            payment_amount = parseFloat(payment_amount) + parseFloat(amount_paid);
            balance = parseFloat(total_amount) -  parseFloat(amount_paid);

            $('#payment_amount').val(comma(round2Fixed(payment_amount)));
            $('#total_amount').val(comma(round2Fixed(balance)));        
      }
    }
  });

  $('#payment_amount').on('click',function(){
    $(this).select();
  });

  $('#save').on('click',function(){
  	var bool = confirm('Are you sure to Proceed?');

    if(!bool){
        return false;
    }

    var payment_amount = $('#payment_amount').val();

    payment_amount = payment_amount.replace(',','');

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

    switch(payment_type){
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
    }

    var data = new Array();
    var details = new Array();
    var customer_id = $('#customer option:selected').val();
    var customer_name = $('#customer option:selected').text();
    
    $('.dr_trans:checked').each(function(i,val){
      var obj = {
        trans_id : $(val).closest('tr').find('.dr_trans').attr('data-id'),
        type : $(val).closest('tr').find('.dr_trans').attr('data-type'),
        total : $(val).closest('tr').find('.dr_trans').attr('data-total'),
        balance : $(val).closest('tr').find('.dr_trans').attr('data-balance'),
        trans_date : $(val).closest('tr').find('td:eq(1)').text(),
        trans_no : $(val).closest('tr').find('td:eq(2)').text(),
        amount_paid : $(val).closest('tr').find('.amount_paid').val()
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

    if(data.length > 0){
    	$('#save').attr('style','display:none;');

    	$post = {
    		data : JSON.stringify(data),
        details : JSON.stringify(details),
    		customer_id : $('#customer option:selected').val(),
    		customer_name : $('#customer option:selected').text(),
    		remarks : $('#remarks').val(),
    		trans_date : $('#date').val(),  
    		total_amount : $('#total_amount').val(),
    		dr_count : data.length,
    		payment_amount : payment_amount,
    		payment_type : $('#payment_type option:selected').val(),
        change : $('#change').val(),
        total : $('#total_amount').attr('data-total'),
        cash_amount : $('#cash_amount').val(),
        check_amount : $('#check_amount').val(),
        reference_no : $('#reference_no').val()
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
    }
  });

	
});