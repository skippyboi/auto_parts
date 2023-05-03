<div style="width: 500px; height: 220px;">
	<form id="frm-changepass">
		<table class="table">
			<tbody>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="username">Username:</label></td>
					<td class="col-md-8"><strong><?php echo $user->username; ?></strong></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="new_password"><span class="required">*</span> New Password:</label></td>
					<td class="col-md-8"><input type="password" name="new_password" id="new_password" value="" class="form-control" /></td>
				</tr>
				<tr>
					<td class="col-md-4 text-right"><label class="control-label" for="confirm_password"><span class="required">*</span> Confirm Password:</label></td>
					<td class="col-md-8"><input type="password" name="confirm_password" id="confirm_password" value="" class="form-control" /></td>
				</tr>
			</tbody>
		</table>
		<div class="form-group" style="margin-top:20px;">
			<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
				<button type="button" id="btn-updatepass" class="btn btn-round btn-success" data-id="<?php echo $user->id; ?>"> UPDATE PASSWORD </button>
				<button type="button" id="btn-cancel" class="btn btn-round btn-success" onclick="javascript:$.fancybox.close();"> CANCEL </button>
			</label>
		</div>
	</form>
</div>
<script>
$(document).ready(function(){
	$('#btn-updatepass').on('click', function() { 
		var obj = $(this);
		var userid = $(this).attr('data-id');
		
		$.post(base_url+'users/process_changepassword/'+userid, $('#frm-changepass').serialize(), function(res) { 
			obj.show();
				
			try {
				var response = $.parseJSON(res);
				if ( response.ctr ) { 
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
});
</script>