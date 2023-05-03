<table id="project_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Branch Code</th>
            <th style="text-align:center;">Branch Name</th>
            <th style="text-align:center;">Address</th>
            <th style="text-align:center;">Supplier Name</th>
            <th style="text-align:center;">Type</th>
            <th style="text-align:center;">Mode</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['branch_code'];?></td>
            <td><?php echo $row['branch_name'];?></td>
            <td><?php echo $row['address'].' - '.$row['city'];?></td>
            <td><?php echo $row['supplier_name'];?></td>
            <td><?php echo $row['type'];?></td>
            <td><?php echo $row['b_mode'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <button type="button" id="modify_project" data-id="<?php echo $row['id'];?>" data-code="<?php echo $row['branch_code'];?>" data-projectname="<?php echo $row['branch_name']?>" data-location="<?php echo $row['address'];?>" data-city="<?php echo $row['city'];?>" data-supplier="<?php echo $row['supplier_id'];?>" data-type="<?php echo $row['type'];?>" data-mode="<?php echo $row['mode'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button>
                <button type="button" id="delete_project" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-trash"></i></button>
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