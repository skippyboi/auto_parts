<table id="qrcode_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th style="text-align:center;">TITLE</th>
            <th style="text-align:center;">REMARKS</th>
            <th style="text-align:center;">LOCATION</th>
            <th style="text-align:center;">ACTION</th>
        </tr>
    </thead> 
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['title'];?></td>
            <td><?php echo $row['remarks'];?></td>
            <td class="text-center"><?php echo $row['location_name'];?></td>
            <td style="text-align:center;">
                <!-- <span id="item_details" style="cursor:pointer;" data-id="<?php echo $row['id'];?>" class="fa fa-tags"></span> -->    
                <span style="cursor:pointer;" class="fa fa-trash cancel" title="Cancel This" data-id="<?php echo $row['id'];?>"></span>
                <span style="cursor:pointer;" class="fa fa-print print" title="Print This" data-id="<?php echo $row['id'];?>"></span>
            </td>
        </tr>
        <?php
                    
                }
            }
        ?>
    </tbody>                           
</table>