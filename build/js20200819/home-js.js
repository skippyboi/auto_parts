$(document).ready(function(){
	$('.changepass').on('click',function(){
		var userid = $(this).attr('data-id');
		
		$.fancybox({ 
			href: base_url+'users/popup_changepass/'+userid, 
			type: 'ajax'
		});
	});
});