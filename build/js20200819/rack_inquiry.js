$(document).ready(function(){
	$('.select2').select2();

	$('#bin_location').on('keypress',function(e){
		var code = e.keyCode || e.which;

		if(code == '13'){
            var branch = $('#branch option:selected').attr('data-code');
            var bin_location = $('#bin_location').val();
            var trans_type = $('#trans_type option:selected').val();
            
            $.fancybox.showLoading();
            $.post(base_url+'item_setup/get_rack_keyword',{branch:branch,bin_location:bin_location,trans_type:trans_type},function(response){
                $.fancybox.hideLoading();
                $('#item_table').html(response).promise().done(function(){
                    $('#item_datatable').DataTable({keys:true});
                });
            });
        }
	});
});