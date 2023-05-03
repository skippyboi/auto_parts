<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Id</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Brand</th>
            <th style="text-align:center;">Position</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['item_code'];?></td>
            <td><?php echo $row['item_description'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['position'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>