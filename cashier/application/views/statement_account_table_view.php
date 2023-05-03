<table id="statement_account_table" class="table table-striped table-bordered datatable table-responsive">
    <thead>
        <tr>
            <th class="text-center">Transaction Date</th>
            <th class="text-center">Transaction No</th>
            <th class="text-center">Total</th>
            <th class="text-center">Payment Status</t>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($transactions)){
                foreach($transactions as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td><?php echo $row['trans_no'];?></td>
            <td class="text-right"><?php echo number_format(round($row['total'],2),2);?></td>
            <td class="text-center"><?php echo $row['payment_status'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>