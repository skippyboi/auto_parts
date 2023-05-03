<table id="customer_datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">Customer Name</th>
            <th style="text-align:center;">Address</th>
            <th style="text-align:center;">Contact No</th>
            <th style="text-align:center;">Contact Email</th>
            <th style="text-align:center;">Contact Person</th>
            <th style="text-align:center;">VAT/NON-VAT</th>
            <th style="text-align:center;">Branch Agent</th>
            <?php if($type == ''){ ?>
            <th style="text-align:center;">Action</th>
        <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['customer_name'];?></td>
            <td><?php echo $row['address'];?></td>
            <td><?php echo $row['contact_no'];?></td>
            <td><?php echo $row['contact_email'];?></td>
            <td><?php echo $row['contact_person'];?></td>
            <td><?php echo $row['vat'];?></td>
            <td><?php echo $row['branch_agent'];?></td>
            <?php if($type == ''){ ?>
            <td style="text-align:center;">
                <?php 
                    //if($row['status'] == 'ACTIVE'){ 
                ?>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></button>
                <button type="button" class="btn btn-xs btn-round btn-warning" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></button>
                <?php
                    //}
                ?>
            </td>
            <?php } ?>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>