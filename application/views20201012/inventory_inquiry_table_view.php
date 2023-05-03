<table id="item_table" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Unit Measure</th>
            <th style="text-align:center;">Qty</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td style="text-align:center;"><?php echo $row['unit_measure'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_main_qty pointer" data-id="<?php echo $row['id'];?>" data-location="1" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['main_qty'];?>"><?php echo $row['qty'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>