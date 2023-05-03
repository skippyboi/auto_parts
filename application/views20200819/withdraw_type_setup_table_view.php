<table id="datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">Withdraw Type</th>
            <th style="text-align:center;">Status</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['withdraw_type'];?></td>
            <td><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php 
                    if($row['status'] == 'ACTIVE'){ 
                ?>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></button>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></button>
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