<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Category</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Item Name</th>
            <th style="text-align:center;">Unit Measure</th>
            <th style="text-align:center;">Model</th>
            <th style="text-align:center;">Year</th>
            <th style="text-align:center;">Brand</th>
            <th style="text-align:center;">OEM No</th>
            <th style="text-align:center;">Position</th>
            <th style="text-align:center;">Size</th>
            <th style="text-align:center;display:none;">PO Price</th>
            <th style="text-align:center;display:none;">Regular SI Price</th>
            <th style="text-align:center;display:none;">Cash SI Price</th>
            <th style="text-align:center;display:none;">Cash DR Price</th>
            <th style="text-align:center;display:none;">Bundled Price</th>
			<th style="text-align:center;">Price</th>
            <?php if($this->session->userdata('user_type') == '1'){ ?>
            <th style="text-align:center;">Cost of Goods</th>
            <th style="text-align:center;">Supplier</th>
            <?php } ?>
            <th style="text-align:center;">Images</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['category'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['item_name'];?></td>
            <td style="text-align:center;"><?php echo $row['unit_measure'];?></td>
            <td><?php echo $row['model'];?></td>
            <td><?php echo $row['year'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['oem_no'];?></td>
            <td><?php echo $row['position'];?></td>
            <td><?php echo $row['size'];?></td>
            <td style="text-align:right;display:none;"><?php if(empty($row['po_price'])){ echo '0.00'; }else{ echo number_format(round($row['po_price'],2),2); }?></td>
            <td style="text-align:right;display:none;"><?php if(empty($row['selling_price'])){ echo '0.00'; }else{ echo number_format(round($row['selling_price'],2),2); } ?></td>
            <td style="text-align:right;display:none;"><?php if(empty($row['cash_si_price'])){ echo '0.00'; }else{ echo number_format(round($row['cash_si_price'],2),2); } ?></td>
            <td style="text-align:right;display:none;"><?php if(empty($row['cash_dr_price'])){ echo '0.00'; }else{ echo number_format(round($row['cash_dr_price'],2),2); } ?></td>
            <td style="text-align:right;display:none;"><?php if(empty($row['bundled_price'])){ echo '0.00'; }else{ echo number_format(round($row['bundled_price'],2),2); } ?></td>
            <td style="text-align:right;"><input type="text" class="price_row text-right" data-id="<?php echo $row['id'];?>" value="<?php if(empty($row['unit_price'])){ echo '0.00';}else{ echo number_format($row['unit_price'],2);} ?>" /></td>
            <?php if($this->session->userdata('user_type') == '1'){ ?>
            <td style="text-align:right;"><?php if(empty($row['cost_goods'])){ echo '0.00'; }else{ echo number_format($row['cost_goods'],2); } ?></td>
            <td><?php echo $row['supplier'];?></td>
            <?php } ?>
            <td style="text-align:center;">
                <?php
                    if(!empty($img_list)){ 
                        foreach($img_list as $rw){
                            if($row['id'] == $rw->item_id){
                ?>
                    <img style="border:2px;border-style:solid;border-color:black;" width="50" height="50" id="view_image" data-id="<?php echo $rw->item_id;?>" data-location="<?php echo $rw->image_location;?>" data-filename="<?php echo $rw->image_filename;?>" src="<?php echo base_url().$rw->image_location.$rw->image_filename;?>" />
                <?php
                            } 
                        }
                    }
                ?>
            </td>
            <td style="text-align:center;">
               <!--  <button type="button" id="add_photo" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-camera"></i></button> -->
                <button type="button" id="modify_item" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button>
            <?php
                if($row['status'] =='ACTIVE'){
            ?>
                <button type="button" id="delete_item" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-trash"></i></button>
            <?php
                }
            ?>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>