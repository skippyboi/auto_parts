<table id="withdraw_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;"></th>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">CUSTOMER NAME</th>
            <th style="text-align:center;">REF NO</th>
            <th style="text-align:center;">REMARKS</th>
            <th style="text-align:center;">TYPE</th>
            <!-- <th style="text-align:center;">AMOUNT</th> -->
            <th style="text-align:center;">ACTION</th>
        </tr>
    </thead> 
    <tbody>
        <?php
            $total = 0.00;
            if($list_main > 0){
                foreach($list_main as $row){
                    
                    $total += $row['total_amount'];
        ?>
        <tr>
            <td style="text-align:center;"><?php echo $row['id'];?></td>
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <td style="text-align:center;"><?php echo $row['remarks']; ?></td>
            <td style="text-align:center;"><?php echo $row['terms']; ?></td>
            <!-- <td style="text-align:right;"><?php echo number_format(round($row['total_amount'],2),2);?></td> -->
            <td style="text-align:center;">
                <span id="item_details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-tags btn btn-default btn-sm"></span>
                <?php
                    if($row['status'] == 'PENDING'){
                ?>
                <!-- <span style="cursor:pointer;" class="fa fa-check approve btn btn-default btn-sm" title="Approve This" data-id="<?php echo $row['id'];?>"></span> -->
                <?php
                    }elseif($row['status'] != 'CANCELLED'){
                       
                ?>
                <!-- <span style="cursor:pointer;" class="fa fa-pencil modify" title="Modify This" data-id="<?php echo $row['id'];?>"></span> -->
                
                <!-- <span style="cursor:pointer;" class="fa fa-trash cancel" title="Cancel This" data-id="<?php echo $row['id'];?>"></span> -->
                
                <?php
                    }
                ?>
                <span style="cursor:pointer;" class="fa fa-print print btn btn-default btn-sm" title="Print This" data-id="<?php echo $row['id'];?>"></span>
            </td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>