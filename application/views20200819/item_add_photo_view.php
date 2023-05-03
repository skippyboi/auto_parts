<div class="row">
	<div class="col-md-6">
		<div class="x_panel" style="height:300px;">
			<div class="x_content">
				
				<div class="row">
					<div class="col-md-6">
				        <div class="form-group">
				            <label class="control-label col-md-5 col-sm-3 col-xs-12" for="">Item Description</label>
				            <div class="col-md-6 col-sm-6 col-xs-12">
				                <textarea class="form-control col-md-7 col-xs-12" style="width:200px;"><?php echo $item_description;?></textarea>
				            </div>
				        </div>

				        <div style="clear:both;"></div>
				    </div>
				</div>

				<form id="form2" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="item_code" value="<?php echo $item_code;?>" />
					<input type="hidden" name="item_id" value="<?php echo $item_id;?>" />
					<div class="row"> 
						<div class="col-md-6">       
					        <div class="form-group">
	                            <label class="control-label col-md-5 col-sm-3 col-xs-12" for="">Image URL</label>
	                            <div class="col-md-6 col-sm-6 col-xs-12">
	                                <input type="text" id="image_url" name="image_url" class="form-control col-md-7 col-xs-12" style="width:200px;" placeholder="http://website.com/pic.jpg">
	                            </div>
	                        </div>

					        <div style="clear:both;"></div>

							<div class="form-group">
					            <label class="control-label col-md-5 col-sm-3 col-xs-12" for="">Capture Image</label>
					            <div class="col-md-6 col-sm-6 col-xs-12">
					                <input type="file" id="img" name="img" accept="image/*;capture=camera" />
					                <span id="chk-error"></span>
					            </div>
					        </div>

					        <div style="clear:both;"></div>

					        <div class="form-group">
					        	<div id="progress">
									<div id="file-progress-bar" class="progress-bar"></div>				
								</div>
					        </div>

					    </div>    
					</div>

					<div class="row">
					   <div class="col-md-6">
					  		<div class="form-group">
					   			<input type="submit" id="upload_img"  value="Upload Image" class="btn btn-xs btn-success" />
					  		</div>
					  	</div>
					</div>
				
					<div class="row">
					  	<div class="col-sm-9">			  
				  			<div class="form-group">
				   				<div id="uploaded_file"></div>
				   			</div>
				   		</div>
					</div>
				</form>
				
			</div>

			
		</div>
	</div>
</div>

<script type="text/javascript">

$(document).on('submit','#form2',function(e){
	$("#chk-error").html('');

	e.preventDefault();

	$.ajax({
        xhr: function() {
            var xhr = new window.XMLHttpRequest();         
            xhr.upload.addEventListener("progress", function(element) {
                if (element.lengthComputable) {
                    var percentComplete = ((element.loaded / element.total) * 100);
                    $("#file-progress-bar").width(parseInt(percentComplete) + '%');
                    $("#file-progress-bar").html(parseInt(percentComplete)+'%');
                }
            }, false);
            return xhr;
        },
        type: 'POST',
        url: 'index.php/item_setup/add_photo',
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        dataType:'json',

        beforeSend: function(){
            $("#file-progress-bar").width('0%');
        },

        success: function(json){
            if(json == 'success'){
                $('#form2')[0].reset();
                $('#uploaded_file').html('<p style="color:#28A74B;">File has uploaded successfully!</p>');
            }else if(json == 'failed'){
                $('#uploaded_file').html('<p style="color:#EA4335;">Please select a valid file to upload.</p>');
            }
        },
        error: function (xhr, ajaxOptions, thrownError) {
          console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
        }
    });
});

$("#img").change(function(){
	$('#file-progress-bar').html('');
	$('#uploaded_file').html('');
    var allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.ms-office', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    var file = this.files[0];
    var fileType = file.type;
    if(!allowedTypes.includes(fileType)) {
        $("#chk-error").html('<small class="text-danger">Please choose a valid file (JPEG/JPG/PNG/GIF/PDF/DOC/DOCX)</small>');
        $("#img").val('');
        return false;
    } else {
      $("#chk-error").html('');
    }
});

</script>