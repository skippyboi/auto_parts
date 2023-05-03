<table id="return_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">STATUS</th>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">REF NO</th>
            <th style="text-align:center;"><?php if($type == 'RECEIVING'){ ?>SUPPLIER<?php }else{ ?>CUSTOMER<?php } ?></th>
            <th style="text-align:center;">AMOUNT</th>
            <th style="text-align:center;">ACTION</th>
        </tr>
    </thead> 
    <tbody>
        <?php
            $total = 0.00;
            if($list_main > 0){
                foreach($list_main as $row){
                    
                    $total += $row['new_total_amount'];
        ?>
        <tr>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'PENDING'){
                ?>
                <span class="btn btn-warning btn-xs">ACTIVE</span>
                <?php
                    }elseif($row['status'] == 'APPROVED'){
                ?>
                <span class="btn btn-success btn-xs">APPROVED</span>
                <?php   
                    }else{
                ?>
                <span class="btn btn-default btn-xs">CANCELLED</span>
                <?php
                    }
                ?>
            </td>
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <td>
                <?php 
                    if($type == 'RECEIVING'){
                        echo $row['supplier_name'];
                    }elseif($type == 'SALES'){
                        echo $row['customer_name'];
                    }
                ?>
            </td>
            <td style="text-align:right;"><?php echo number_format(round($row['new_total_amount'],2),2);?></td>
            <td style="text-align:center;">
                <!-- <span id="item_details" title="View Details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-tags"></span> -->
                <span style="cursor:pointer;" class="fa fa-print print" title="Print Return" data-id="<?php echo $row['id'];?>" data-refid="<?php echo $row['reference_id'];?>" data-reftype="<?php echo $row['reference_type'];?>" data-refno="<?php echo $row['reference_no'];?>" data-refdate="<?php echo $row['reference_date'];?>"></span>
            </td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>