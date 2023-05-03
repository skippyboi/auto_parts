<table id="transfer_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">REF NO</th>
            <th style="text-align:center;">BRANCH FROM</th>
            <th style="text-align:center;">BRANCH TO</th>
            <th style="text-align:center;">PARTICULARS</th>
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
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <td><?php echo $row['branch_name_from'];?></td>
            <td><?php echo $row['branch_name_to'];?></td>
            <td><?php echo $row['particulars']; ?></td>
            <!-- <td style="text-align:right;"><?php echo number_format(round($row['total_amount'],2),2);?></td> -->
            <td style="text-align:center;">
                <span id="item_details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-tags"></span>
                <span id="modify" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-pencil"></span>
                <?php
                    if($row['status'] == 'PENDING'){
                ?>
                <span style="cursor:pointer;" class="fa fa-check approve" title="Approve This" data-id="<?php echo $row['id'];?>"></span>
                <?php
                    }elseif($row['status'] != 'CANCELLED'){
                        if($row['has_received'] == '0'){
                ?>
                <!-- <span style="cursor:pointer;" class="fa fa-pencil modify" title="Modify This" data-id="<?php echo $row['id'];?>"></span> -->
                <span style="cursor:pointer;" class="fa fa-trash cancel" title="Cancel This" data-id="<?php echo $row['id'];?>"></span>
                <?php
                        }
                ?>
                <span style="cursor:pointer;" class="fa fa-print print" title="Print This" data-id="<?php echo $row['id'];?>"></span>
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