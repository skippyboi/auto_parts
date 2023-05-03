<table id="list_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Payment Accounts</th>
            <th style="text-align:center;">Amount</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['payment_account'];?></td>
            <td><?php echo number_format($row['amount'],2);?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <button type="button" id="modify" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button>
                <button type="button" id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-trash"></i></button>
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