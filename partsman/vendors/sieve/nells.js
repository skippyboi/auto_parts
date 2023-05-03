$.fn.required = function( obj ){

		var bool = false;		
		$(this).each(function(i,value){
				if($(value).val()==""){

					$(value).addClass('required-field').attr({'title':'This Field is Required'});
					$(value).stop(true,true).effect('highlight');
					
				 	$('html, body').animate({
				        scrollTop : $(value).offset().top
				  	}, 2000);

					$(value).on('blur',function(){
						var obj = $(this);
						if(obj.val()!=""){
							obj.removeClass('required-field');
							obj.removeAttr('title');							
						}
					});

					bool = true;

				}
		});

		if(bool){
			return true;				
		}else{
			return false;
		}

	};

	function now(){
    var myDate = new Date();
    var prettyDate = myDate.getFullYear()+'-'+('0'+(myDate.getMonth()+1)).slice(-2)+ '-' + ('0'+(myDate.getDate())).slice(-2);      
    return prettyDate;
 	};

	$(function(){

	    $('body').on('keyup','.numbers_only',function(){
	       this.value = this.value.replace(/[^0-9\.,]/g,'');
	    });

	    $('body').on('keyup','.uppercase',function(){
	         this.value = this.value.toUpperCase();
	    });

	});

