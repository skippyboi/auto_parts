$(document).ready(function(){ 
	ajax_users_table();
	
	click_saveuser_btn();
	
	click_edituser_btn();
	click_updateuser_btn();
	click_changepass_btn();
	click_updatepassword_btn();

	$('#set_access_time').on('click',function(){
        var bool = confirm('Are you sure you want to Set Access Time?');

        if(!bool){
            return false;
        }

    	var id = $(this).attr('data-id');

    	console.log(id);

    	$.fancybox.showLoading();
    	$.post(base_url+'users/set_access_time',function(response){
    		$.fancybox(response,{
                width     : 400,
                height    : 300,
                fitToView : false,
                autoSize  : false,
            })
    	});
    });
});

function click_saveuser_btn() { 
	$('body').on('click', '#btn-saveuser', function() { 
		var obj = $(this);
		
		obj.hide();
		
		$.post(base_url+'users/process_saveuser', $('#frm-users').serialize(), function(res) { 
			obj.show();
			
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					ajax_users_table(); 
					$('#btn-reset').trigger('click');
				}
				if ( $.trim(response.msg) != '' ) { alert(response.msg); }
			} catch (e) {
				// not json
				alert(e);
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
}

function click_edituser_btn() { 
	$('body').on('click', '.btn-edituser', function() {
		var userid = $(this).attr('data-id');
		
		$.fancybox({
			href: base_url+'users/popup_edituser/'+userid, 
			type: 'ajax'
		});
	});
}

function click_changepass_btn() { 
	$('body').on('click', '.btn-changepass', function() { 
		var userid = $(this).attr('data-id');
		
		$.fancybox({ 
			href: base_url+'users/popup_changepassword/'+userid, 
			type: 'ajax'
		});
	});
}

function click_updatepassword_btn() { 
	$('body').on('click', '#btn-updatepass', function() { 
		var obj = $(this);
		var userid = $(this).attr('data-id');
		
		obj.hide();
		
		$.post(base_url+'users/process_changepassword/'+userid, $('#frm-changepass').serialize(), function(res) { 
			obj.show();
				
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					ajax_users_table(); 
					$.fancybox.close();
				}
				if ( $.trim(response.msg) != '' ) { alert(response.msg); }
			} catch (e) {
				// not json
				alert(e);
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
}

function click_updateuser_btn() { 
	$('body').on('click', '#btn-updateuser', function() { 
		var obj = $(this);
		var userid = $(this).attr('data-id');
		
		obj.hide();
			
		$.post(base_url+'users/process_updateuser/'+userid, $('#frm-editusers').serialize(), function(res) { 
			obj.show();
				
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
					ajax_users_table(); 
					$.fancybox.close();
				}
				if ( $.trim(response.msg) != '' ) { alert(response.msg); }
			} catch (e) {
				// not json
				alert(e);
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
}

function ajax_users_table() {
	$.get(base_url+'users/ajax_users_table', function(res) { 
		$('#tbl-users-container').html(res).promise().done(function(){
			$('#tbl-users').DataTable();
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