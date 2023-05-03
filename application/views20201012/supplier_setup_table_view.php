<table id="supplier_datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">Supplier Name</th>
            <th style="text-align:center;">Address</th>
            <th style="text-align:center;">Contact No</th>
            <th style="text-align:center;">Contact Email</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['supplier_name'];?></td>
            <td><?php echo $row['address'];?></td>
            <td><?php echo $row['contact_no'];?></td>
            <td><?php echo $row['contact_email'];?></td>
            <td style="text-align:center;">
                <?php 
                    /*$status = $row['status'];
                    if($status == 'ACTIVE'){ */
                ?>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></button>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></button>
                <?php
                    /*}
                    else {*/
                ?>
                
                <?php //} ?>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>