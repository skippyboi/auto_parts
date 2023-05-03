<table id="item_list_datatable" class="table table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ITEM DESCRIPTION</th>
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
            <td><?php echo $row['item_description'];?></td>
            <td class="text-center pointer" style="font-weight:bold;color:blue;" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>" data-mode="<?php echo $row['mode'];?>"><?php echo $row['qty'];?></td>
            <td class="text-right"><?php echo number_format($row['unit_price'],2);?></td>
            <td><?php echo $row['bin_location'];?></td>
            <td><?php echo $row['mode'];?></td>
            <td class="text-center">
                <?php
                    if($branch_mode == $row['branch_id']){
                        if(!empty($row['qty']) || $row['qty'] != '0'){
                ?>
                <span id="add" class="pointer fa fa-plus btn btn-sm btn-primary" style="width:100%;" data-id="<?php echo $row['id'];?>" data-price="<?php echo $row['unit_price'];?>" data-description="<?php echo $row['item_description'];?>" data-bin="<?php echo $row['bin_location'];?>" data-mode="<?php echo $branch_mode;?>">&nbsp;ADD</span>
                <?php
                        }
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
    
});
</script>