<table id="category_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Category Name</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['category_name'];?></td>
            <td style="text-align:center;">
                <button type="button" id="modify_category" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button>
            <?php
                if($row['status'] =='ACTIVE'){
            ?>
                <button type="button" id="delete_category" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-trash"></i></button>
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

