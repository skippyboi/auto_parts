$(document).ready(function(){
	$('.purchase-history').DataTable({keys:true});
	// $.post(base_url+'purchases/purchase_history',function(response){
	// 	$('.data_content').html(response).promise().done(function(){
	// 		$('.purchase-history').DataTable({keys:true});
	// 	});
	// });
});