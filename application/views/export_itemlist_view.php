<table id="item_datatable" class="table table-striped table-responsive">
    <thead>
        <tr>
            <th style="text-align:center;">Item ID</th>
            <th style="text-align:center;">Item Code</th>
            <th style="text-align:center;">Item Description</th>
            <th style="text-align:center;">Unit Measure</th>
            <th style="text-align:center;">Model</th>
            <th style="text-align:center;">Year</th>
            <th style="text-align:center;">Brand</th>
            <th style="text-align:center;">OEM No</th>
            <th style="text-align:center;">Position</th>
            <th style="text-align:center;">Size</th>
			<th style="text-align:center;">Cost of Goods</th>
            <th style="text-align:center;">Supplier</th>
            <th style="text-align:center;">Price</th>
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
            <td style="text-align:center;"><?php echo $row['unit_measure'];?></td>
            <td><?php echo $row['model'];?></td>
            <td><?php echo $row['year'];?></td>
            <td><?php echo $row['brand'];?></td>
            <td><?php echo $row['oem_no'];?></td>
            <td><?php echo $row['position'];?></td>
            <td><?php echo $row['size'];?></td>
            <td style="text-align:right;"><?php echo number_format($row['cost_goods'],2);?></td>
            <td><?php echo $row['supplier'];?></td>
            <td style="text-align:right;"><?php echo number_format($row['unit_price'],2);?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>