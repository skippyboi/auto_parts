<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;display:none;">Item Id</th>
            <th style="text-align:center;display:none;">Item Code</th>
            <th style="text-align:center;">Item Name</th>
            <th style="text-align:center;display:none;">Unit Measure</th>
            <th style="text-align:center;">Pyeza Store Qty</th>
            <th style="text-align:center;">Pyeza Warehouse 1 Qty</th>
            <th style="text-align:center;">Pyeza Warehouse 2 Qty</th>
            <th style="text-align:center;">Pyeza Warehouse 3 Qty</th>
            <th style="text-align:center;">Kapitan Store Qty</th>
            <th style="text-align:center;">Kapitan Warehouse 1 Qty</th>
            <th style="text-align:center;">Pyesa New Delivery 1 Qty</th>
            <th style="text-align:center;">Kapitan New Delivery 1 Qty</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td style="display:none;"><?php echo $row['id'];?></td>
            <td style="display:none;"><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td style="text-align:center;display:none;"><?php echo $row['unit_measure'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_main_qty pointer" data-id="<?php echo $row['id'];?>" data-location="1" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['main_qty'];?>"><?php echo $row['main_qty'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_warehouse_qty pointer" data-id="<?php echo $row['id'];?>" data-location="2" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['warehouse_qty'];?>"><?php echo $row['warehouse_qty'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty pointer" data-id="<?php echo $row['id'];?>" data-location="3" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty'];?>"><?php echo $row['branch_qty'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty2 pointer" data-id="<?php echo $row['id'];?>" data-location="4" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty2'];?>"><?php echo $row['branch_qty2'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty3 pointer" data-id="<?php echo $row['id'];?>" data-location="5" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty3'];?>"><?php echo $row['branch_qty3'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty4 pointer" data-id="<?php echo $row['id'];?>" data-location="6" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty4'];?>"><?php echo $row['branch_qty4'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty5 pointer" data-id="<?php echo $row['id'];?>" data-location="7" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty5'];?>"><?php echo $row['branch_qty5'];?></td>
            <td style="text-align:center;text-decoration:underline;" class="view_branch_qty6 pointer" data-id="<?php echo $row['id'];?>" data-location="8" data-name="<?php echo $row['item_description'];?>" data-qty="<?php echo $row['branch_qty6'];?>"><?php echo $row['branch_qty6'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>