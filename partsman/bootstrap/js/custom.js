$.fn.date = function(type){
$this = this;

var a = (!$this.val())? now() : $this.val();
var settings = $.extend({
url  : '',
dom  : '',
div  : '',
event: '',
date : a,
option : {
dateFormat:'yy-mm-dd',
}
},type);

var range;

if(typeof(type)!='undefined'){
var range = type;
}else{
var range = "default";
}

var app = {
init:function(){	
this.asign_value();
this.bindEvents();	
},asign_value:function(){

$($this).datepicker(settings.option);

$($this).val(settings.date);

},bindEvents:function(){
if(settings.event!=''){
$this.on(settings.event,this.get_code);
$this.trigger(settings.event);
}	
},get_code:function(){
$post = {
date: $(this).val(),
};
$.post('index.php/ajax/'+settings.url,$post,function(data){	
settings.dom.val($.trim(data));
if(settings.div !=''){
if(typeof(settings.div)!='undefined' || typeof(settings.div)!='string'){	
settings.div.html($.trim(data));	
}	
}

});
}

}


app.init();

}