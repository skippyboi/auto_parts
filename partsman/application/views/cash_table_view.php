<table id="cash_table" class="table table-striped table-bordered datatable table-responsive">
    <thead>
        <tr>
            <th></th>
            <th class="text-center">Trans Date</th>
            <th class="text-center">Trans No</th>
            <th class="text-center">Customer</th>
            <th class="text-center">Branch</th>
            <th class="text-center">Total Amount</th>
            <th class="text-center">Payment Status</th>
            <th class="text-center">Mode</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            if(!empty($cash_list)){
                foreach($cash_list as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td class="text-center"><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td><?php echo $row['branch_name'];?></td>
            <td class="text-right"><?php echo number_format(round($row['total'],2),2);?></td>
            <td class="text-center">
                <?php 
                    if($row['payment_status'] == 'UNPAID'){
                ?>
                <span class="label label-sm label-warning">UNPAID</span>
                <?php
                    }elseif($row['payment_status'] == 'PAID'){
                ?>
                <span class="label label-sm label-success">PAID</span>
                <?php
                    }
                ?>
            </td>
            <td class="text-center">
                <?php 
                    if($row['mode'] == 'CASH'){ 
                ?>
                <span class="label label-sm label-success">CASH</span>
                <?php
                    }
                ?>
            </td>
            <td class="text-center">
                <span class="btn btn-sm btn-primary details_cash" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" placeholder="Details"><span class="fa fa-database"></span></span>
                <?php if($row['payment_status'] == 'UNPAID'){ ?>
                    <span class="btn btn-sm btn-primary edit_cash" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" placeholder="Edit"><span class="fa fa-pencil"></span></span>
                    <span class="btn btn-sm btn-primary delete_cash" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" placeholder="Delete"><span class="fa fa-trash"></span></span>
                <?php } ?>
                <span class="btn btn-sm btn-primary print_cash" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['trans_no'];?>" data-mode="<?php echo $row['mode'];?>" placeholder="Print"><span class="fa fa-print"></span></span>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>