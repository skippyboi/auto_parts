$(document).ready(function(){ 
	//$('.datatable').DataTable({keys:true,"order":[[ 0, "desc" ],[1,'desc'],[2,'desc']]});

	$('#supplier').on('change',function(){
		var id = $('#supplier option:selected').val();

        $.fancybox.showLoading();
        $.post(base_url+'home/get_supplier_ledger',{id:id},function(response){
            $.fancybox.hideLoading();
            if(response > '1'){
                $('.data_content').html(response);
            }
        });

        $.post(base_url+'home/get_supplier_balance',{id:id},function(response){
            $('.balance').text(comma(round2Fixed(response)));
        });
    });

	$('#print').on('click',function(){
		var supplier_id = $('#supplier option:selected').val();
		var supplier_name = $('#supplier option:selected').text();
		var bool = confirm('Print '+supplier_name+'?');

        if(!bool){
            return false;
        }

		window.open(base_url+'home/print_supplier_ledger?id='+supplier_id,'_blank');
	});
});