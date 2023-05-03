$(document).ready(function(){ 
	//$('.datatable').DataTable({keys:true,"order":[[ 0, "desc" ],[1,'desc'],[2,'desc']]});

	$('#customer').on('change',function(){
		var id = $('#customer option:selected').val();

        $.fancybox.showLoading();
        $.post(base_url+'home/get_customer_ledger',{id:id},function(response){
            $.fancybox.hideLoading();
            if(response > '1'){
                $('.data_content').html(response);
            }
        });

        $.post(base_url+'home/get_customer_balance',{id:id},function(response){
            $('.balance').text(comma(round2Fixed(response)));
        });
    });

	$('#print').on('click',function(){
		var customer_id = $('#customer option:selected').val();
		var customer_name = $('#customer option:selected').text();
		var bool = confirm('Print '+customer_name+'?');

        if(!bool){
            return false;
        }

		window.open(base_url+'home/print_customer_ledger?id='+customer_id,'_blank');
	});
});