<table id="cash_table" class="table table-striped table-bordered datatable table-responsive">
    <thead>
        <tr>
            <th></th>
            <th class="text-center">Order Date</th>
            <th class="text-center">Order No</th>
            <th class="text-center">Customer</th>
            <th class="text-center">Branch</th>
            <th class="text-center">Total Amount</th>
            <th class="text-center">Purchaser</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            if(!empty($po_list)){
                foreach($po_list as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td class="text-center"><?php echo $row['po_number'];?></td>
            <td><?php echo $row['supplier_name'];?></td>
            <td><?php echo $row['branch_name'];?></td>
            <td class="text-right"><?php echo number_format(round($row['total_amount'],2),2);?></td>
            <td class="text-center"><?php echo $row['prepared_by_name'];?></td>
            <td class="text-center">
                <span style="width:100%;" class="btn btn-sm btn-primary add_po" data-id="<?php echo $row['id'];?>" data-transno="<?php echo $row['po_number'];?>" placeholder="Details"><span class="fa fa-plus">&nbsp;ADD</span></span>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>