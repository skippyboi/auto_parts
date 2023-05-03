<table id="customer_ledger_table" class="table table-striped table-bordered datatable table-responsive">
    <thead>
        <tr>
            <th class="text-center">Transaction Date</th>
            <th class="text-center">Transaction No</th>
            <th class="text-center">Debit</th>
            <th class="text-center">Credit</td>
            <th class="text-center">Balance</t>
        </tr>
    </thead>
    <tbody>
        <?php 
            $balance = 0.00;
            if(!empty($ledger)){
                foreach($ledger as $row){
                    if($row['trans_type'] == 'ORDER SLIP'){
                        $balance = $balance + $row['debit'];
                    }elseif($row['trans_type'] == 'CASHIER'){
                        $balance = $balance - $row['credit'];
                    }
        ?>
        <tr>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td class="text-center"><?php echo $row['trans_no'];?></td>
            <td class="text-right"><?php echo number_format(round($row['debit'],2),2);?></td>
            <td class="text-right"><?php echo number_format(round($row['credit'],2),2);?></td>
            <th class="text-right"><?php echo number_format(round($balance,2),2);?></th>
        </tr>
        <?php
                }
            }        
        ?>
    </tbody>
</table>