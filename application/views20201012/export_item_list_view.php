<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">ID</th>
            <th style="text-align:center;">Category</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Unit Measure</th>
            <th style="text-align:center;">Brand</th>
            <th style="text-align:center;">Price</th>
            <th style="text-align:center;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['id'];?></td>
            <td><?php echo $row['category'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['unit_measure'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td class="text-right"><?php echo number_format($row['unit_price'],2);?></td>
            <td class="text-center"><?php echo $row['status'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>