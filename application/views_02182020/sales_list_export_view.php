<table id="sales_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">TRANS DATE</th>
            <th style="text-align:center;">TRANS NO</th>
            <th style="text-align:center;">REF NO</th>
            <th style="text-align:center;">CUSTOMER</th>
            <th style="text-align:center;">AMOUNT</th>
            <th style="text-align:center;">TRANS BRANCH</th>
            <?php if($type == 'SALES'){ ?>
            <th style="text-align:center;">PARTICULARS</th>
            <th style="text-align:center;">MODE STATUS</th>
            <?php } ?>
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
            <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['sales_order_date']));?></td>
            <td style="text-align:center;"><?php echo $row['sales_order_no'];?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <!-- <td style="text-align:center;"><?php echo $row['customer_po_no'];?></td> -->
            <td><?php echo $row['customer_name'];?></td>
            <td style="text-align:right;"><?php echo number_format(round($row['total_amount'],2),2);?></td>
            <td style="text-align:center;"><?php echo $row['trans_branch'];?></td>
            <?php if($type == 'SALES'){ ?>
            <td><?php echo $row['remarks'];?></td>
            <td style="text-align:right;"><?php echo $row['mode_status']; ?></td>
            <?php } ?>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>