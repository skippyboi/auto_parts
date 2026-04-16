<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ITEM</th>
            <th style="text-align:center;">QTY</th>
            <th style="text-align:center;">LOCATION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['item_description'];?></td>
            <td style="text-align:center;font-weight:bold;color:blue;text-decoration:underline;" class="view_stock_card pointer" data-id="<?php echo $row['item_id'];?>" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['qty'];?>" data-mode="<?php echo $row['mode'];?>"><?php echo $row['qty'];?></td>
            <td style="text-align:center;" class="pointer"><?php echo $row['mode'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>