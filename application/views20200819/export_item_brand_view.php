<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Category</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Name</th>
            <th style="text-align:center;">Unit Measure</th>
            <th style="text-align:center;">Model</th>
            <th style="text-align:center;">Year</th>
            <th style="text-align:center;">Brand</th>
            <th style="text-align:center;">OEM No</th>
            <th style="text-align:center;">Position</th>
            <th style="text-align:center;">Size</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['category'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_name'];?></td>
            <td style="text-align:center;"><?php echo $row['unit_measure'];?></td>
            <td><?php echo $row['model'];?></td>
            <td><?php echo $row['year'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['oem_no'];?></td>
            <td><?php echo $row['position'];?></td>
            <td><?php echo $row['size'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>