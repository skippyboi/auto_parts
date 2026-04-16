<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">ITEM CODE</th>
            <th style="text-align:center;">ITEM DESCRIPTION</th>
            <th style="text-align:center;">BRAND</th>
            <th style="text-align:center;">POSITION</th>
            <th style="text-align:center;">QTY</th>
            <th style="text-align:center;">PRICE</th>
            <th style="text-align:center;">BIN LOCATION</th>
            <th style="text-align:center;">MODE</th>
            <th style="text-align:center;">ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['position'];?></td>
            <td class="text-center view_stock_card pointer" style="text-decoration:underline;color:blue;" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>" data-mode="<?php echo $row['mode'];?>"><?php echo $row['qty'];?></td>
            <td class="text-right"><?php if(!empty($row['unit_price'])){ echo number_format($row['unit_price'],2); }else{ echo '0.00';}?></td>
            <td><?php echo $row['bin_location'];?></td>
            <td><?php echo $row['mode'];?></td>
            <td>
                <?php
                    if($this->session->userdata('user_type') == '1'){
                ?>
                <span id="edit_bin_all" class="pointer fa fa-pencil btn btn-xs btn-default" data-id="<?php echo $row['id'];?>" data-description="<?php echo $row['item_description'];?>" data-bin="<?php echo $row['bin_location'];?>" data-mode="<?php echo $row['mode'];?>"></span>
                <?php
                    }
                ?>        
            </td>
        </tr>
        <?php
                }
            }

            if(!empty($list2)){
                foreach($list2 as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['position'];?></td>
            <td class="text-center view_stock_card pointer" style="text-decoration:underline;color:blue;" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>" data-mode="<?php echo $row['mode'];?>"><?php echo $row['qty'];?></td>
            <td class="text-right"><?php if(!empty($row['unit_price'])){ echo number_format($row['unit_price'],2); }else{ echo '0.00';}?></td>
            <td><?php echo $row['bin_location'];?></td>
            <td><?php echo $row['mode'];?></td>
            <td>
                <?php
                    if($this->session->userdata('user_type') == '1'){
                ?>
                <span id="edit_bin_all" class="pointer fa fa-pencil btn btn-xs btn-default" data-id="<?php echo $row['id'];?>" data-description="<?php echo $row['item_description'];?>" data-bin="<?php echo $row['bin_location'];?>" data-mode="<?php echo $row['mode'];?>"></span>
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
<script type="text/javascript">
$(document).ready(function(){
    $('body').on('click','#edit_bin_all',function(){
        var id = $(this).attr('data-id');
        var description = $(this).attr('data-description');
        var bin = $(this).attr('data-bin');
        var mode = $(this).attr('data-mode');

        $post = {
            id : id,
            description : description,
            bin : bin,
            mode : mode
        }

        $.fancybox.showLoading();
        $.post(base_url+'item_setup/update_bin_all',$post,function(response){
            $.fancybox(response,{
                width     : 800,
                height    : 250,
                fitToView : false,
                autoSize  : false,
            })
        });
    });
});
</script>