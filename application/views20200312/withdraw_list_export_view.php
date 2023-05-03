<table border="1" id="withdraw_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;" colspan="5">WITHDRAW LIST</th>
        </tr>
        <tr>
            <th style="text-align:center;">DATE</th>
            <th style="text-align:center;">PB NO</th>
            <th style="text-align:center;">CUSTOMER NAME</th>
            <th style="text-align:center;">TOTAL AMOUNT</th>
            <th style="text-align:center;">PB REF NO</th>
            <th style="text-align:center;">REQUESTED BY</th>
            <th style="text-align:center;">PRODUCT CODE</th>
            <th style="text-align:center;">PROJECT FOREMAN</th>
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
            <td style="text-align:center;"><?php echo $row['trans_date'];?></td>
            <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td style="text-align:right;"><?php echo number_format($row['total_amount'],2);?></td>
            <td style="text-align:center;"><?php echo $row['reference_no'];?></td>
            <td style="text-align:center;"><?php echo $row['requested_by']; ?></td>
            <td style="text-align:center;"><?php echo $row['product_code']; ?></td>
            <td style="text-align:center;"><?php echo $row['project_foreman']; ?></td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>