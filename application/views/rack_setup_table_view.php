<table id="rack_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Location</th>
            <th style="text-align:center;">Floor</th>
            <th style="text-align:center;">Rack No</th>
            <th style="text-align:center;">Bin</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row->branch_code;?></td>
            <td><?php echo $row->floor_no;?></td>
            <td><?php echo $row->rack_no;?></td>
            <td><?php echo $row->bin;?></td>
            <td style="text-align:center;">
                <button type="button" id="modify_rack" data-id="<?php echo $row->id;?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button>
            <?php
                if($row->status =='ACTIVE'){
            ?>
                <button type="button" id="delete_rack" data-id="<?php echo $row->id;?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-trash"></i></button>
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

