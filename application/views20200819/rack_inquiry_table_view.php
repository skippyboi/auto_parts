<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Trans No</th>
            <th style="text-align:center;">Trans Type</th>
            <th style="text-align:center;">IN</th>
            <th style="text-align:center;">OUT</th>
            <th style="text-align:center;">Bin Location</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['item_id'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['trans_no'];?></td>
            <td><?php echo $row['trans_type'];?></td>
            <td><?php echo $row['in_qty'];?></td>
            <td><?php echo $row['out_qty'];?></td>
            <td><?php echo $row['bin_location'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>