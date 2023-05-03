<table id="restriction_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Level</th>
            <th style="text-align:center;">Module</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['fullname'];?></td>
            <td><?php echo $row['module'];?></td>
            <td style="text-align:center;">
                <a id="delete" data-id="<?php echo $row['id'];?>" class="pointer"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>