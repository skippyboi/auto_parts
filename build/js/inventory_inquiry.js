$(document).ready(function(){
	
	$('body').on('click','.view_main_qty',function(){
		var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var qty = $(this).attr('data-qty');
		var location = $(this).attr('data-location');

		$post = {
			id : id,
			name : name,
			qty : qty,
			location : location
		}

		$.fancybox.showLoading();
		$.post(base_url+'item_setup/stock_card',$post,function(response){
			$.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
		});
	});
});