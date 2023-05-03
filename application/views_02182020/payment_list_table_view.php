<table id="payment_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">STATUS</th>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">CUSTOMER</th>
            <th style="text-align:center;">REFERENCE NO</th>
            <th style="text-align:center;">PAYMENT AMOUNT</th>
            <th style="text-align:center;">AMOUNT</th>
            <th style="text-align:center;">CASH AMOUNT</th>
            <th style="text-align:center;">CHECK AMOUNT</th>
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
            <td style="text-align:center;"><span class="btn btn-xs btn-round btn-success"><?php echo $row['status'];?></span></td>
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['payment_amount'],2),2);?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['amount'],2),2);?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['cash_amount'],2),2);?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['check_amount'],2),2);?></td>
            <td style="text-align:center;">
                <span id="payment_details" title="View Details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>"><i class="fa fa-tags"></i></span>
                <span style="cursor:pointer;" id="modify" title="Modify This" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span>
                <span style="cursor:pointer;" id="cancel" title="Cancel This" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
                <span style="cursor:pointer;" id="print" title="Print This" data-id="<?php echo $row['id'];?>"><i class="fa fa-print"></i></span>
            </td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>